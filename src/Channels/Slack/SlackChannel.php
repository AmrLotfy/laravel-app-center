<?php

namespace AmrLotfy\AppCenter\Channels\Slack;

use AmrLotfy\AppCenter\Channels\BaseChannel;
use AmrLotfy\AppCenter\Contracts\MessagingChannelInterface;
use AmrLotfy\AppCenter\Support\Response;

class SlackChannel extends BaseChannel implements MessagingChannelInterface
{
    protected array $requiredConfig = [];
    protected ?string $webhookUrl = null;
    protected ?string $customChannel = null;
    protected array $attachments = [];
    protected array $blocks = [];

    /**
     * Get the channel name.
     */
    public function getName(): string
    {
        return 'slack';
    }

    /**
     * Boot the channel.
     */
    protected function boot(): void
    {
        if (!empty($this->config['bot_token'])) {
            $this->http->setBaseUrl('https://slack.com/api');
            $this->http->setBearerToken($this->config['bot_token']);
        }
    }

    /**
     * Set a custom webhook URL for this request.
     */
    public function webhook(string $url): self
    {
        $clone = clone $this;
        $clone->webhookUrl = $url;
        return $clone;
    }

    /**
     * Set the channel to send to.
     */
    public function to(string $channel): self
    {
        $clone = clone $this;
        $clone->customChannel = $channel;
        return $clone;
    }

    /**
     * Add attachments to the message.
     */
    public function withAttachments(array $attachments): self
    {
        $clone = clone $this;
        $clone->attachments = $attachments;
        return $clone;
    }

    /**
     * Add blocks to the message.
     */
    public function withBlocks(array $blocks): self
    {
        $clone = clone $this;
        $clone->blocks = $blocks;
        return $clone;
    }

    /**
     * Send a message to a channel.
     */
    public function send(string $to, string $message): Response
    {
        $channel = $this->customChannel ?? $to;

        // Use webhook if set
        if ($this->webhookUrl) {
            return $this->sendViaWebhook($message);
        }

        // Otherwise use Bot API
        return $this->sendViaBot($channel, $message);
    }

    /**
     * Send a simple message (convenience method).
     */
    public function message(string $channel, string $text): Response
    {
        return $this->send($channel, $text);
    }

    /**
     * Send a message via webhook.
     */
    protected function sendViaWebhook(string $message): Response
    {
        $payload = ['text' => $message];

        if (!empty($this->attachments)) {
            $payload['attachments'] = $this->attachments;
        }

        if (!empty($this->blocks)) {
            $payload['blocks'] = $this->blocks;
        }

        return $this->http->post($this->webhookUrl, $payload);
    }

    /**
     * Send a message via Bot API.
     */
    protected function sendViaBot(string $channel, string $message): Response
    {
        $this->validateConfig();

        $payload = [
            'channel' => $channel,
            'text' => $message,
        ];

        if (!empty($this->attachments)) {
            $payload['attachments'] = $this->attachments;
        }

        if (!empty($this->blocks)) {
            $payload['blocks'] = $this->blocks;
        }

        $response = $this->http->post('chat.postMessage', $payload);

        // Slack API returns ok: true/false in the response body
        if ($response->success() && isset($response['ok']) && $response['ok'] === false) {
            return Response::failure(
                $response['error'] ?? 'Unknown Slack error',
                $response->data(),
                200
            );
        }

        return $response;
    }

    /**
     * Send a media message.
     */
    public function sendMedia(string $to, string $mediaUrl, ?string $caption = null): Response
    {
        $blocks = [
            [
                'type' => 'image',
                'image_url' => $mediaUrl,
                'alt_text' => $caption ?? 'Image',
            ],
        ];

        if ($caption) {
            array_unshift($blocks, [
                'type' => 'section',
                'text' => [
                    'type' => 'mrkdwn',
                    'text' => $caption,
                ],
            ]);
        }

        return $this->withBlocks($blocks)->send($to, $caption ?? 'Image');
    }

    /**
     * Send a message with a custom payload.
     */
    public function sendPayload(array $payload): Response
    {
        if ($this->webhookUrl) {
            return $this->http->post($this->webhookUrl, $payload);
        }

        $this->validateConfig();
        return $this->http->post('chat.postMessage', $payload);
    }

    /**
     * List channels.
     */
    public function listChannels(int $limit = 100): Response
    {
        $this->validateConfig();

        return $this->http->get('conversations.list', [
            'limit' => $limit,
            'types' => 'public_channel,private_channel',
        ]);
    }

    /**
     * Get channel info.
     */
    public function getChannelInfo(string $channelId): Response
    {
        $this->validateConfig();

        return $this->http->get('conversations.info', [
            'channel' => $channelId,
        ]);
    }

    /**
     * Validate configuration for Bot API.
     */
    protected function validateConfig(): void
    {
        $this->requiredConfig = ['bot_token'];
        parent::validateConfig();
    }

    /**
     * Check if the channel is configured.
     */
    public function isConfigured(): bool
    {
        return !empty($this->config['webhook_url']) || !empty($this->config['bot_token']);
    }
}
