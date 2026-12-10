<?php

declare(strict_types=1);

namespace App\Exception;

/**
 * The caller is not allowed to perform the action. Resources of other users throw EntityNotFoundException instead,
 * so their existence never leaks.
 */
class AccessDeniedException extends Exception
{
}
