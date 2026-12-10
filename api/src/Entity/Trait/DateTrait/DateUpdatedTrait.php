<?php

declare(strict_types=1);

namespace App\Entity\Trait\DateTrait;

use DateTime;
use Doctrine\ORM\Mapping as ORM;

trait DateUpdatedTrait
{
	#[ORM\Column(type: 'datetime', nullable: false)]
	protected DateTime $dateUpdated;

	public function getDateUpdated(): DateTime
	{
		return $this->dateUpdated;
	}

	public function setDateUpdated(DateTime $dateUpdated): self
	{
		$this->dateUpdated = $dateUpdated;

		return $this;
	}

	#[ORM\PreUpdate]
	public function setDateUpdatedValue(): void
	{
		$this->dateUpdated = new DateTime();
	}
}
