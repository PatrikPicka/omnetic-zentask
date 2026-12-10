<?php

declare(strict_types=1);

namespace App\Entity\Trait\DateTrait;

use DateTime;
use Doctrine\ORM\Mapping as ORM;

trait DateCreatedTrait
{
	#[ORM\Column(type: 'datetime', nullable: false)]
	protected DateTime $dateCreated;

	public function getDateCreated(): DateTime
	{
		return $this->dateCreated;
	}

	public function setDateCreated(DateTime $dateCreated): self
	{
		$this->dateCreated = $dateCreated;

		return $this;
	}

	#[ORM\PrePersist]
	public function setCreatedValue(): void
	{
		$this->dateCreated = new DateTime();
		$this->dateUpdated = new DateTime();
	}
}
