<?php

declare(strict_types=1);

namespace App\Security\Authenticator;

use App\Security\Provider\UserProvider;
use App\Security\User as SecurityUser;
use App\Utils\Json;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\Exception\TooManyLoginAttemptsAuthenticationException;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\PasswordUpgradeBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Credentials\PasswordCredentials;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Throwable;

/**
 * JSON username + password login on POST /api/v1/auth/login. Starts a server-side session (HttpOnly cookie).
 * On success the request continues to AuthController::loginAction, which returns the current user.
 */
class ApiLoginAuthenticator extends AbstractAuthenticator
{
	public const string LOGIN_PATH = '/api/v1/auth/login';

	public function __construct(
		private readonly UserProvider $userProvider,
		private readonly UserPasswordHasherInterface $passwordHasher,
	) {
	}

	public function supports(Request $request): ?bool
	{
		return $request->getPathInfo() === self::LOGIN_PATH && $request->isMethod('POST');
	}

	public function authenticate(Request $request): Passport
	{
		try {
			$payload = Json::decode($request->getContent());
		} catch (Throwable) {
			$payload = [];
		}

		$username = is_string($payload['username'] ?? null) ? trim($payload['username']) : '';
		$password = is_string($payload['password'] ?? null) ? $payload['password'] : '';

		// Read by login_throttling: attempts are limited per username + IP.
		$request->attributes->set('_security_username', $username);

		return new Passport(
			new UserBadge($username, fn (string $identifier) => $this->loadUser($identifier, $password)),
			new PasswordCredentials($password),
			[new PasswordUpgradeBadge($password, $this->userProvider)],
		);
	}

	public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
	{
		return null;
	}

	public function onAuthenticationFailure(Request $request, AuthenticationException $exception): ?Response
	{
		$message = $exception instanceof TooManyLoginAttemptsAuthenticationException
			? 'Too many login attempts. Please try again in a few minutes.'
			: 'Wrong username or password.';

		return new JsonResponse(['error' => ['code' => 'invalid_credentials', 'message' => $message]], Response::HTTP_UNAUTHORIZED);
	}

	/**
	 * An unknown username costs the same password hash as a known one, so the response time does not reveal accounts.
	 */
	private function loadUser(string $identifier, #[\SensitiveParameter] string $password): UserInterface
	{
		try {
			return $this->userProvider->loadUserByIdentifier($identifier);
		} catch (UserNotFoundException $e) {
			$this->passwordHasher->hashPassword(new SecurityUser(0, $identifier, ''), $password);

			throw $e;
		}
	}
}
