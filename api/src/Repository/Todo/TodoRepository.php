<?php

declare(strict_types=1);

namespace App\Repository\Todo;

use App\Entity\Identity\User;
use App\Entity\Space\Space;
use App\Entity\Todo\Todo;
use App\Repository\AbstractRepository;
use App\Repository\Todo\QueryFilter\TodoQueryFilter;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;

/**
 * @extends AbstractRepository<Todo>
 */
class TodoRepository extends AbstractRepository
{
	public function __construct(EntityManagerInterface $em)
	{
		parent::__construct(Todo::class, $em);
	}

	/**
	 * @return array<Todo>
	 * @param array<string, mixed> $criteria
	 * @param array<string, 'ASC'|'DESC'> $sorts
	 */
	public function listByCriteria(array $criteria, array $sorts = ['dateCreated' => 'ASC', 'id' => 'ASC']): array
	{
		$filter = TodoQueryFilter::create($this->createQueryBuilder('t'), 't')
			->filter($criteria)
			->order($sorts);

		// The space is part of every view (its name and prefix) — load it with the todos, not one query per todo.
		$filter->getBuilder()->addSelect('s')->innerJoin('t.space', 's');

		return $filter->getResult();
	}

	public function findOneByOwnerAndKey(User $owner, string $key): ?Todo
	{
		$result = $this->listByCriteria([
			'owner' => $owner,
			'key' => ['eq' => strtoupper($key)],
			'dateDeleted' => ['null' => true],
		]);

		return $result[0] ?? null;
	}

	/** Soft-deletes every todo of a space that is being deleted. */
	public function removeAllInSpace(Space $space): void
	{
		$this->getEntityManager()->createQueryBuilder()
			->update(Todo::class, 't')
			->set('t.dateDeleted', ':now')
			->andWhere('t.space = :space')
			->andWhere('t.dateDeleted IS NULL')
			->setParameter('now', new DateTime())
			->setParameter('space', $space)
			->getQuery()
			->execute();
	}
}
