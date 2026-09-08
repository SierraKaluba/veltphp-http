<?php

namespace Velt\Http;

class Request
{
    private string $method;
    private string $path;
    private array $query;
    private array $post;
    private array $server;
    private array $headers;
    private array $files;

    public function __construct(
        string $method,
        string $path,
        array $query = [],
        array $post = [],
        array $server = [],
        array $headers = [],
        array $files = []
    ) {
        $this->method = $method;
        $this->path = $path;
        $this->query = $query;
        $this->post = $post;
        $this->server = $server;
        $this->headers = $headers;
        $this->files = $files;
    }

    /**
     * Factory: crée une requête depuis les superglobales PHP
     */
    public static function capture(): self
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $path = self::extractPath($_SERVER['REQUEST_URI'] ?? '/');

        return new self(
            $method,
            $path,
            $_GET ?? [],
            $_POST ?? [],
            $_SERVER ?? [],
            self::extractHeaders($_SERVER ?? []),
            $_FILES ?? []
        );
    }

    /**
     * Extrait le chemin de REQUEST_URI (enlève la query string)
     */
    private static function extractPath(string $requestUri): string
    {
        $path = parse_url($requestUri, PHP_URL_PATH) ?? '/';
        return $path === '' ? '/' : $path;
    }

    /**
     * Extrait les headers HTTP depuis $_SERVER
     */
    private static function extractHeaders(array $server): array
    {
        $headers = [];
        foreach ($server as $key => $value) {
            if (str_starts_with($key, 'HTTP_')) {
                $headerName = str_replace('HTTP_', '', $key);
                $headerName = str_replace('_', '-', strtolower($headerName));
                $headers[$headerName] = $value;
            }
        }
        return $headers;
    }

    /**
     * Récupère la méthode HTTP (GET, POST, etc)
     */
    public function method(): string
    {
        return $this->method;
    }

    /**
     * Récupère le chemin de la requête
     */
    public function path(): string
    {
        return $this->path;
    }

    /**
     * Récupère un paramètre query avec valeur par défaut optionnelle
     */
    public function query(string $key, mixed $default = null): mixed
    {
        return $this->query[$key] ?? $default;
    }

    /**
     * Récupère une donnée POST/formulaire avec valeur par défaut optionnelle
     */
    public function input(string $key, mixed $default = null): mixed
    {
        return $this->post[$key] ?? $default;
    }

    public function server(string $key, mixed $default = null): mixed
    {
        return $this->server[$key] ?? $default;
    }

    /**
     * Valide une requête HTTP pour les cas de production : méthodes, URI, taille de requête et headers.
     */
    public function validate(int $maxBodySize = 1048576, int $maxHeaderSize = 8192): void
    {
        $method = strtoupper($this->method);
        if (!in_array($method, ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS', 'HEAD'], true)) {
            throw new HttpException(405, 'Method Not Allowed');
        }

        if ($this->path === '' || preg_match('/[\x00-\x1F\x7F]/', $this->path) === 1) {
            throw new HttpException(400, 'Malformed request');
        }

        if (strpos($this->path, '\r') !== false || strpos($this->path, '\n') !== false) {
            throw new HttpException(400, 'Malformed request');
        }

        $normalized = rawurldecode($this->path);
        if ($normalized === false) {
            throw new HttpException(400, 'Malformed request');
        }

        if (strpos($normalized, '..') !== false || str_contains($normalized, "\\")) {
            throw new HttpException(400, 'Malformed request');
        }

        foreach ($this->headers as $headerName => $headerValue) {
            if (!is_string($headerValue)) {
                continue;
            }

            if (preg_match('/[\x00-\x1F\x7F]/', $headerValue) === 1) {
                throw new HttpException(400, 'Malformed request');
            }

            if (strlen($headerValue) > $maxHeaderSize) {
                throw new HttpException(413, 'Request too large');
            }

            if (str_contains($headerName, '\r') || str_contains($headerName, '\n')) {
                throw new HttpException(400, 'Malformed request');
            }
        }

        $contentLength = $this->header('content-length');
        if ($contentLength !== null) {
            if (!ctype_digit($contentLength)) {
                throw new HttpException(400, 'Malformed request');
            }

            if ((int) $contentLength > $maxBodySize) {
                throw new HttpException(413, 'Request too large');
            }
        }

        $bodyLength = 0;
        foreach ($this->post as $value) {
            $bodyLength += is_string($value) ? strlen($value) : strlen((string) $value);
        }

        if ($bodyLength > $maxBodySize) {
            throw new HttpException(413, 'Request too large');
        }

        $this->validateFiles($this->files, $maxBodySize);
    }

    public function validateSecurity(
        array $trustedHosts = ['localhost', '127.0.0.1'],
        array $allowedOrigins = [],
        array $trustedProxies = ['localhost', '127.0.0.1', '::1']
    ): void {
        $host = strtolower((string) ($this->headers['host'] ?? $_SERVER['HTTP_HOST'] ?? ''));
        $origin = strtolower((string) ($this->headers['origin'] ?? $_SERVER['HTTP_ORIGIN'] ?? ''));

        $forwardedHost = $this->header('x-forwarded-host') ?? $this->header('forwarded-host') ?? '';
        if ($forwardedHost !== '') {
            $forwardedHost = strtolower((string) $forwardedHost);
            $forwardedHost = preg_replace('/\s*,\s*/', ',', $forwardedHost) ?? $forwardedHost;
            $forwardedHost = explode(',', $forwardedHost)[0];

            if ($host !== '' && in_array($host, $trustedProxies, true)) {
                if ($forwardedHost !== '' && !in_array($forwardedHost, $trustedHosts, true) && !str_ends_with($forwardedHost, '.localhost')) {
                    throw new HttpException(403, 'Untrusted proxy host');
                }
            }
        }

        if ($host !== '' && $host !== 'localhost' && !in_array($host, $trustedHosts, true) && !str_ends_with($host, '.localhost')) {
            throw new HttpException(403, 'Untrusted host');
        }

        if ($origin !== '' && !in_array($origin, array_map('strtolower', $allowedOrigins), true)) {
            throw new HttpException(403, 'CORS origin not allowed');
        }
    }

    /**
     * Construit des headers CORS explicites pour une origine de confiance.
     *
     * @param array<int, string> $allowedOrigins
     * @return array<string, string>
     */
    public function corsHeaders(array $allowedOrigins = [], array $allowedMethods = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'], array $allowedHeaders = ['Content-Type', 'Authorization', 'X-CSRF-Token']): array
    {
        $origin = strtolower((string) ($this->headers['origin'] ?? $_SERVER['HTTP_ORIGIN'] ?? ''));
        if ($origin === '' || $allowedOrigins === [] || !in_array($origin, array_map('strtolower', $allowedOrigins), true)) {
            return [];
        }

        return [
            'Access-Control-Allow-Origin' => $origin,
            'Access-Control-Allow-Methods' => implode(', ', $allowedMethods),
            'Access-Control-Allow-Headers' => implode(', ', $allowedHeaders),
            'Access-Control-Allow-Credentials' => 'true',
            'Vary' => 'Origin',
        ];
    }

    /**
     * Récupère tous les paramètres query
     */
    public function queries(): array
    {
        return $this->query;
    }

    /**
     * Récupère toutes les données d'entrée
     */
    public function inputs(): array
    {
        return $this->post;
    }

    public function files(): array
    {
        return $this->files;
    }

    /**
     * Récupère un header
     */
    public function header(string $key): ?string
    {
        return $this->headers[strtolower($key)] ?? null;
    }

    /**
     * Récupère tous les headers
     */
    public function allHeaders(): array
    {
        return $this->headers;
    }

    /**
     * Vérifie si la requête est POST
     */
    public function isPost(): bool
    {
        return $this->method === 'POST';
    }

    /**
     * Vérifie si la requête est GET
     */
    public function isGet(): bool
    {
        return $this->method === 'GET';
    }

    private function validateFiles(array $files, int $maxFileSize): void
    {
        foreach ($files as $file) {
            if (is_array($file) && isset($file['name'], $file['error'], $file['size'])) {
                $error = (int) $file['error'];
                $name = (string) $file['name'];
                $size = (int) $file['size'];

                if ($error !== UPLOAD_ERR_OK && $error !== UPLOAD_ERR_NO_FILE) {
                    throw new HttpException(400, 'Invalid uploaded file');
                }

                if ($size > $maxFileSize) {
                    throw new HttpException(413, 'Request too large');
                }

                if (preg_match('/[\x00-\x1F\x7F]/', $name) === 1 || strpbrk($name, '\\/') !== false) {
                    throw new HttpException(400, 'Invalid uploaded file');
                }

                continue;
            }

            if (is_array($file)) {
                $this->validateFiles($file, $maxFileSize);
            }
        }
    }
}