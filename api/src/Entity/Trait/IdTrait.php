<?php

declare(strict_types=1);

namespace App\Entity\Trait;

use Doctrine\ORM\Mapping as ORM;

trait IdTrait
{
	#[ORM\Id]
	#[ORM\GeneratedValue]
	#[ORM\Column(type: 'integer')]
	protected int $id;

	public function getId(): int
	{
		return $this->id;
	}

	/** Saved already (has an id). */
	public function isPersisted(): bool
	{
		return isset($this->id);
	}
}
