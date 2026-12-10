<?php

declare(strict_types=1);

namespace App\Repository\Trait;

use App\Repository\AbstractQueryFilter;
use App\Exception\InvalidArgumentException;

/**
 * @mixin AbstractQueryFilter
 */
trait HasQueryFilterTrait
{
	/** @var list<callable(array<string, mixed>): void> run with the criteria before the generic filters */
	protected array $callables = [];

	/**
	 * @param array<string, mixed> $criteria field → [operator → value], or a value for custom filters
	 *
	 * @throws InvalidArgumentException
	 */
	public function filter(array $criteria): AbstractQueryFilter
	{
		$this->beforeFilter();

		foreach ($this->filterable as $parameter => $operators) {
			if (isset($criteria[$parameter])) {
				foreach ($operators as $operator) {
					if (isset($criteria[$parameter][$operator])) {
						$value = $criteria[$parameter][$operator];

						switch ($operator) {
							case 'eq':
								$this->eq($parameter, $value);
								break;
							case 'neq':
								$this->neq($parameter, $value);
								break;
							case 'gt':
								$this->gt($parameter, $value);
								break;
							case 'gte':
								$this->gte($parameter, $value);
								break;
							case 'lt':
								$this->lt($parameter, $value);
								break;
							case 'lte':
								$this->lte($parameter, $value);
								break;
							case 'like':
								$this->like($parameter, $value);
								break;
							case 'liker':
								$this->likeRight($parameter, $value);
								break;
							case 'null':
								if ($value) {
									$this->isNull($parameter);
								} else {
									$this->isNotNull($parameter);
								}

								break;
							case 'in':
								$this->in($parameter, $value);
								break;
							case 'nin':
								$this->nin($parameter, $value);
								break;
							case 'between':
								[$start, $end] = $value;
								$this->between($parameter, $start, $end);
								break;
							case 'eqOrNull':
								$this->eqOrNull($parameter, $value);
								break;
							case 'neqOrNull':
								$this->neqOrNull($parameter, $value);
								break;
						}
					}
				}
			}
		}

		foreach ($this->callables as $callable) {
			$callable($criteria);
		}

		return $this;
	}

	public function beforeFilter(): void
	{
	}
}