<?php

namespace AmrLotfy\AppCenter\Exceptions;

use Exception;

class ApiException extends Exception
{
    protected array $context;

    public function __construct(string $message, int $code = 0, array $context = [], ?Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
        $this->context = $context;
    }

    /**
     * Get the exception context.
     */
    public function getContext(): array
    {
        return $this->context;
    }
}
