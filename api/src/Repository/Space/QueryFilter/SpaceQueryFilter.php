<?php

declare(strict_types=1);

namespace App\Repository\Space\QueryFilter;

use App\Repository\AbstractQueryFilter;
use App\Repository\Trait\HasQueryFilterTrait;

class SpaceQueryFilter extends AbstractQueryFilter
{
	use HasQueryFilterTrait;

	/** @var array<string, list<string>> */
	public array $filterable = [
		'id' => ['eq', 'in'],
		'owner' => ['eq'],
		'prefix' => ['eq'],
		'dateDeleted' => ['null'],
	];

	protected array $sortable = ['id', 'name', 'prefix', 'dateCreated'];
}
