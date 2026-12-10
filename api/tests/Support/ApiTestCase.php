<?php

declare(strict_types=1);

namespace App\Tests\Support;

use App\Entity\Identity\User;
use App\Entity\Space\Space;
use App\EventSubscriber\CsrfHeaderSubscriber;
use App\Security\Provider\UserProvider;
use App\Utils\Json;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\BrowserKit\Cookie;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;

/**
 * Base for functional API tests. Every test runs inside a rolled-back DB transaction (DAMA bundle).
 *
 * Typical use:
 *   $anette = $this->createUser('anette');
 *   $this->loginAs($anette);
 *   $todo = $this->postJson('/api/v1/todos', ['title' => 'Lunch with Eddie']);
 */
abstract class ApiTestCase extends WebTestCase
{
	public const string PASSWORD = 'correct-horse-battery';

	protected KernelBrowser $client;
	protected EntityManagerInterface $em;

	protected function setUp(): void
	{
		$this->client = static::createClient();
		$this->em = static::getContainer()->get(EntityManagerInterface::class);
	}

	/** A user with their default "ZEN" space, like after registration. */
	protected function createUser(string $username = 'anette'): User
	{
		$hasher = static::getContainer()->get(UserPasswordHasherInterface::class);
		$user = new User($username, '');
		$user->setPassword($hasher->hashPassword(new \App\Security\User(0, $username, ''), self::PASSWORD));

		$this->em->persist($user);
		$this->em->persist(new Space($user, 'Zentask', 'ZEN'));
		$this->em->flush();

		return $user;
	}

	protected function createSpace(User $owner, string $name, string $prefix): Space
	{
		$space = new Space($owner, $name, $prefix);
		$this->em->persist($space);
		$this->em->flush();

		return $space;
	}

	/** Signs in without going through the login endpoint (fast; AuthTest covers the real login). */
	protected function loginAs(User $user): void
	{
		$securityUser = UserProvider::createSecurityUser($user);
		$token = new UsernamePasswordToken($securityUser, 'api', $securityUser->getRoles());

		$session = static::getContainer()->get('session.factory')->createSession();
		$session->set('_security_api', serialize($token));
		$session->save();

		$this->client->getCookieJar()->set(new Cookie($session->getName(), $session->getId(), null, null, 'localhost'));
	}

	protected function logout(): void
	{
		$this->client->getCookieJar()->clear();
	}

	/**
	 * @return array<mixed> the decoded JSON body
	 */
	protected function getJson(string $uri, int $expectedStatus = Response::HTTP_OK): array
	{
		return $this->requestJson('GET', $uri, null, $expectedStatus);
	}

	/**
	 * @param array<string, mixed>|null $body
	 *
	 * @return array<mixed>
	 */
	protected function postJson(string $uri, ?array $body = [], int $expectedStatus = Response::HTTP_CREATED): array
	{
		return $this->requestJson('POST', $uri, $body, $expectedStatus);
	}

	/**
	 * @param array<string, mixed> $body
	 *
	 * @return array<mixed>
	 */
	protected function patchJson(string $uri, array $body, int $expectedStatus = Response::HTTP_OK): array
	{
		return $this->requestJson('PATCH', $uri, $body, $expectedStatus);
	}

	/**
	 * @return array<mixed> the decoded JSON body
	 */
	protected function deleteJson(string $uri, int $expectedStatus = Response::HTTP_NO_CONTENT): array
	{
		return $this->requestJson('DELETE', $uri, null, $expectedStatus);
	}

	/**
	 * @param array<string, mixed>|null $body
	 * @param bool $csrfHeader false = behave like a forged cross-site request
	 *
	 * @return array<mixed>
	 */
	protected function requestJson(string $method, string $uri, ?array $body, int $expectedStatus, bool $csrfHeader = true): array
	{
		$server = ['CONTENT_TYPE' => 'application/json', 'HTTP_ACCEPT' => 'application/json'];

		if ($csrfHeader) {
			$server['HTTP_' . strtoupper(str_replace('-', '_', CsrfHeaderSubscriber::HEADER))] = CsrfHeaderSubscriber::VALUE;
		}

		$this->client->request($method, $uri, [], [], $server, $body !== null ? Json::encode($body) : null);

		$response = $this->client->getResponse();
		self::assertSame(
			$expectedStatus,
			$response->getStatusCode(),
			sprintf('%s %s answered %d: %s', $method, $uri, $response->getStatusCode(), $response->getContent()),
		);

		$content = (string) $response->getContent();

		return $content === '' || $content === 'null' ? [] : Json::decode($content);
	}

	/**
	 * @param array<mixed> $response
	 */
	protected function assertError(array $response, string $code): void
	{
		self::assertSame($code, $response['error']['code'] ?? null, Json::encode($response));
		self::assertNotEmpty($response['error']['message']);
	}
}
