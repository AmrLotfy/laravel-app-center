<?php

namespace AmrLotfy\AppCenter\Contracts;

use AmrLotfy\AppCenter\Support\Response;

interface AIChannelInterface extends ChannelInterface
{
    /**
     * Send a chat message and get a response.
     */
    public function chat(string|array $messages): Response;

    /**
     * Set the model to use.
     */
    public function model(string $model): self;

    /**
     * Convert text to speech.
     */
    public function tts(string $text): Response;
}
