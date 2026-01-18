<?php

namespace AmrLotfy\AppCenter\Contracts;

use AmrLotfy\AppCenter\Support\Response;

interface MessagingChannelInterface extends ChannelInterface
{
    /**
     * Send a text message.
     */
    public function send(string $to, string $message): Response;

    /**
     * Send a message with media attachment.
     */
    public function sendMedia(string $to, string $mediaUrl, ?string $caption = null): Response;
}
