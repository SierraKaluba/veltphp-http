<?php

namespace Velt\Http;

use Throwable;
use Velt\Kernel\Contracts\ContainerInterface;
use Velt\Kernel\Contracts\EventDispatcherInterface;
use Velt\Kernel\Contracts\ExceptionHandlerInterface;

class Dispatcher
{
	private Router $router;
	private ?ContainerInterface $container;
	private ResponseFactory $responseFactory;
	private ?EventDispatcherInterface $events;
	/** @var array<int, string> */
	private array $allowedOrigins;
	/** @var array<int, string> */
	private array $trustedHosts;
	/** @var array<int, string> */
	private array $trustedProxies;
	private ?RateLimiter $rateLimiter;
	private int $maxBodySize;
	private int $maxHeaderSize;

	public function __construct(
		Router $router,
		?ContainerInterface $container = null,
		?ResponseFactory $responseFactory = null,
		?EventDispatcherInterface $events = null,
		array $allowedOrigins = [],
		?RateLimiter $rateLimiter = null,
		array $trustedHosts = ['localhost', '127.0.0.1'],
		array $trustedProxies = ['localhost', '127.0.0.1', '::1'],
		int $maxBodySize = 1048576,
		int $maxHeaderSize = 8192
	) {
		$this->router = $router;
		$this->container = $container;
		$this->allowedOrigins = array_map('strtolower', $allowedOrigins);
		$this->trustedHosts = array_map('strtolower', $trustedHosts);
		$this->trustedProxies = array_map('strtolower', $trustedProxies);
		$this->rateLimiter = $rateLimiter;
		$this->maxBodySize = $maxBodySize;
		$this->maxHeaderSize = $maxHeaderSize;
		if ($events !== null) {
			$this->events = $events;
		} elseif ($this->container !== null && $this->container->has(EventDispatcherInterface::class)) {
			$this->events = $this->container->get(EventDispatcherInterface::class);
		} else {
			$this->events = null;
		}

		if ($responseFactory !== null) {
			$this->responseFactory = $responseFactory;
			return;
		}

		$exceptionHandler = null;
		if ($this->container !== null && $this->container->has(ExceptionHandlerInterface::class)) {
			$exceptionHandler = $this->container->get(ExceptionHandlerInterface::class);
		}

		$this->responseFactory = new ResponseFactory($exceptionHandler);
	}

	public function dispatch(Request $request): ResponseInterface
	{
		$isApi = str_starts_with($request->path(), '/api');

		if ($this->events !== null) {
			$this->events->dispatch('http.request.received', $request);
		}

		try {
			$request->validate($this->maxBodySize, $this->maxHeaderSize);
			$request->validateSecurity($this->trustedHosts, $this->allowedOrigins, $this->trustedProxies);

			$origin = strtolower((string) ($request->header('origin') ?? ''));
			if ($request->method() === 'OPTIONS' && $origin !== '') {
				if (!in_array($origin, $this->allowedOrigins, true)) {
					return new Response('', 403, ['Access-Control-Allow-Origin' => '']);
				}

				return new Response('', 204, [
					'Access-Control-Allow-Origin' => $origin,
					'Access-Control-Allow-Methods' => 'GET, POST, PUT, PATCH, DELETE, OPTIONS',
					'Access-Control-Allow-Headers' => 'Content-Type, Authorization, X-CSRF-Token',
					'Access-Control-Allow-Credentials' => 'true',
					'Vary' => 'Origin',
				]);
			}

			$match = $this->router->match($request);
			$route = $match['route'] ?? null;
			$handler = $match['handler'];
			$params = $match['params'];
			$isApi = $route ? $route->isApi() : $isApi;

			if ($this->rateLimiter !== null) {
				$client = $request->server('REMOTE_ADDR', 'unknown');
				$key = (string) $client . ':' . $request->path();
				if (!$this->rateLimiter->allow($key)) {
					throw new HttpException(429, 'Too Many Requests');
				}
			}

			$core = function (Request $request) use ($handler, $params, $isApi): ResponseInterface {
				$result = $this->invokeHandler($handler, $params);
				return $this->responseFactory->fromResult($result, $isApi);
			};

			$pipeline = new Pipeline(
				$route?->middlewares() ?? [],
				$core,
				fn (mixed $middleware) => $this->resolveMiddleware($middleware)
			);

			$response = $pipeline->handle($request);

			if ($this->events !== null) {
				$this->events->dispatch('http.response.ready', $response);
			}

			return $response;
		} catch (Throwable $exception) {
			if ($this->events !== null) {
				$this->events->dispatch('http.exception', $exception);
			}

			return $this->responseFactory->fromException($exception, $isApi);
		}
	}

	private function resolveMiddleware(mixed $middleware): MiddlewareInterface
	{
		if ($middleware instanceof MiddlewareInterface) {
			return $middleware;
		}

		if (is_string($middleware)) {
			$middleware = $this->resolveClass($middleware);
		}

		if (!$middleware instanceof MiddlewareInterface) {
			throw new HttpException(500, 'Invalid middleware');
		}

		return $middleware;
	}

	private function invokeHandler(mixed $handler, array $params): mixed
	{
		if (is_array($handler) && isset($handler[0], $handler[1]) && is_string($handler[0])) {
			$controller = $this->resolveClass($handler[0]);
			$handler = [$controller, $handler[1]];
		}

		if (!is_callable($handler)) {
			throw new HttpException(500, 'Invalid handler');
		}

		return call_user_func_array($handler, $params);
	}

	private function resolveClass(string $class): object
	{
		if ($this->container !== null && $this->container->has($class)) {
			return $this->container->get($class);
		}

		return new $class();
	}
}