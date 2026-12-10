<?php

declare(strict_types=1);

namespace App\Utils;

class Json
{
	/**
	 * @return array<mixed>
	 *
	 * @throws \JsonException
	 */
	public static function decode(string $json): array
	{
		$data = json_decode($json, true, 64, JSON_THROW_ON_ERROR);

		return is_array($data) ? $data : [];
	}

	/**
	 * @throws \JsonException
	 */
	public static function encode(mixed $data): string
	{
		return json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
	}
}
