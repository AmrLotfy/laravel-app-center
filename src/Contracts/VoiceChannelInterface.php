<?php

namespace AmrLotfy\AppCenter\Contracts;

use AmrLotfy\AppCenter\Support\Response;

interface VoiceChannelInterface extends ChannelInterface
{
    /**
     * Convert text to speech.
     */
    public function textToSpeech(string $text): Response;

    /**
     * Set the voice to use for text-to-speech.
     */
    public function voice(string $voice): self;

    /**
     * Get available voices.
     */
    public function getVoices(): Response;
}
