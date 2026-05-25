<?php

declare(strict_types=1);

namespace Velt\Http\Integration;

use Velt\Http\Dispatcher;
use Velt\Http\Request;
use Velt\Http\ResponseFactory;
use Velt\Http\Router;
use Velt\Kernel\ServiceProvider;
use Velt\Kernel\Contracts\ApplicationInterface;
use Velt\Kernel\Contracts\ConfigRepositoryInterface;
use Velt\Kernel\Contracts\ContainerInterface;
use Velt\Kernel\Contracts\EnvRepositoryInterface;
use Velt\Kernel\Contracts\EventDispatcherInterface;
use Velt\Kernel\Contracts\ExceptionHandlerInterface;

final class HttpServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $container = $this->app->container();

        $this->registerKernelAliases($container);
        $this->registerHttpBindings($container);
    }

    private function registerKernelAliases(ContainerInterface $container): void
    {
        $container->alias('app', ApplicationInterface::class);
        $container->alias('config', ConfigRepositoryInterface::class);
        $container->alias('env', EnvRepositoryInterface::class);
        $container->alias('events', EventDispatcherInterface::class);
        $container->alias('exceptions', ExceptionHandlerInterface::class);
        $container->alias('container', ContainerInterface::class);
    }

    private function registerHttpBindings(ContainerInterface $container): void
    {
        $container->singleton(Router::class, Router::class);
        $container->singleton(ResponseFactory::class, function (ContainerInterface $container): ResponseFactory {
            $handler = $container->has(ExceptionHandlerInterface::class)
                ? $container->get(ExceptionHandlerInterface::class)
                : null;

            return new ResponseFactory($handler);
        });

        $container->bind(Request::class, fn (): Request => Request::capture());

        $container->bind(Dispatcher::class, function (ContainerInterface $container): Dispatcher {
            $router = $container->get(Router::class);
            $responseFactory = $container->get(ResponseFactory::class);
            $events = $container->has(EventDispatcherInterface::class)
                ? $container->get(EventDispatcherInterface::class)
                : null;

            return new Dispatcher($router, $container, $responseFactory, $events);
        });
    }
}
