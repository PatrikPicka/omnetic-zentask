<?php

declare(strict_types=1);

namespace App\Exception;

/**
 * The request conflicts with the current state (a username or space prefix that is already taken).
 */
class ConflictException extends Exception
{
}
