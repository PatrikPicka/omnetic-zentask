<?php

declare(strict_types=1);

namespace App\Security\Provider;

use App\Entity\Identity\User as UserEntity;
use App\Repository\Identity\UserRepository;
use App\Security\User;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;

/**
 * @implements UserProviderInterface<User>
 */
readonly class UserProvider implements UserProviderInterface, PasswordUpgraderInterface
{
	public function __construct(
		private UserRepository $userRepository,
	) {
	}

	public function loadUserByIdentifier(string $identifier): UserInterface
	{
		$user = $this->userRepository->findOneActiveByUsername($identifier);

		if ($user === null) {
			throw new UserNotFoundException();
		}

		return self::createSecurityUser($user);
	}

	public function refreshUser(UserInterface $user): UserInterface
	{
		if ($user instanceof User === false) {
			throw new UnsupportedUserException();
		}

		return $this->loadUserByIdentifier($user->getUserIdentifier());
	}

	public function supportsClass(string $class): bool
	{
		return $class === User::class;
	}

	/** Re-hashes the password on login when the hashing algorithm or its cost changed. */
	public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
	{
		if ($user instanceof User === false) {
			return;
		}

		$entity = $this->userRepository->findOneActiveByUsername($user->getUserIdentifier());
		if ($entity !== null) {
			$this->userRepository->storeAndDontGet($entity->setPassword($newHashedPassword));
		}
	}

	public static function createSecurityUser(UserEntity $user): User
	{
		return new User($user->getId(), $user->getUsername(), $user->getPassword());
	}
}
