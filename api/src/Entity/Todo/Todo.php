<?php

declare(strict_types=1);

namespace App\Entity\Todo;

use App\Entity\Space\Space;
use App\Entity\Interface\EntityInterface;
use App\Entity\Trait\CUDTrait;
use App\Entity\Trait\IdTrait;
use App\Repository\Todo\TodoRepository;
use DateTime;
use Doctrine\ORM\Mapping as ORM;

/**
 * The key (OMN-00001) is generated once, when the todo is created, and stored: changing TODO_KEY_DIGITS later never
 * renames existing todos. (space, number) is the source of truth, the stored key its formatted copy.
 */
#[ORM\Entity(repositoryClass: TodoRepository::class)]
#[ORM\UniqueConstraint(name: 'todo_space_number_unique', columns: ['space_id', 'number'])]
#[ORM\UniqueConstraint(name: 'todo_space_key_unique', columns: ['space_id', 'key'])]
#[ORM\HasLifecycleCallbacks]
class Todo implements EntityInterface
{
	use IdTrait;
	use CUDTrait;

	#[ORM\ManyToOne(targetEntity: Space::class)]
	#[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
	protected Space $space;

	#[ORM\Column(type: 'integer')]
	protected int $number;

	#[ORM\Column(name: '`key`', type: 'string', length: 32)]
	protected string $key;

	#[ORM\Column(type: 'string', length: 255)]
	protected string $title;

	#[ORM\Column(type: 'text', nullable: true)]
	protected ?string $description = null;

	#[ORM\Column(type: 'datetime', nullable: true)]
	protected ?DateTime $completedAt = null;

	public function __construct(Space $space, int $number, string $key, string $title)
	{
		$this->space = $space;
		$this->number = $number;
		$this->key = $key;
		$this->setTitle($title);
	}

	public function getSpace(): Space
	{
		return $this->space;
	}

	public function getNumber(): int
	{
		return $this->number;
	}

	public function getKey(): string
	{
		return $this->key;
	}

	public function getTitle(): string
	{
		return $this->title;
	}

	public function setTitle(string $title): self
	{
		$this->title = trim($title);

		return $this;
	}

	public function getDescription(): ?string
	{
		return $this->description;
	}

	/** Blank text is stored as null — the todo simply has no description. */
	public function setDescription(?string $description): self
	{
		$description = $description !== null ? trim($description) : null;
		$this->description = $description === '' ? null : $description;

		return $this;
	}

	public function getCompletedAt(): ?DateTime
	{
		return $this->completedAt;
	}

	public function isCompleted(): bool
	{
		return $this->completedAt !== null;
	}

	/** Completing an already completed todo keeps the original completion time. */
	public function complete(): self
	{
		$this->completedAt ??= new DateTime();

		return $this;
	}

	public function reopen(): self
	{
		$this->completedAt = null;

		return $this;
	}
}
