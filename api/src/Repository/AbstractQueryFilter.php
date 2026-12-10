<?php

declare(strict_types=1);

namespace App\Repository;

use App\Exception\InvalidArgumentException;
use App\Repository\Interface\QueryFilterInterface;
use DateTimeInterface;
use Doctrine\ORM\Query;
use Doctrine\ORM\QueryBuilder;

abstract class AbstractQueryFilter implements QueryFilterInterface
{
	protected QueryBuilder $qb;
	protected string $alias;
	/** @var array<string, list<string>> field → allowed operators */
	protected array $filterable = [];

	/** @var array<string> */
	protected array $sortable = [];

	public function __construct(QueryBuilder $queryBuilder, string $alias)
	{
		$this->qb = $queryBuilder;
		$this->alias = $alias;
	}

	public function order(array $orderBy): QueryFilterInterface
	{
		foreach ($this->sortable as $parameter) {
			if (isset($orderBy[$parameter])) {
				$this->addOrderBy($parameter, $orderBy[$parameter]);
			}
		}

		return $this;
	}

	public function paginate(?int $limit = null, ?int $offset = null): QueryFilterInterface
	{
		$this->qb
			->setMaxResults($limit)
			->setFirstResult($offset);

		return $this;
	}

	public function limit(int $limit): QueryFilterInterface
	{
		$this->qb->setMaxResults($limit);

		return $this;
	}

	public function getBuilder(): QueryBuilder
	{
		return $this->qb;
	}

	/**
	 * @return Query<null, mixed>
	 */
	public function getQuery(): Query
	{
		return $this->getBuilder()->getQuery();
	}

	/**
	 * @return array<mixed>
	 */
	public function getResult(): array
	{
		return $this->getQuery()->getResult();
	}

	public static function create(QueryBuilder $qb, string $alias): QueryFilterInterface
	{
		return new static($qb, $alias);
	}

	protected function like(string $name, string $value): QueryBuilder
	{
		return $this->qb
			->andWhere($this->qb->expr()->like($this->getColumnName($name), ':' . $this->getParameterName($name)))
			->setParameter($this->getParameterName($name), '%' . $value . '%');
	}

	protected function likeRight(string $name, string $value): QueryBuilder
	{
		return $this->qb
			->andWhere($this->qb->expr()->like($this->getColumnName($name), ':' . $this->getParameterName($name)))
			->setParameter($this->getParameterName($name), $value . '%');
	}

	protected function eq(string $name, string|int|bool|object $value): QueryBuilder
	{
		return $this->qb
			->andWhere($this->qb->expr()->eq($this->getColumnName($name), ':' . $this->getParameterName($name)))
			->setParameter($this->getParameterName($name), $value);
	}

	protected function eqOrNull(string $name, string|int|bool|object $value): QueryBuilder
	{
		return $this->qb
			->andWhere($this->qb->expr()->orX($this->qb->expr()->eq($this->getColumnName($name), ':' . $this->getParameterName($name)), $this->qb->expr()->isNull($this->getColumnName($name))))
			->setParameter($this->getParameterName($name), $value);
	}

	protected function neq(string $name, string|int|bool|object $value): QueryBuilder
	{
		return $this->qb
			->andWhere($this->qb->expr()->neq($this->getColumnName($name), ':' . $this->getParameterName($name)))
			->setParameter($this->getParameterName($name), $value);
	}

	protected function neqOrNull(string $name, string|int|bool|object $value): QueryBuilder
	{
		return $this->qb
			->andWhere(
				$this->qb->expr()->orX(
					$this->qb->expr()->neq($this->getColumnName($name), ':' . $this->getParameterName($name)),
					$this->qb->expr()->isNull($this->getColumnName($name))
				)
			)
			->setParameter($this->getParameterName($name), $value);
	}

	protected function gt(string $name, float|int|DateTimeInterface $value): QueryBuilder
	{
		return $this->qb
			->andWhere($this->qb->expr()->gt($this->getColumnName($name), ':' . $this->getParameterName($name)))
			->setParameter($this->getParameterName($name), $value);
	}

	protected function gte(string $name, float|int|DateTimeInterface $value): QueryBuilder
	{
		return $this->qb
			->andWhere($this->qb->expr()->gte($this->getColumnName($name), ':' . $this->getParameterName($name)))
			->setParameter($this->getParameterName($name), $value);
	}

	protected function lt(string $name, float|int|DateTimeInterface $value): QueryBuilder
	{
		return $this->qb
			->andWhere($this->qb->expr()->lt($this->getColumnName($name), ':' . $this->getParameterName($name)))
			->setParameter($this->getParameterName($name), $value);
	}

	protected function lte(string $name, float|int|DateTimeInterface $value): QueryBuilder
	{
		return $this->qb
			->andWhere($this->qb->expr()->lte($this->getColumnName($name), ':' . $this->getParameterName($name . 'lte')))
			->setParameter($this->getParameterName($name . 'lte'), $value);
	}

	protected function isNull(string $name): QueryBuilder
	{
		return $this->qb
			->andWhere($this->qb->expr()->isNull($this->getColumnName($name)));
	}

	protected function isNotNull(string $name): QueryBuilder
	{
		return $this->qb
			->andWhere($this->qb->expr()->isNotNull($this->getColumnName($name)));
	}

	/**
	 * @param string|int|bool|object|array<mixed> $value
	 */
	protected function in(string $name, string|int|bool|object|array $value): QueryBuilder
	{
		return $this->qb
			->andWhere($this->qb->expr()->in($this->getColumnName($name), ':' . $this->getParameterName($name)))
			->setParameter($this->getParameterName($name), $value);
	}

	/**
	 * @param string|int|bool|object|array<mixed> $value
	 */
	protected function nin(string $name, string|int|bool|object|array $value): QueryBuilder
	{
		return $this->qb
			->andWhere($this->qb->expr()->notIn($this->getColumnName($name), ':' . $this->getParameterName($name)))
			->setParameter($this->getParameterName($name), $value);
	}

	protected function between(string $name, DateTimeInterface $start, DateTimeInterface $end): QueryBuilder
	{
		return $this->qb
			->andWhere(
				$this->qb->expr()->between(
					$this->getColumnName($name),
					':' . $this->getParameterName($name . 'Start'),
					':' . $this->getParameterName($name . 'End'),
				)
			)
			->setParameter($this->getParameterName($name . 'Start'), $start)
			->setParameter($this->getParameterName($name . 'End'), $end);
	}

	protected function orderBy(string $name, string $order): QueryBuilder
	{
		return $this->qb->orderBy($this->getColumnName($name), $order);
	}

	protected function addOrderBy(string $name, string $order): QueryBuilder
	{
		return $this->qb->addOrderBy($this->getColumnName($name), $order);
	}

	protected function getParameterName(string $name): string
	{
		if (str_contains($name, '.')) {
			$position = strrpos($name, '.');

			if ($position === false) {
				throw new InvalidArgumentException('Cannot find needle in string.');
			}

			$name = substr($name, $position + 1);
		}

		return 'filter' . ucfirst($name);
	}

	protected function getColumnName(string $name): string
	{
		if (str_contains($name, '.')) {
			return $name;
		}

		return $this->alias . '.' . $name;
	}
}