<?php

namespace AmrLotfy\AppCenter\Contracts;

use AmrLotfy\AppCenter\Support\Response;

interface ChannelInterface
{
    /**
     * Get the channel name.
     */
    public function getName(): string;

    /**
     * Check if the channel is properly configured.
     */
    public function isConfigured(): bool;

    /**
     * Get the channel configuration.
     */
    public function getConfig(): array;
}
