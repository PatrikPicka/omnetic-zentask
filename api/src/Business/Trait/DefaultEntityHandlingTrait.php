<?php

declare(strict_types=1);

namespace App\Business\Trait;

use App\Entity\Interface\EntityInterface;
use App\Repository\AbstractRepository;

trait DefaultEntityHandlingTrait
{
	/**
	 * @param AbstractRepository<covariant EntityInterface> $repository
	 */
	protected function getEntity(AbstractRepository $repository, int $id): EntityInterface
	{
		return $repository->get($id);
	}

	/**
	 * @param AbstractRepository<covariant EntityInterface> $repository
	 */
	protected function storeEntity(AbstractRepository $repository, EntityInterface $entity): EntityInterface
	{
		return $repository->store($entity);
	}
}
