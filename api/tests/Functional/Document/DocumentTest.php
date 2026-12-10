<?php

declare(strict_types=1);

namespace App\Tests\Functional\Document;

use App\Tests\Support\ApiTestCase;

/** Uses tests/Fixtures/documents (DOCUMENTS_DIR in .env.test). */
class DocumentTest extends ApiTestCase
{
	public function test_lists_markdown_files_index_first_without_login(): void
	{
		self::assertSame([
			['slug' => 'readme', 'title' => 'Zentask docs'],
			['slug' => 'architecture', 'title' => 'Architecture'],
			['slug' => 'no-title', 'title' => 'No title'],
		], $this->getJson('/api/v1/documents'));
	}

	public function test_renders_markdown_safely(): void
	{
		$document = $this->getJson('/api/v1/documents/architecture');

		self::assertSame('Architecture', $document['title']);
		self::assertStringContainsString('<table>', $document['html']);
		self::assertStringNotContainsString('<script>', $document['html']);
		self::assertStringNotContainsString('javascript:', $document['html']);
		self::assertStringStartsWith('# Architecture', $document['markdown']);
	}

	public function test_unknown_or_malicious_slugs_are_not_found(): void
	{
		$this->getJson('/api/v1/documents/missing', 404);
		$this->getJson('/api/v1/documents/notes', 404);
		$this->getJson('/api/v1/documents/..%2F..%2F.env', 404);
	}
}
