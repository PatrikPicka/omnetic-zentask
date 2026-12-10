<?php

declare(strict_types=1);

namespace App\Repository\Todo\QueryFilter;

use App\Repository\AbstractQueryFilter;
use App\Repository\Trait\HasQueryFilterTrait;

class TodoQueryFilter extends AbstractQueryFilter
{
	use HasQueryFilterTrait;

	/** @var array<string, list<string>> */
	public array $filterable = [
		'id' => ['eq', 'in'],
		'space' => ['eq', 'in'],
		'key' => ['eq'],
		'completedAt' => ['null'],
		'dateDeleted' => ['null'],
	];

	protected array $sortable = ['dateCreated', 'number', 'completedAt', 'id'];

	/**
	 * criteria['owner'] = User: only todos in the user's own (not deleted) spaces — the one rule that keeps users apart.
	 */
	public function beforeFilter(): void
	{
		$this->callables[] = function (array $criteria): void {
			if (isset($criteria['owner']) === false) {
				return;
			}

			$this->qb
				->innerJoin($this->alias . '.space', 'ownerSpace')
				->andWhere('ownerSpace.owner = :filterOwner')
				->andWhere('ownerSpace.dateDeleted IS NULL')
				->setParameter('filterOwner', $criteria['owner']);
		};
	}
}
