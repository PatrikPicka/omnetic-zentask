<?php

declare(strict_types=1);

namespace App\Service\Document;

use App\Dto\Document\View\DocumentSummaryViewDto;
use App\Dto\Document\View\DocumentViewDto;
use App\Exception\EntityNotFoundException;
use League\CommonMark\GithubFlavoredMarkdownConverter;

/**
 * Developer documentation: the Markdown files of the repository's _documents folder, rendered for the /docs page.
 *
 * Only files listed from the folder can be opened (the slug is looked up, never used as a path), so no request can
 * read anything outside it.
 */
readonly class DocumentService
{
	/** The index page is always first. */
	private const string INDEX_SLUG = 'readme';

	public function __construct(
		private string $documentsDir,
	) {
	}

	/**
	 * @return array<DocumentSummaryViewDto>
	 */
	public function list(): array
	{
		$documents = [];
		foreach ($this->files() as $slug => $path) {
			$documents[] = new DocumentSummaryViewDto($slug, $this->title($slug, (string) file_get_contents($path)));
		}

		usort($documents, static fn (DocumentSummaryViewDto $a, DocumentSummaryViewDto $b): int => [$a->slug !== self::INDEX_SLUG, $a->title] <=> [$b->slug !== self::INDEX_SLUG, $b->title]);

		return $documents;
	}

	public function get(string $slug): DocumentViewDto
	{
		$path = $this->files()[strtolower($slug)] ?? throw new EntityNotFoundException('The document was not found.');
		$markdown = (string) file_get_contents($path);

		$converter = new GithubFlavoredMarkdownConverter([
			'html_input' => 'escape',
			'allow_unsafe_links' => false,
			'max_nesting_level' => 50,
		]);

		return new DocumentViewDto(strtolower($slug), $this->title($slug, $markdown), $markdown, $converter->convert($markdown)->getContent());
	}

	/**
	 * @return array<string, string> slug → absolute path
	 */
	private function files(): array
	{
		$files = [];
		foreach (glob(rtrim($this->documentsDir, '/') . '/*.md') ?: [] as $path) {
			$slug = strtolower(basename($path, '.md'));

			if (preg_match('/^[a-z0-9][a-z0-9_-]*$/', $slug) === 1) {
				$files[$slug] = $path;
			}
		}

		return $files;
	}

	/** The first "# Heading" of the file, or its name. */
	private function title(string $slug, string $markdown): string
	{
		if (preg_match('/^#\s+(.+)$/m', $markdown, $matches) === 1) {
			return trim($matches[1]);
		}

		return ucfirst(str_replace(['-', '_'], ' ', $slug));
	}
}
