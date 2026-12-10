<?php

declare(strict_types=1);

namespace App\Entity\Space;

use App\Entity\Identity\User;
use App\Entity\Interface\EntityInterface;
use App\Entity\Trait\CUDTrait;
use App\Entity\Trait\IdTrait;
use App\Repository\Space\SpaceRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * A user's project ("Omnetic", "Carvago"). Its prefix starts the keys of its todos (OMN-00001).
 *
 * The prefix is unique per owner — deleted spaces included, so a key is never handed out twice — and never changes:
 * the keys already given out would otherwise stop pointing at their todo.
 */
#[ORM\Entity(repositoryClass: SpaceRepository::class)]
#[ORM\UniqueConstraint(name: 'space_owner_prefix_unique', columns: ['owner_id', 'prefix'])]
#[ORM\HasLifecycleCallbacks]
class Space implements EntityInterface
{
	use IdTrait;
	use CUDTrait;

	public const string PREFIX_PATTERN = '/^[A-Z][A-Z0-9]{1,9}$/';

	#[ORM\ManyToOne(targetEntity: User::class)]
	#[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
	protected User $owner;

	#[ORM\Column(type: 'string', length: 80)]
	protected string $name;

	#[ORM\Column(type: 'string', length: 10)]
	protected string $prefix;

	/**
	 * The number of the last todo created in the space. Only ever grows (SpaceRepository::allocateTodoNumber):
	 * the todo key counter lives here, in application code — no sequence, trigger or auto-increment.
	 */
	#[ORM\Column(type: 'integer', options: ['default' => 0])]
	protected int $lastTodoNumber = 0;

	public function __construct(User $owner, string $name, string $prefix)
	{
		$this->owner = $owner;
		$this->prefix = self::normalizePrefix($prefix);
		$this->setName($name);
	}

	public static function normalizePrefix(string $prefix): string
	{
		return strtoupper(trim($prefix));
	}

	public function getOwner(): User
	{
		return $this->owner;
	}

	public function getName(): string
	{
		return $this->name;
	}

	public function setName(string $name): self
	{
		$this->name = trim($name);

		return $this;
	}

	public function getPrefix(): string
	{
		return $this->prefix;
	}

	public function getLastTodoNumber(): int
	{
		return $this->lastTodoNumber;
	}

	public function setLastTodoNumber(int $lastTodoNumber): self
	{
		$this->lastTodoNumber = $lastTodoNumber;

		return $this;
	}

	public function isOwnedBy(User $user): bool
	{
		return $this->owner->getId() === $user->getId();
	}
}
