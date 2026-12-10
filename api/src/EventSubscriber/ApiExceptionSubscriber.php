<?php

declare(strict_types=1);

namespace App\EventSubscriber;

use App\Exception\AccessDeniedException;
use App\Exception\ConflictException;
use App\Exception\EntityNotFoundException;
use App\Exception\InvalidArgumentException;
use App\Exception\LogicException;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Security\Core\Exception\AccessDeniedException as SecurityAccessDeniedException;
use Symfony\Component\Validator\Exception\ValidationFailedException;
use Throwable;

/**
 * Turns every exception under /api into one JSON shape (documented as Error in the OpenAPI schema):
 * { "error": { "code": "...", "message": "Text for the user", "violations": { "field": "message" } } }
 */
readonly class ApiExceptionSubscriber implements EventSubscriberInterface
{
	public function __construct(
		private LoggerInterface $logger,
		private bool $debug = false,
	) {
	}

	public static function getSubscribedEvents(): array
	{
		// After the security ExceptionListener (priority 1), which turns anonymous access denials into the 401 entry point.
		return [KernelEvents::EXCEPTION => ['onException', 0]];
	}

	public function onException(ExceptionEvent $event): void
	{
		if (str_starts_with($event->getRequest()->getPathInfo(), '/api') === false) {
			return;
		}

		$exception = $event->getThrowable();
		$validation = $this->findValidationException($exception);

		if ($validation !== null) {
			$violations = [];
			foreach ($validation->getViolations() as $violation) {
				$violations[$violation->getPropertyPath() ?: '_'] ??= (string) $violation->getMessage();
			}

			$event->setResponse($this->error(Response::HTTP_UNPROCESSABLE_ENTITY, 'validation_failed', 'Please check the highlighted fields.', $violations));

			return;
		}

		[$status, $code, $message] = match (true) {
			$exception instanceof EntityNotFoundException => [Response::HTTP_NOT_FOUND, 'not_found', $exception->getMessage()],
			$exception instanceof AccessDeniedException, $exception instanceof SecurityAccessDeniedException => [Response::HTTP_FORBIDDEN, 'forbidden', $exception->getMessage() ?: 'You are not allowed to do this.'],
			$exception instanceof ConflictException => [Response::HTTP_CONFLICT, 'conflict', $exception->getMessage()],
			$exception instanceof LogicException => [Response::HTTP_UNPROCESSABLE_ENTITY, 'business_rule', $exception->getMessage()],
			$exception instanceof InvalidArgumentException => [Response::HTTP_BAD_REQUEST, 'bad_request', $exception->getMessage()],
			$exception instanceof HttpExceptionInterface => [$exception->getStatusCode(), 'http_' . $exception->getStatusCode(), $this->httpMessage($exception->getStatusCode())],
			default => [Response::HTTP_INTERNAL_SERVER_ERROR, 'server_error', 'Something went wrong. Please try again.'],
		};

		if ($status >= 500) {
			// Never log request payloads — they may contain passwords.
			$this->logger->error('Unhandled API exception', ['exception' => $exception::class, 'message' => $exception->getMessage()]);

			if ($this->debug) {
				$message .= ' [' . $exception::class . ': ' . $exception->getMessage() . ']';
			}
		}

		$response = $this->error($status, $code, $message);
		if ($exception instanceof HttpExceptionInterface) {
			// Keeps e.g. Retry-After of a 429.
			$response->headers->add($exception->getHeaders());
		}

		$event->setResponse($response);
	}

	/**
	 * @param array<string, string> $violations field path → message
	 */
	private function error(int $status, string $code, string $message, array $violations = []): JsonResponse
	{
		$error = ['code' => $code, 'message' => $message];

		if ($violations !== []) {
			$error['violations'] = $violations;
		}

		return new JsonResponse(['error' => $error], $status);
	}

	private function findValidationException(Throwable $exception): ?ValidationFailedException
	{
		for ($e = $exception; $e !== null; $e = $e->getPrevious()) {
			if ($e instanceof ValidationFailedException) {
				return $e;
			}
		}

		return null;
	}

	private function httpMessage(int $status): string
	{
		return match ($status) {
			Response::HTTP_NOT_FOUND => 'The page or record was not found.',
			Response::HTTP_METHOD_NOT_ALLOWED => 'This action is not supported.',
			Response::HTTP_TOO_MANY_REQUESTS => 'Too many requests. Please try again in a while.',
			Response::HTTP_BAD_REQUEST, Response::HTTP_UNPROCESSABLE_ENTITY, Response::HTTP_UNSUPPORTED_MEDIA_TYPE => 'The request is not in the expected format.',
			default => 'Something went wrong. Please try again.',
		};
	}
}
