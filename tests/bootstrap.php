<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

if (!interface_exists(Velt\Kernel\Contracts\ContainerInterface::class)) {
    $root = realpath(__DIR__ . '/../../..');
    if ($root !== false) {
        $contracts = [
            $root . '/veltphp-kernel/packages/kernel/src/Contracts/ContainerInterface.php',
            $root . '/veltphp-kernel/packages/kernel/src/Contracts/ApplicationInterface.php',
            $root . '/veltphp-kernel/packages/kernel/src/Contracts/ConfigRepositoryInterface.php',
            $root . '/veltphp-kernel/packages/kernel/src/Contracts/EnvRepositoryInterface.php',
            $root . '/veltphp-kernel/packages/kernel/src/Contracts/EventDispatcherInterface.php',
            $root . '/veltphp-kernel/packages/kernel/src/Contracts/ExceptionHandlerInterface.php',
            $root . '/veltphp-kernel/packages/kernel/src/Contracts/ServiceProviderInterface.php',
            $root . '/veltphp-kernel/packages/kernel/src/Contracts/JsonableInterface.php',
            $root . '/veltphp-kernel/packages/kernel/src/Contracts/RenderableInterface.php',
            $root . '/veltphp-kernel/packages/kernel/src/Contracts/ArrayableInterface.php',
        ];

        foreach ($contracts as $path) {
            if (is_file($path)) {
                require_once $path;
            }
        }
    }
}
