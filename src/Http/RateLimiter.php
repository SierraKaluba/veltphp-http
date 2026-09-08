<?php

namespace Velt\Http;

final class RateLimiter
{
    private int $limit;
    private int $window;
    /** @var array<string, array<int, int>> */
    private array $storage = [];

    public function __construct(int $limit = 60, int $windowSeconds = 60)
    {
        $this->limit = max(1, $limit);
        $this->window = max(1, $windowSeconds);
    }

    public function allow(string $key): bool
    {
        $now = time();
        $this->storage[$key] ??= [];

        $this->storage[$key] = array_values(array_filter(
            $this->storage[$key],
            fn (int $timestamp): bool => $timestamp > $now - $this->window
        ));

        if (count($this->storage[$key]) >= $this->limit) {
            return false;
        }

        $this->storage[$key][] = $now;
        return true;
    }
}
