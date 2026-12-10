<?php

declare(strict_types=1);

namespace App\Tests\Unit\Business\Todo;

use App\Business\Todo\TodoKeyFormatter;
use App\Exception\InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class TodoKeyFormatterTest extends TestCase
{
	#[DataProvider('formats')]
	public function test_formats_prefix_and_padded_number(int $digits, string $prefix, int $number, string $expected): void
	{
		self::assertSame($expected, (new TodoKeyFormatter($digits))->format($prefix, $number));
	}

	/**
	 * @return iterable<string, array{int, string, int, string}>
	 */
	public static function formats(): iterable
	{
		yield 'default five digits' => [5, 'ZEN', 1, 'ZEN-00001'];
		yield 'other prefix' => [5, 'OMN', 42, 'OMN-00042'];
		yield 'exactly the width' => [5, 'CRV', 99999, 'CRV-99999'];
		yield 'never cut when longer' => [5, 'CRV', 100000, 'CRV-100000'];
		yield 'three digits from config' => [3, 'ZEN', 7, 'ZEN-007'];
		yield 'one digit' => [1, 'AB', 12, 'AB-12'];
	}

	public function test_rejects_number_below_one(): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new TodoKeyFormatter())->format('ZEN', 0);
	}

	public function test_rejects_misconfigured_digit_count(): void
	{
		$this->expectException(InvalidArgumentException::class);

		new TodoKeyFormatter(0);
	}

	/**
	 * @param array{prefix: string, number: int}|null $expected
	 */
	#[DataProvider('parses')]
	public function test_parses_keys(string $key, ?array $expected): void
	{
		self::assertSame($expected, (new TodoKeyFormatter())->parse($key));
	}

	/**
	 * @return iterable<string, array{string, array{prefix: string, number: int}|null}>
	 */
	public static function parses(): iterable
	{
		yield 'canonical' => ['OMN-00001', ['prefix' => 'OMN', 'number' => 1]];
		yield 'lower case' => ['omn-00042', ['prefix' => 'OMN', 'number' => 42]];
		yield 'other padding' => ['ZEN-7', ['prefix' => 'ZEN', 'number' => 7]];
		yield 'digits in prefix' => ['A1B2-00010', ['prefix' => 'A1B2', 'number' => 10]];
		yield 'no separator' => ['ZEN00001', null];
		yield 'zero' => ['ZEN-00000', null];
		yield 'prefix starting with a digit' => ['1ZEN-00001', null];
		yield 'garbage' => ['../etc/passwd', null];
	}

	public function test_format_and_parse_round_trip(): void
	{
		$formatter = new TodoKeyFormatter(6);

		self::assertSame(['prefix' => 'CRV', 'number' => 1234], $formatter->parse($formatter->format('CRV', 1234)));
	}
}
