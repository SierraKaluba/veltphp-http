<?php

namespace Velt\Http\Tests;

use PHPUnit\Framework\TestCase;
use Velt\Http\Request;

class RequestTest extends TestCase
{
    /**
     * Teste la capture d'une requête GET
     */
    public function testCanCaptureGetRequest()
    {
        $request = new Request('GET', '/api/preview/123', ['page' => '1']);
        
        $this->assertEquals('GET', $request->method());
        $this->assertEquals('/api/preview/123', $request->path());
        $this->assertEquals('1', $request->query('page'));
    }

    /**
     * Teste la capture d'une requête POST
     */
    public function testCanCapturePostRequest()
    {
        $request = new Request('POST', '/login', [], ['email' => 'test@test.com']);
        
        $this->assertEquals('POST', $request->method());
        $this->assertEquals('test@test.com', $request->input('email'));
    }

    /**
     * Teste la valeur par défaut pour query
     */
    public function testQueryWithDefault()
    {
        $request = new Request('GET', '/');
        
        $this->assertEquals(1, $request->query('page', 1));
    }

    /**
     * Teste si c'est une requête POST
     */
    public function testIsPost()
    {
        $request = new Request('POST', '/');
        $this->assertTrue($request->isPost());
    }

    /**
     * Teste si c'est une requête GET
     */
    public function testIsGet()
    {
        $request = new Request('GET', '/');
        $this->assertTrue($request->isGet());
    }

    public function testRejectsMalformedUriAndControlCharacters(): void
    {
        $this->expectException(\Velt\Http\HttpException::class);
        $this->expectExceptionMessage('Malformed request');

        $request = new Request("GET", "/bad\r\nX-Test: evil");
        $request->validate();
    }

    public function testRejectsOversizedBodyAndHeaders(): void
    {
        $this->expectException(\Velt\Http\HttpException::class);
        $this->expectExceptionMessage('Request too large');

        $request = new Request('POST', '/upload', [], [], [], [
            'content-length' => str_repeat('x', 200000),
        ]);
        $request->validate(1024, 1024);
    }

    public function testRejectsOversizedDeclaredContentLength(): void
    {
        $this->expectException(\Velt\Http\HttpException::class);
        $this->expectExceptionMessage('Request too large');

        $request = new Request('POST', '/upload', [], [], [], [
            'content-length' => '2048',
        ]);
        $request->validate(1024, 1024);
    }

    public function testRejectsInvalidUploadedFile(): void
    {
        $this->expectException(\Velt\Http\HttpException::class);
        $this->expectExceptionMessage('Invalid uploaded file');

        $request = new Request('POST', '/upload', [], [], [], [], [
            'document' => [
                'name' => '../secret.txt',
                'error' => UPLOAD_ERR_OK,
                'size' => 10,
            ],
        ]);
        $request->validate();
    }

    public function testRejectsUntrustedHostAndCorsOrigin(): void
    {
        $this->expectException(\Velt\Http\HttpException::class);
        $this->expectExceptionMessage('Untrusted host');

        $request = new Request(
            'OPTIONS',
            '/api/test',
            [],
            [],
            ['HTTP_HOST' => 'evil.example', 'HTTP_ORIGIN' => 'https://evil.example'],
            ['origin' => 'https://evil.example', 'host' => 'evil.example']
        );

        $request->validateSecurity(['localhost'], ['https://app.example']);
    }

    public function testAllowsTrustedOriginAndHost(): void
    {
        $request = new Request(
            'OPTIONS',
            '/api/test',
            [],
            [],
            ['HTTP_HOST' => 'app.example', 'HTTP_ORIGIN' => 'https://app.example'],
            ['origin' => 'https://app.example', 'host' => 'app.example']
        );

        $request->validateSecurity(['app.example'], ['https://app.example']);

        $this->assertSame('OPTIONS', $request->method());
    }

    public function testRejectsUntrustedForwardedHostFromProxy(): void
    {
        $this->expectException(\Velt\Http\HttpException::class);
        $this->expectExceptionMessage('Untrusted proxy host');

        $request = new Request(
            'GET',
            '/api/test',
            [],
            [],
            ['HTTP_HOST' => 'proxy.internal', 'HTTP_X_FORWARDED_HOST' => 'evil.example'],
            ['host' => 'proxy.internal', 'x-forwarded-host' => 'evil.example']
        );

        $request->validateSecurity(['app.example'], ['https://app.example'], ['proxy.internal']);
    }

    public function testBuildsCorsPreflightHeadersForTrustedOrigin(): void
    {
        $request = new Request(
            'OPTIONS',
            '/api/test',
            [],
            [],
            ['HTTP_ORIGIN' => 'https://app.example'],
            ['origin' => 'https://app.example']
        );

        $headers = $request->corsHeaders(['https://app.example']);

        $this->assertSame('https://app.example', $headers['Access-Control-Allow-Origin']);
        $this->assertStringContainsString('GET', $headers['Access-Control-Allow-Methods']);
        $this->assertStringContainsString('OPTIONS', $headers['Access-Control-Allow-Methods']);
        $this->assertStringContainsString('Content-Type', $headers['Access-Control-Allow-Headers']);
    }
}