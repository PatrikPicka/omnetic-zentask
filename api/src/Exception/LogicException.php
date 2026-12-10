<?php

declare(strict_types=1);

namespace App\Exception;

/**
 * A business rule was violated (e.g. deleting the last space). The message is shown to the user.
 */
class LogicException extends Exception
{
}
