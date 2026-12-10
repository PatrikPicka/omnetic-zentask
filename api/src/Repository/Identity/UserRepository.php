<?php

declare(strict_types=1);

namespace App\Repository\Identity;

use App\Entity\Identity\User;
use App\Repository\AbstractRepository;
use Doctrine\ORM\EntityManagerInterface;

/**
 * @extends AbstractRepository<User>
 */
class UserRepository extends AbstractRepository
{
	public function __construct(EntityManagerInterface $em)
	{
		parent::__construct(User::class, $em);
	}

	public function findOneActiveByUsername(string $username): ?User
	{
		return $this->createQueryBuilder('u')
			->andWhere('u.username = :username')
			->andWhere('u.dateDeleted IS NULL')
			->setParameter('username', User::normalizeUsername($username))
			->getQuery()
			->getOneOrNullResult();
	}

	/** Deleted accounts keep their username (it may still appear in the history of others). */
	public function existsUsername(string $username): bool
	{
		return $this->count(['username' => User::normalizeUsername($username)]) > 0;
	}
}
