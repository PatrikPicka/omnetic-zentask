<?php

declare(strict_types=1);

namespace App\Business\Identity;

use App\Business\Space\SpaceBusiness;
use App\Dto\Identity\Data\RegistrationDataDto;
use App\Entity\Identity\User;
use App\Exception\ConflictException;
use App\Repository\Identity\UserRepository;
use App\Security\User as SecurityUser;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

readonly class UserBusiness
{
	public function __construct(
		private UserRepository $userRepository,
		private SpaceBusiness $spaceBusiness,
		private UserPasswordHasherInterface $passwordHasher,
		private EntityManagerInterface $em,
	) {
	}

	/** A new account with its first space (prefix TODO_KEY_DEFAULT_PREFIX), created together or not at all. */
	public function register(RegistrationDataDto $data): User
	{
		if ($this->userRepository->existsUsername($data->username)) {
			throw new ConflictException('This username is already taken.');
		}

		try {
			return $this->em->wrapInTransaction(function () use ($data): User {
				$user = new User($data->username, '');
				$user->setPassword($this->passwordHasher->hashPassword(new SecurityUser(0, $user->getUsername(), ''), $data->plainPassword));

				$this->userRepository->store($user);
				$this->spaceBusiness->createDefault($user);

				return $user;
			});
		} catch (UniqueConstraintViolationException) {
			throw new ConflictException('This username is already taken.');
		}
	}
}
