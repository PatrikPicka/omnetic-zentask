<?php

declare(strict_types=1);

namespace App\Security;

use App\Entity\Identity\User as UserEntity;
use App\Exception\AccessDeniedException;
use App\Repository\Identity\UserRepository;
use Symfony\Bundle\SecurityBundle\Security;

/**
 * Resolves the signed-in user entity for the current request.
 */
class CurrentUser
{
	private ?UserEntity $user = null;

	public function __construct(
		private readonly Security $security,
		private readonly UserRepository $userRepository,
	) {
	}

	public function get(): UserEntity
	{
		$securityUser = $this->security->getUser();

		if ($securityUser instanceof User === false) {
			throw new AccessDeniedException('Please log in.');
		}

		if ($this->user === null || $this->user->getId() !== $securityUser->getId()) {
			/** @var UserEntity $user */
			$user = $this->userRepository->get($securityUser->getId());
			$this->user = $user;
		}

		return $this->user;
	}

	public function isAuthenticated(): bool
	{
		return $this->security->getUser() instanceof User;
	}
}
