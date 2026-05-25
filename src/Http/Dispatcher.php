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

	public function __construct(
		Router $router,
		?ContainerInterface $container = null,
		?ResponseFactory $responseFactory = null,
		?EventDispatcherInterface $events = null
	) {
		$this->router = $router;
		$this->container = $container;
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
			$match = $this->router->match($request);
			$route = $match['route'] ?? null;
			$handler = $match['handler'];
			$params = $match['params'];
			$isApi = $route ? $route->isApi() : $isApi;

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