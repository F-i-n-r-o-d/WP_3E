<?php

namespace App\Crosshair;

use Exception;

/**
 * A share code that cannot be read. The message is an English key of lang/cs.json,
 * so it can be shown to the user in their language with __($e->getMessage(), $e->replace).
 */
class CodeException extends Exception
{
    /**
     * @param  array<string, string|int>  $replace  values for the :placeholders in the message
     */
    public function __construct(string $message, public readonly array $replace = [])
    {
        parent::__construct($message);
    }
}
