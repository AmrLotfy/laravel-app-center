<?php

namespace AmrLotfy\AppCenter\Channels\ElevenLabs;

use AmrLotfy\AppCenter\Channels\BaseChannel;
use AmrLotfy\AppCenter\Contracts\VoiceChannelInterface;
use AmrLotfy\AppCenter\Support\Response;

class ElevenLabsChannel extends BaseChannel implements VoiceChannelInterface
{
    protected array $requiredConfig = ['api_key'];
    protected string $selectedVoice;
    protected string $model;
    protected string $outputFormat;
    protected array $voiceSettings = [];

    /**
     * Get the channel name.
     */
    public function getName(): string
    {
        return 'elevenlabs';
    }

    /**
     * Boot the channel.
     */
    protected function boot(): void
    {
        $this->selectedVoice = $this->config['default_voice'] ?? 'rachel';
        $this->model = $this->config['default_model'] ?? 'eleven_monolingual_v1';
        $this->outputFormat = $this->config['output_format'] ?? 'mp3_44100_128';

        $this->http->setBaseUrl('https://api.elevenlabs.io/v1');

        if (!empty($this->config['api_key'])) {
            $this->http->setHeaders([
                'xi-api-key' => $this->config['api_key'],
                'Content-Type' => 'application/json',
            ]);
        }
    }

    /**
     * Set the voice to use.
     */
    public function voice(string $voice): self
    {
        $clone = clone $this;
        $clone->selectedVoice = $voice;
        return $clone;
    }

    /**
     * Set the model to use.
     */
    public function model(string $model): self
    {
        $clone = clone $this;
        $clone->model = $model;
        return $clone;
    }

    /**
     * Set the output format.
     * Options: mp3_44100_128, mp3_44100_192, pcm_16000, pcm_22050, pcm_24000, pcm_44100
     */
    public function format(string $format): self
    {
        $clone = clone $this;
        $clone->outputFormat = $format;
        return $clone;
    }

    /**
     * Set voice settings.
     */
    public function settings(float $stability = 0.5, float $similarityBoost = 0.75, float $style = 0.0, bool $useSpeakerBoost = true): self
    {
        $clone = clone $this;
        $clone->voiceSettings = [
            'stability' => $stability,
            'similarity_boost' => $similarityBoost,
            'style' => $style,
            'use_speaker_boost' => $useSpeakerBoost,
        ];
        return $clone;
    }

    /**
     * Convert text to speech.
     */
    public function textToSpeech(string $text): Response
    {
        $this->validateConfig();

        $voiceId = $this->resolveVoiceId($this->selectedVoice);

        $payload = [
            'text' => $text,
            'model_id' => $this->model,
        ];

        if (!empty($this->voiceSettings)) {
            $payload['voice_settings'] = $this->voiceSettings;
        }

        $response = $this->http->postRaw(
            "text-to-speech/{$voiceId}?output_format={$this->outputFormat}",
            $payload
        );

        if ($response->success()) {
            return Response::success([
                'audio' => $response->data('content'),
                'format' => $this->outputFormat,
                'voice' => $this->selectedVoice,
                'model' => $this->model,
            ]);
        }

        return $response;
    }

    /**
     * Convert text to speech with streaming.
     */
    public function textToSpeechStream(string $text): Response
    {
        $this->validateConfig();

        $voiceId = $this->resolveVoiceId($this->selectedVoice);

        $payload = [
            'text' => $text,
            'model_id' => $this->model,
        ];

        if (!empty($this->voiceSettings)) {
            $payload['voice_settings'] = $this->voiceSettings;
        }

        return $this->http->postRaw(
            "text-to-speech/{$voiceId}/stream?output_format={$this->outputFormat}",
            $payload
        );
    }

    /**
     * Save text-to-speech output to a file.
     */
    public function textToSpeechSave(string $text, string $filePath): Response
    {
        $response = $this->textToSpeech($text);

        if ($response->failed()) {
            return $response;
        }

        $audio = $response->data('audio');

        if (file_put_contents($filePath, $audio) === false) {
            return Response::failure('Failed to save audio file');
        }

        return Response::success([
            'file_path' => $filePath,
            'format' => $this->outputFormat,
            'voice' => $this->selectedVoice,
            'size' => strlen($audio),
        ]);
    }

    /**
     * Get available voices.
     */
    public function getVoices(): Response
    {
        $this->validateConfig();
        return $this->http->get('voices');
    }

    /**
     * Get voice details.
     */
    public function getVoice(string $voiceId): Response
    {
        $this->validateConfig();
        return $this->http->get("voices/{$voiceId}");
    }

    /**
     * Get default voice settings for a voice.
     */
    public function getVoiceSettings(string $voiceId): Response
    {
        $this->validateConfig();
        return $this->http->get("voices/{$voiceId}/settings");
    }

    /**
     * Get available models.
     */
    public function getModels(): Response
    {
        $this->validateConfig();
        return $this->http->get('models');
    }

    /**
     * Get user info and subscription details.
     */
    public function getUserInfo(): Response
    {
        $this->validateConfig();
        return $this->http->get('user');
    }

    /**
     * Get subscription info.
     */
    public function getSubscription(): Response
    {
        $this->validateConfig();
        return $this->http->get('user/subscription');
    }

    /**
     * Get character usage history.
     */
    public function getUsageHistory(): Response
    {
        $this->validateConfig();
        return $this->http->get('history');
    }

    /**
     * Resolve a voice name to a voice ID.
     * Supports both voice IDs and common voice names.
     */
    protected function resolveVoiceId(string $voice): string
    {
        // Common voice name mappings
        $voiceMap = [
            'rachel' => 'EXAVITQu4vr4xnSDxMaL',
            'domi' => 'AZnzlk1XvdvUeBnXmlld',
            'bella' => 'EXAVITQu4vr4xnSDxMaL',
            'antoni' => 'ErXwobaYiN019PkySvjV',
            'elli' => 'MF3mGyEYCl7XYWbV9V6O',
            'josh' => 'TxGEqnHWrfWFTfGW9XjX',
            'arnold' => 'VR6AewLTigWG4xSOukaG',
            'adam' => 'pNInz6obpgDQGcFmaJgB',
            'sam' => 'yoZ06aMxZJJ28mfd3POQ',
        ];

        // If the voice is a known name, return its ID
        if (isset($voiceMap[strtolower($voice)])) {
            return $voiceMap[strtolower($voice)];
        }

        // Otherwise assume it's already a voice ID
        return $voice;
    }
}
