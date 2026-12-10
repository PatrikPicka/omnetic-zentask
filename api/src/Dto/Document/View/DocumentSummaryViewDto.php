<?php

declare(strict_types=1);

namespace App\Dto\Document\View;

use JsonSerializable;

class DocumentSummaryViewDto implements JsonSerializable
{
	public function __construct(
		public string $slug,
		public string $title,
	) {
	}

	/**
	 * @return array<string, mixed>
	 */
	public function jsonSerialize(): array
	{
		return ['slug' => $this->slug, 'title' => $this->title];
	}
}
