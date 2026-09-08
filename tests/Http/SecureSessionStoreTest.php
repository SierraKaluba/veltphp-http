<?php

namespace Velt\Http\Tests;

use PHPUnit\Framework\TestCase;
use Velt\Http\PhpSessionStore;

class SecureSessionStoreTest extends TestCase
{
    public function testSecureDefaultsAreApplied(): void
    {
        $store = new PhpSessionStore();
        $store->configureSecureDefaults();

        $params = session_get_cookie_params();
        $this->assertTrue($params['secure']);
        $this->assertTrue($params['httponly']);
        $this->assertSame('Lax', $params['samesite']);
    }
}
