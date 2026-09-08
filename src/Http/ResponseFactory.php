<?php

namespace Velt\Http;

use Throwable;
use Velt\Kernel\Contracts\ArrayableInterface;
use Velt\Kernel\Contracts\ExceptionHandlerInterface;

class ResponseFactory
{
	public function __construct(
		private readonly ?ExceptionHandlerInterface $exceptionHandler = null
	) {
	}

	public function fromResult(mixed $result, bool $isApiRoute): ResponseInterface
	{
		if ($result instanceof ResponseInterface) {
			return $result;
		}

		if ($result instanceof JsonableInterface && $isApiRoute) {
			$payload = $result->toJson();

			return new Response(
				$payload,
				200,
				['Content-Type' => 'application/json']
			);
		}

		if ($result instanceof ArrayableInterface && $isApiRoute) {
			return JsonResponse::json($result->toArray());
		}

		if (is_array($result) && $isApiRoute) {
			return JsonResponse::json($result);
		}

		if ($result instanceof RenderableInterface) {
			return Response::html($result->render());
		}

		if (is_string($result)) {
			return Response::html($result);
		}

		throw new HttpException(500, 'Invalid controller response');
	}

	public function fromException(Throwable $exception, bool $isApiRoute): ResponseInterface
	{
		$status = 500;
		$message = 'Server Error';

		if ($exception instanceof HttpException) {
			$status = $exception->statusCode();
			$message = $exception->getMessage() !== ''
				? $exception->getMessage()
				: $this->defaultMessage($status);
		}

		if ($this->exceptionHandler !== null) {
			$this->exceptionHandler->report($exception);
			$payload = $this->exceptionHandler->render($exception, [
				'is_api' => $isApiRoute,
				'status' => $status,
			]);

			if ($isApiRoute) {
				return JsonResponse::json([
					'success' => false,
					'error' => [
						'code' => $payload['code'] ?? 'http_error',
						'message' => $payload['message'] ?? $message,
					],
				], $status);
			}

			if (isset($payload['message']) && is_string($payload['message'])) {
				$message = $payload['message'];
			}
		} elseif ($isApiRoute) {
			return JsonResponse::json([
				'success' => false,
				'error' => [
					'code' => $this->normalizeErrorCode($status),
					'message' => $message,
				],
			], $status);
		}

		$safeMessage = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
		$html = '<h1>' . $status . '</h1><p>' . $safeMessage . '</p>';

		return Response::html($html, $status);
	}

	private function normalizeErrorCode(int $status): string
	{
		return match ($status) {
			400 => 'bad_request',
			401 => 'unauthorized',
			403 => 'forbidden',
			404 => 'resource_not_found',
			405 => 'method_not_allowed',
			413 => 'payload_too_large',
			419 => 'csrf_token_mismatch',
			429 => 'too_many_requests',
			500 => 'server_error',
			default => 'http_error',
		};
	}

	private function defaultMessage(int $status): string
	{
		return match ($status) {
			404 => 'Not Found',
			405 => 'Method Not Allowed',
			default => 'HTTP Error',
		};
	}
}