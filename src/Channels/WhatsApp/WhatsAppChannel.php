<?php

namespace AmrLotfy\AppCenter\Channels\WhatsApp;

use AmrLotfy\AppCenter\Channels\BaseChannel;
use AmrLotfy\AppCenter\Contracts\MessagingChannelInterface;
use AmrLotfy\AppCenter\Support\Response;

class WhatsAppChannel extends BaseChannel implements MessagingChannelInterface
{
    protected array $requiredConfig = ['access_token', 'phone_number_id'];
    protected string $apiVersion = 'v23.0';

    /**
     * Get the channel name.
     */
    public function getName(): string
    {
        return 'whatsapp';
    }

    /**
     * Boot the channel.
     */
    protected function boot(): void
    {
        $this->apiVersion = $this->config['api_version'] ?? 'v23.0';

        $baseUrl = "https://graph.facebook.com/{$this->apiVersion}";
        $this->http->setBaseUrl($baseUrl);

        if (!empty($this->config['access_token'])) {
            $this->http->setBearerToken($this->config['access_token']);
        }
    }

    /**
     * Send a text message.
     */
    public function send(string $to, string $message): Response
    {
        $this->validateConfig();

        $phoneNumberId = $this->config['phone_number_id'];

        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $this->formatPhoneNumber($to),
            'type' => 'text',
            'text' => [
                'preview_url' => true,
                'body' => $message,
            ],
        ];

        return $this->http->post("{$phoneNumberId}/messages", $payload);
    }

    /**
     * Send a template message.
     */
    public function sendTemplate(string $to, string $templateName, array $components = [], string $language = 'en'): Response
    {
        $this->validateConfig();

        $phoneNumberId = $this->config['phone_number_id'];

        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $this->formatPhoneNumber($to),
            'type' => 'template',
            'template' => [
                'name' => $templateName,
                'language' => [
                    'code' => $language,
                ],
            ],
        ];

        if (!empty($components)) {
            $payload['template']['components'] = $components;
        }

        return $this->http->post("{$phoneNumberId}/messages", $payload);
    }

    /**
     * Send a media message (image, document, audio, video).
     */
    public function sendMedia(string $to, string $mediaUrl, ?string $caption = null): Response
    {
        return $this->sendImage($to, $mediaUrl, $caption);
    }

    /**
     * Send an image message.
     */
    public function sendImage(string $to, string $imageUrl, ?string $caption = null): Response
    {
        $this->validateConfig();

        $phoneNumberId = $this->config['phone_number_id'];

        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $this->formatPhoneNumber($to),
            'type' => 'image',
            'image' => [
                'link' => $imageUrl,
            ],
        ];

        if ($caption) {
            $payload['image']['caption'] = $caption;
        }

        return $this->http->post("{$phoneNumberId}/messages", $payload);
    }

    /**
     * Send a document message.
     */
    public function sendDocument(string $to, string $documentUrl, ?string $caption = null, ?string $filename = null): Response
    {
        $this->validateConfig();

        $phoneNumberId = $this->config['phone_number_id'];

        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $this->formatPhoneNumber($to),
            'type' => 'document',
            'document' => [
                'link' => $documentUrl,
            ],
        ];

        if ($caption) {
            $payload['document']['caption'] = $caption;
        }

        if ($filename) {
            $payload['document']['filename'] = $filename;
        }

        return $this->http->post("{$phoneNumberId}/messages", $payload);
    }

    /**
     * Send an audio message.
     */
    public function sendAudio(string $to, string $audioUrl): Response
    {
        $this->validateConfig();

        $phoneNumberId = $this->config['phone_number_id'];

        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $this->formatPhoneNumber($to),
            'type' => 'audio',
            'audio' => [
                'link' => $audioUrl,
            ],
        ];

        return $this->http->post("{$phoneNumberId}/messages", $payload);
    }

    /**
     * Send a video message.
     */
    public function sendVideo(string $to, string $videoUrl, ?string $caption = null): Response
    {
        $this->validateConfig();

        $phoneNumberId = $this->config['phone_number_id'];

        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $this->formatPhoneNumber($to),
            'type' => 'video',
            'video' => [
                'link' => $videoUrl,
            ],
        ];

        if ($caption) {
            $payload['video']['caption'] = $caption;
        }

        return $this->http->post("{$phoneNumberId}/messages", $payload);
    }

    /**
     * Send a location message.
     */
    public function sendLocation(string $to, float $latitude, float $longitude, ?string $name = null, ?string $address = null): Response
    {
        $this->validateConfig();

        $phoneNumberId = $this->config['phone_number_id'];

        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $this->formatPhoneNumber($to),
            'type' => 'location',
            'location' => [
                'latitude' => $latitude,
                'longitude' => $longitude,
            ],
        ];

        if ($name) {
            $payload['location']['name'] = $name;
        }

        if ($address) {
            $payload['location']['address'] = $address;
        }

        return $this->http->post("{$phoneNumberId}/messages", $payload);
    }

    /**
     * Send interactive buttons message.
     */
    public function sendButtons(string $to, string $bodyText, array $buttons, ?string $header = null, ?string $footer = null): Response
    {
        $this->validateConfig();

        $phoneNumberId = $this->config['phone_number_id'];

        $action = [
            'buttons' => array_map(function ($button, $index) {
                return [
                    'type' => 'reply',
                    'reply' => [
                        'id' => $button['id'] ?? "button_{$index}",
                        'title' => $button['title'],
                    ],
                ];
            }, $buttons, array_keys($buttons)),
        ];

        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $this->formatPhoneNumber($to),
            'type' => 'interactive',
            'interactive' => [
                'type' => 'button',
                'body' => [
                    'text' => $bodyText,
                ],
                'action' => $action,
            ],
        ];

        if ($header) {
            $payload['interactive']['header'] = [
                'type' => 'text',
                'text' => $header,
            ];
        }

        if ($footer) {
            $payload['interactive']['footer'] = [
                'text' => $footer,
            ];
        }

        return $this->http->post("{$phoneNumberId}/messages", $payload);
    }

    /**
     * Mark a message as read.
     */
    public function markAsRead(string $messageId): Response
    {
        $this->validateConfig();

        $phoneNumberId = $this->config['phone_number_id'];

        $payload = [
            'messaging_product' => 'whatsapp',
            'status' => 'read',
            'message_id' => $messageId,
        ];

        return $this->http->post("{$phoneNumberId}/messages", $payload);
    }

    /**
     * Get business profile.
     */
    public function getBusinessProfile(): Response
    {
        $this->validateConfig();

        $phoneNumberId = $this->config['phone_number_id'];

        return $this->http->get("{$phoneNumberId}/whatsapp_business_profile", [
            'fields' => 'about,address,description,email,profile_picture_url,websites,vertical',
        ]);
    }

    /**
     * Format phone number (remove + if present and ensure it's just numbers).
     */
    protected function formatPhoneNumber(string $phoneNumber): string
    {
        // Remove all non-numeric characters except +
        $cleaned = preg_replace('/[^0-9+]/', '', $phoneNumber);

        // Remove leading + if present
        return ltrim($cleaned, '+');
    }
}
