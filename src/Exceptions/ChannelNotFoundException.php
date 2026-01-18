<?php

namespace AmrLotfy\AppCenter\Exceptions;

use Exception;

class ChannelNotFoundException extends Exception
{
    public function __construct(string $channel)
    {
        parent::__construct("Channel [{$channel}] is not configured or does not exist.");
    }
}
