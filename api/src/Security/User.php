<?php

declare(strict_types=1);

namespace App\Security;

use LogicException;
use Symfony\Component\Security\Core\User\EquatableInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * Session user. Deliberately separate from the App\Entity\Identity\User entity,
 * so the serialized session never contains a Doctrine entity.
 */
class User implements UserInterface, EquatableInterface, PasswordAuthenticatedUserInterface
{
	/**
	 * @param list<string> $roles
	 */
	public function __construct(
		protected int $id,
		protected string $username,
		protected string $password,
		protected array $roles = ['ROLE_USER'],
	) {
	}

	public function getId(): int
	{
		return $this->id;
	}

	public function getPassword(): string
	{
		return $this->password;
	}

	public function getRoles(): array
	{
		return $this->roles;
	}

	public function getUserIdentifier(): string
	{
		if ($this->username === '') {
			throw new LogicException('A security user always has a username.');
		}

		return $this->username;
	}

	/**
	 * Called with the freshly loaded user on every request of a session: a changed password signs the session out.
	 */
	public function isEqualTo(UserInterface $user): bool
	{
		return $user instanceof self
			&& $user->getId() === $this->id
			&& hash_equals($this->password, $user->getPassword());
	}
}
