<?php

declare(strict_types=1);

namespace App\Repository\Interface;

use Doctrine\ORM\Query;
use Doctrine\ORM\QueryBuilder;

interface QueryFilterInterface
{
	public function __construct(QueryBuilder $queryBuilder, string $alias);

	/**
	 * @param array<string, mixed> $criteria field → [operator → value], or a value for custom filters
	 */
	public function filter(array $criteria): QueryFilterInterface;

	/**
	 * @param array<string, string> $orderBy
	 */
	public function order(array $orderBy): QueryFilterInterface;

	public function paginate(?int $limit = null, ?int $offset = null): QueryFilterInterface;

	public function limit(int $limit): QueryFilterInterface;

	public function getBuilder(): QueryBuilder;

	/**
	 * @return Query<null, mixed>
	 */
	public function getQuery(): Query;

	/**
	 * @return array<mixed>
	 */
	public function getResult(): array;
}
