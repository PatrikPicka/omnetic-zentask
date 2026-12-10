<?php

declare(strict_types=1);

namespace App\Business\Todo;

use App\Exception\InvalidArgumentException;

/**
 * Formats and parses Jira-like todo keys: "<PREFIX>-<number padded to TODO_KEY_DIGITS>", e.g. OMN-00001.
 * A number longer than the padding is never cut: the 100 000th todo with 5 digits is OMN-100000.
 */
readonly class TodoKeyFormatter
{
	public const string SEPARATOR = '-';

	public function __construct(
		private int $digits = 5,
	) {
		if ($digits < 1 || $digits > 12) {
			throw new InvalidArgumentException('TODO_KEY_DIGITS must be between 1 and 12.');
		}
	}

	public function format(string $prefix, int $number): string
	{
		if ($number < 1) {
			throw new InvalidArgumentException('A todo number starts at 1.');
		}

		return $prefix . self::SEPARATOR . str_pad((string) $number, $this->digits, '0', STR_PAD_LEFT);
	}

	/**
	 * @return array{prefix: string, number: int}|null null when the text is not a todo key
	 */
	public function parse(string $key): ?array
	{
		if (preg_match('/^([A-Z][A-Z0-9]{1,9})-(\d+)$/', strtoupper(trim($key)), $matches) !== 1) {
			return null;
		}

		$number = (int) $matches[2];

		return $number > 0 ? ['prefix' => $matches[1], 'number' => $number] : null;
	}
}
