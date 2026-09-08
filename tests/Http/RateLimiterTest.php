<?php

namespace Velt\Http\Tests;

use PHPUnit\Framework\TestCase;
use Velt\Http\RateLimiter;

class RateLimiterTest extends TestCase
{
    public function testRateLimiterBlocksOverflow(): void
    {
        $limiter = new RateLimiter(2, 60);

        $this->assertTrue($limiter->allow('client-a'));
        $this->assertTrue($limiter->allow('client-a'));
        $this->assertFalse($limiter->allow('client-a'));
    }
}
