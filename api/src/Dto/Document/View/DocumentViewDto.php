<?php

declare(strict_types=1);

namespace App\Dto\Document\View;

use JsonSerializable;

class DocumentViewDto implements JsonSerializable
{
	public function __construct(
		public string $slug,
		public string $title,
		public string $markdown,
		/** Rendered by league/commonmark with raw HTML escaped and unsafe links removed. */
		public string $html,
	) {
	}

	/**
	 * @return array<string, mixed>
	 */
	public function jsonSerialize(): array
	{
		return ['slug' => $this->slug, 'title' => $this->title, 'markdown' => $this->markdown, 'html' => $this->html];
	}
}
