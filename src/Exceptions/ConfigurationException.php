<?php

namespace AmrLotfy\AppCenter\Exceptions;

use Exception;

class ConfigurationException extends Exception
{
    public function __construct(string $channel, string $missingKey)
    {
        parent::__construct("Channel [{$channel}] is missing required configuration: {$missingKey}");
    }
}
