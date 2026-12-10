<?php

declare(strict_types=1);

namespace App\Entity\Trait\DateTrait;

use DateTime;
use Doctrine\ORM\Mapping as ORM;

trait DateDeletedTrait
{
	#[ORM\Column(type: 'datetime', nullable: true)]
	protected ?DateTime $dateDeleted = null;

	public function getDateDeleted(): ?DateTime
	{
		return $this->dateDeleted;
	}

	public function setDateDeleted(?DateTime $dateDeleted): self
	{
		$this->dateDeleted = $dateDeleted;

		return $this;
	}

	public function isDeleted(): bool
	{
		return $this->getDateDeleted() !== null;
	}
}
