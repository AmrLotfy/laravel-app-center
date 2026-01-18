<?php

namespace AmrLotfy\AppCenter\Channels\OpenAI;

use AmrLotfy\AppCenter\Channels\BaseChannel;
use AmrLotfy\AppCenter\Contracts\AIChannelInterface;
use AmrLotfy\AppCenter\Support\Response;

class OpenAIChannel extends BaseChannel implements AIChannelInterface
{
    protected array $requiredConfig = ['api_key'];
    protected string $selectedModel;
    protected string $ttsModel;
    protected string $ttsVoice;
    protected float $temperature = 0.7;
    protected ?int $maxTokens = null;
    protected ?string $systemPrompt = null;
    protected float $ttsSpeed = 1.0;

    /**
     * Get the channel name.
     */
    public function getName(): string
    {
        return 'openai';
    }

    /**
     * Boot the channel.
     */
    protected function boot(): void
    {
        $this->selectedModel = $this->config['default_model'] ?? 'gpt-4';
        $this->ttsModel = $this->config['tts_model'] ?? 'tts-1';
        $this->ttsVoice = $this->config['tts_voice'] ?? 'alloy';

        $this->http->setBaseUrl('https://api.openai.com/v1');

        if (!empty($this->config['api_key'])) {
            $this->http->setBearerToken($this->config['api_key']);
            $this->http->setHeaders([
                'Content-Type' => 'application/json',
            ]);

            if (!empty($this->config['organization'])) {
                $this->http->setHeaders([
                    'OpenAI-Organization' => $this->config['organization'],
                ]);
            }
        }
    }

    /**
     * Set the model to use for chat.
     */
    public function model(string $model): self
    {
        $clone = clone $this;
        $clone->selectedModel = $model;
        return $clone;
    }

    /**
     * Set the temperature for responses.
     */
    public function temperature(float $temperature): self
    {
        $clone = clone $this;
        $clone->temperature = max(0, min(2, $temperature));
        return $clone;
    }

    /**
     * Set the max tokens for responses.
     */
    public function maxTokens(int $tokens): self
    {
        $clone = clone $this;
        $clone->maxTokens = $tokens;
        return $clone;
    }

    /**
     * Set a system prompt.
     */
    public function system(string $prompt): self
    {
        $clone = clone $this;
        $clone->systemPrompt = $prompt;
        return $clone;
    }

    /**
     * Send a chat message and get a response.
     */
    public function chat(string|array $messages): Response
    {
        $this->validateConfig();

        // Convert string to messages array
        if (is_string($messages)) {
            $messages = [
                ['role' => 'user', 'content' => $messages],
            ];
        }

        // Add system prompt if set
        if ($this->systemPrompt) {
            array_unshift($messages, [
                'role' => 'system',
                'content' => $this->systemPrompt,
            ]);
        }

        $payload = [
            'model' => $this->selectedModel,
            'messages' => $messages,
            'temperature' => $this->temperature,
        ];

        if ($this->maxTokens) {
            $payload['max_tokens'] = $this->maxTokens;
        }

        $response = $this->http->post('chat/completions', $payload);

        if ($response->isSuccess()) {
            $data = $response->data();
            $content = $data['choices'][0]['message']['content'] ?? null;

            return Response::success([
                'content' => $content,
                'message' => $data['choices'][0]['message'] ?? null,
                'model' => $data['model'] ?? $this->selectedModel,
                'usage' => $data['usage'] ?? null,
                'finish_reason' => $data['choices'][0]['finish_reason'] ?? null,
                'raw' => $data,
            ]);
        }

        return $response;
    }

    /**
     * Send a chat with conversation history.
     */
    public function conversation(array $messages): Response
    {
        return $this->chat($messages);
    }

    /**
     * Set the voice for TTS.
     */
    public function voice(string $voice): self
    {
        $clone = clone $this;
        $clone->ttsVoice = $voice;
        return $clone;
    }

    /**
     * Set the speed for TTS.
     */
    public function speed(float $speed): self
    {
        $clone = clone $this;
        $clone->ttsSpeed = max(0.25, min(4.0, $speed));
        return $clone;
    }

    /**
     * Set the TTS model.
     */
    public function ttsModel(string $model): self
    {
        $clone = clone $this;
        $clone->ttsModel = $model;
        return $clone;
    }

    /**
     * Convert text to speech.
     */
    public function tts(string $text): Response
    {
        $this->validateConfig();

        $payload = [
            'model' => $this->ttsModel,
            'input' => $text,
            'voice' => $this->ttsVoice,
            'speed' => $this->ttsSpeed,
        ];

        $response = $this->http->postRaw('audio/speech', $payload);

        if ($response->success()) {
            return Response::success([
                'audio' => $response->data('content'),
                'format' => 'mp3',
                'voice' => $this->ttsVoice,
                'model' => $this->ttsModel,
            ]);
        }

        return $response;
    }

    /**
     * Save TTS output to a file.
     */
    public function ttsSave(string $text, string $filePath): Response
    {
        $response = $this->tts($text);

        if ($response->failed()) {
            return $response;
        }

        $audio = $response->data('audio');

        if (file_put_contents($filePath, $audio) === false) {
            return Response::failure('Failed to save audio file');
        }

        return Response::success([
            'file_path' => $filePath,
            'format' => 'mp3',
            'voice' => $this->ttsVoice,
            'size' => strlen($audio),
        ]);
    }

    /**
     * Transcribe audio to text (Whisper).
     */
    public function transcribe(string $audioFilePath, string $language = 'en'): Response
    {
        $this->validateConfig();

        if (!file_exists($audioFilePath)) {
            return Response::failure('Audio file not found');
        }

        $multipart = [
            [
                'name' => 'file',
                'contents' => fopen($audioFilePath, 'r'),
                'filename' => basename($audioFilePath),
            ],
            [
                'name' => 'model',
                'contents' => 'whisper-1',
            ],
            [
                'name' => 'language',
                'contents' => $language,
            ],
        ];

        return $this->http->postMultipart('audio/transcriptions', $multipart);
    }

    /**
     * Generate an image with DALL-E.
     */
    public function image(string $prompt, string $size = '1024x1024', int $count = 1, string $quality = 'standard'): Response
    {
        $this->validateConfig();

        $payload = [
            'model' => 'dall-e-3',
            'prompt' => $prompt,
            'size' => $size,
            'n' => $count,
            'quality' => $quality,
        ];

        $response = $this->http->post('images/generations', $payload);

        if ($response->success()) {
            $data = $response->data();
            return Response::success([
                'images' => $data['data'] ?? [],
                'raw' => $data,
            ]);
        }

        return $response;
    }

    /**
     * Generate embeddings for text.
     */
    public function embeddings(string|array $input, string $model = 'text-embedding-ada-002'): Response
    {
        $this->validateConfig();

        $payload = [
            'model' => $model,
            'input' => $input,
        ];

        return $this->http->post('embeddings', $payload);
    }

    /**
     * List available models.
     */
    public function getModels(): Response
    {
        $this->validateConfig();
        return $this->http->get('models');
    }

    /**
     * Get model details.
     */
    public function getModel(string $modelId): Response
    {
        $this->validateConfig();
        return $this->http->get("models/{$modelId}");
    }

    /**
     * Moderate content.
     */
    public function moderate(string $input): Response
    {
        $this->validateConfig();

        return $this->http->post('moderations', [
            'input' => $input,
        ]);
    }
}
