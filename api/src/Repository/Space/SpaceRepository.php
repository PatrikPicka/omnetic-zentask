<?php

declare(strict_types=1);

namespace App\Repository\Space;

use App\Entity\Identity\User;
use App\Entity\Space\Space;
use App\Repository\AbstractRepository;
use App\Repository\Space\QueryFilter\SpaceQueryFilter;
use Doctrine\ORM\EntityManagerInterface;
use RuntimeException;

/**
 * @extends AbstractRepository<Space>
 */
class SpaceRepository extends AbstractRepository
{
	public function __construct(EntityManagerInterface $em)
	{
		parent::__construct(Space::class, $em);
	}

	/**
	 * @return array<Space>
	 * @param array<string, mixed> $criteria
	 * @param array<string, 'ASC'|'DESC'> $sorts
	 */
	public function listByCriteria(array $criteria, array $sorts = ['dateCreated' => 'ASC', 'id' => 'ASC']): array
	{
		return SpaceQueryFilter::create($this->createQueryBuilder('s'), 's')
			->filter($criteria)
			->order($sorts)
			->getResult();
	}

	/**
	 * @param array<string, mixed> $criteria
	 */
	public function getCountByCriteria(array $criteria): int
	{
		$qb = $this->createQueryBuilder('s')->select('COUNT(s.id)');

		return (int) SpaceQueryFilter::create($qb, 's')
			->filter($criteria)
			->getQuery()
			->getSingleScalarResult();
	}

	/** Deleted spaces count too: their prefix stays reserved, so their keys are never given out again. */
	public function existsPrefixForOwner(User $owner, string $prefix): bool
	{
		return $this->count(['owner' => $owner, 'prefix' => Space::normalizePrefix($prefix)]) > 0;
	}

	/**
	 * Reserves the next todo number of the space and returns it.
	 *
	 * One atomic statement: Postgres locks the space row until the surrounding transaction ends, so two concurrent
	 * requests always get different numbers, and a rolled-back insert gives its number back (no gaps, no duplicates).
	 * Must run inside a transaction together with the insert of the todo (TodoBusiness::create).
	 */
	public function allocateTodoNumber(Space $space): int
	{
		$number = $this->getEntityManager()->getConnection()->fetchOne(
			'UPDATE space SET last_todo_number = last_todo_number + 1 WHERE id = :id RETURNING last_todo_number',
			['id' => $space->getId()],
		);

		if ($number === false) {
			throw new RuntimeException(sprintf('Space %d does not exist.', $space->getId()));
		}

		$space->setLastTodoNumber((int) $number);

		return (int) $number;
	}

	/**
	 * Todo counts of the given spaces in one query.
	 *
	 * @param array<Space> $spaces
	 *
	 * @return array<int, array{total: int, open: int}> space id → counts
	 */
	public function getTodoCounts(array $spaces): array
	{
		if ($spaces === []) {
			return [];
		}

		$rows = $this->getEntityManager()->createQueryBuilder()
			->select('IDENTITY(t.space) AS spaceId', 'COUNT(t.id) AS total', 'SUM(CASE WHEN t.completedAt IS NULL THEN 1 ELSE 0 END) AS open')
			->from(\App\Entity\Todo\Todo::class, 't')
			->andWhere('t.space IN (:spaces)')
			->andWhere('t.dateDeleted IS NULL')
			->groupBy('t.space')
			->setParameter('spaces', $spaces)
			->getQuery()
			->getArrayResult();

		$counts = [];
		foreach ($rows as $row) {
			$counts[(int) $row['spaceId']] = ['total' => (int) $row['total'], 'open' => (int) $row['open']];
		}

		return $counts;
	}
}
