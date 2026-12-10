<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Interface\EntityInterface;
use App\Exception\EntityNotFoundException;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;

/**
 * @template T of EntityInterface
 *
 * @extends EntityRepository<T>
 */
abstract class AbstractRepository extends EntityRepository
{
	/**
	 * @param class-string<T> $className
	 */
	public function __construct(string $className, EntityManagerInterface $em)
	{
		parent::__construct($em, $em->getClassMetadata($className));
	}

	public function store(EntityInterface $entity): EntityInterface
	{
		$this->getEntityManager()->persist($entity);
		$this->getEntityManager()->flush();

		return $entity;
	}

	public function storeAndDontGet(EntityInterface $entity): void
	{
		$this->getEntityManager()->persist($entity);
		$this->getEntityManager()->flush();
	}

	public function persist(EntityInterface $entity): void
	{
		$this->getEntityManager()->persist($entity);
	}

	public function flush(): void
	{
		$this->getEntityManager()->flush();
	}

	public function get(int $id): EntityInterface
	{
		/** @var EntityInterface|null $entity */
		$entity = $this->find($id);

		if ($entity === null || $entity->getDateDeleted() !== null) {
			throw new EntityNotFoundException('The record was not found.');
		}

		return $entity;
	}

	public function refresh(EntityInterface $entity): EntityInterface
	{
		$this->getEntityManager()->refresh($entity);

		return $this->get($entity->getId());
	}

	public function remove(EntityInterface $entity): void
	{
		$entity->setDateDeleted(new DateTime());

		$this->storeAndDontGet($entity);
	}

	public function hardRemove(EntityInterface $entity): void
	{
		$this->getEntityManager()->remove($entity);
		$this->getEntityManager()->flush();
	}
}
