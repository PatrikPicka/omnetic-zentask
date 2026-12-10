<?php

declare(strict_types=1);

namespace App\Controller\Api\Identity;

use App\Controller\Api\AbstractApiController;
use App\Controller\Api\Identity\Request\RegisterRequest;
use App\Service\Identity\AuthService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;
use Symfony\Component\RateLimiter\RateLimiterFactoryInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/api/v1/auth', name: 'api_auth_')]
class AuthController extends AbstractApiController
{
	public function __construct(
		private readonly AuthService $authService,
		private readonly RateLimiterFactoryInterface $registerLimiter,
	) {
	}

	#[Route(path: '/register', name: 'register', methods: ['POST'])]
	public function registerAction(Request $httpRequest, #[MapRequestPayload] RegisterRequest $request): JsonResponse
	{
		$limit = $this->registerLimiter->create($httpRequest->getClientIp())->consume();
		if ($limit->isAccepted() === false) {
			throw new TooManyRequestsHttpException($limit->getRetryAfter()->getTimestamp() - time());
		}

		return $this->created($this->authService->register($request->toDataDto()));
	}

	/**
	 * Credentials are checked by ApiLoginAuthenticator before this action runs.
	 */
	#[Route(path: '/login', name: 'login', methods: ['POST'])]
	public function loginAction(): JsonResponse
	{
		return $this->ok($this->authService->me());
	}

	/**
	 * Handled by the firewall logout listener (invalidates the session); the route only has to exist.
	 */
	#[Route(path: '/logout', name: 'logout', methods: ['POST'])]
	public function logoutAction(): JsonResponse
	{
		return $this->noContent();
	}

	#[Route(path: '/me', name: 'me', methods: ['GET'])]
	public function meAction(): JsonResponse
	{
		$me = $this->authService->me();

		if ($me === null) {
			return new JsonResponse(['error' => ['code' => 'unauthenticated', 'message' => 'Please log in.']], Response::HTTP_UNAUTHORIZED);
		}

		return $this->ok($me);
	}
}
