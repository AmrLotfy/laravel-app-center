<?php

namespace AmrLotfy\AppCenter\Channels\Telegram;

use AmrLotfy\AppCenter\Channels\BaseChannel;
use AmrLotfy\AppCenter\Contracts\MessagingChannelInterface;
use AmrLotfy\AppCenter\Support\Response;

class TelegramChannel extends BaseChannel implements MessagingChannelInterface
{
    protected array $requiredConfig = ['bot_token'];
    protected string $parseMode = 'HTML';
    protected ?array $replyMarkup = null;
    protected bool $disableNotification = false;
    protected ?int $replyToMessageId = null;

    /**
     * Get the channel name.
     */
    public function getName(): string
    {
        return 'telegram';
    }

    /**
     * Boot the channel.
     */
    protected function boot(): void
    {
        $this->parseMode = $this->config['parse_mode'] ?? 'HTML';

        if (!empty($this->config['bot_token'])) {
            $baseUrl = "https://api.telegram.org/bot{$this->config['bot_token']}";
            $this->http->setBaseUrl($baseUrl);
        }
    }

    /**
     * Set parse mode (HTML, Markdown, MarkdownV2).
     */
    public function parseMode(string $mode): self
    {
        $clone = clone $this;
        $clone->parseMode = $mode;
        return $clone;
    }

    /**
     * Disable notification for the message.
     */
    public function silent(): self
    {
        $clone = clone $this;
        $clone->disableNotification = true;
        return $clone;
    }

    /**
     * Reply to a specific message.
     */
    public function replyTo(int $messageId): self
    {
        $clone = clone $this;
        $clone->replyToMessageId = $messageId;
        return $clone;
    }

    /**
     * Add inline keyboard buttons.
     */
    public function withInlineKeyboard(array $buttons): self
    {
        $clone = clone $this;
        $clone->replyMarkup = [
            'inline_keyboard' => $buttons,
        ];
        return $clone;
    }

    /**
     * Add reply keyboard buttons.
     */
    public function withKeyboard(array $buttons, bool $oneTime = false, bool $resize = true): self
    {
        $clone = clone $this;
        $clone->replyMarkup = [
            'keyboard' => $buttons,
            'one_time_keyboard' => $oneTime,
            'resize_keyboard' => $resize,
        ];
        return $clone;
    }

    /**
     * Remove keyboard.
     */
    public function removeKeyboard(): self
    {
        $clone = clone $this;
        $clone->replyMarkup = [
            'remove_keyboard' => true,
        ];
        return $clone;
    }

    /**
     * Send a text message.
     */
    public function send(string $to, string $message): Response
    {
        $this->validateConfig();

        $payload = [
            'chat_id' => $to,
            'text' => $message,
            'parse_mode' => $this->parseMode,
        ];

        if ($this->disableNotification) {
            $payload['disable_notification'] = true;
        }

        if ($this->replyToMessageId) {
            $payload['reply_to_message_id'] = $this->replyToMessageId;
        }

        if ($this->replyMarkup) {
            $payload['reply_markup'] = json_encode($this->replyMarkup);
        }

        return $this->makeRequest('sendMessage', $payload);
    }

    /**
     * Send a photo.
     */
    public function sendPhoto(string $chatId, string $photo, ?string $caption = null): Response
    {
        $this->validateConfig();

        $payload = [
            'chat_id' => $chatId,
            'photo' => $photo,
        ];

        if ($caption) {
            $payload['caption'] = $caption;
            $payload['parse_mode'] = $this->parseMode;
        }

        if ($this->replyMarkup) {
            $payload['reply_markup'] = json_encode($this->replyMarkup);
        }

        return $this->makeRequest('sendPhoto', $payload);
    }

    /**
     * Send a media message (alias for sendPhoto).
     */
    public function sendMedia(string $to, string $mediaUrl, ?string $caption = null): Response
    {
        return $this->sendPhoto($to, $mediaUrl, $caption);
    }

    /**
     * Send a document.
     */
    public function sendDocument(string $chatId, string $document, ?string $caption = null, ?string $filename = null): Response
    {
        $this->validateConfig();

        $payload = [
            'chat_id' => $chatId,
            'document' => $document,
        ];

        if ($caption) {
            $payload['caption'] = $caption;
            $payload['parse_mode'] = $this->parseMode;
        }

        if ($this->replyMarkup) {
            $payload['reply_markup'] = json_encode($this->replyMarkup);
        }

        return $this->makeRequest('sendDocument', $payload);
    }

    /**
     * Send an audio file.
     */
    public function sendAudio(string $chatId, string $audio, ?string $caption = null, ?string $title = null, ?string $performer = null): Response
    {
        $this->validateConfig();

        $payload = [
            'chat_id' => $chatId,
            'audio' => $audio,
        ];

        if ($caption) {
            $payload['caption'] = $caption;
            $payload['parse_mode'] = $this->parseMode;
        }

        if ($title) {
            $payload['title'] = $title;
        }

        if ($performer) {
            $payload['performer'] = $performer;
        }

        if ($this->replyMarkup) {
            $payload['reply_markup'] = json_encode($this->replyMarkup);
        }

        return $this->makeRequest('sendAudio', $payload);
    }

    /**
     * Send a video.
     */
    public function sendVideo(string $chatId, string $video, ?string $caption = null): Response
    {
        $this->validateConfig();

        $payload = [
            'chat_id' => $chatId,
            'video' => $video,
        ];

        if ($caption) {
            $payload['caption'] = $caption;
            $payload['parse_mode'] = $this->parseMode;
        }

        if ($this->replyMarkup) {
            $payload['reply_markup'] = json_encode($this->replyMarkup);
        }

        return $this->makeRequest('sendVideo', $payload);
    }

    /**
     * Send a voice message.
     */
    public function sendVoice(string $chatId, string $voice, ?string $caption = null): Response
    {
        $this->validateConfig();

        $payload = [
            'chat_id' => $chatId,
            'voice' => $voice,
        ];

        if ($caption) {
            $payload['caption'] = $caption;
            $payload['parse_mode'] = $this->parseMode;
        }

        return $this->makeRequest('sendVoice', $payload);
    }

    /**
     * Send a location.
     */
    public function sendLocation(string $chatId, float $latitude, float $longitude): Response
    {
        $this->validateConfig();

        $payload = [
            'chat_id' => $chatId,
            'latitude' => $latitude,
            'longitude' => $longitude,
        ];

        if ($this->replyMarkup) {
            $payload['reply_markup'] = json_encode($this->replyMarkup);
        }

        return $this->makeRequest('sendLocation', $payload);
    }

    /**
     * Send a contact.
     */
    public function sendContact(string $chatId, string $phoneNumber, string $firstName, ?string $lastName = null): Response
    {
        $this->validateConfig();

        $payload = [
            'chat_id' => $chatId,
            'phone_number' => $phoneNumber,
            'first_name' => $firstName,
        ];

        if ($lastName) {
            $payload['last_name'] = $lastName;
        }

        if ($this->replyMarkup) {
            $payload['reply_markup'] = json_encode($this->replyMarkup);
        }

        return $this->makeRequest('sendContact', $payload);
    }

    /**
     * Send a poll.
     */
    public function sendPoll(string $chatId, string $question, array $options, bool $isAnonymous = true, bool $allowsMultipleAnswers = false): Response
    {
        $this->validateConfig();

        $payload = [
            'chat_id' => $chatId,
            'question' => $question,
            'options' => json_encode($options),
            'is_anonymous' => $isAnonymous,
            'allows_multiple_answers' => $allowsMultipleAnswers,
        ];

        return $this->makeRequest('sendPoll', $payload);
    }

    /**
     * Edit a message.
     */
    public function editMessage(string $chatId, int $messageId, string $text): Response
    {
        $this->validateConfig();

        $payload = [
            'chat_id' => $chatId,
            'message_id' => $messageId,
            'text' => $text,
            'parse_mode' => $this->parseMode,
        ];

        if ($this->replyMarkup) {
            $payload['reply_markup'] = json_encode($this->replyMarkup);
        }

        return $this->makeRequest('editMessageText', $payload);
    }

    /**
     * Delete a message.
     */
    public function deleteMessage(string $chatId, int $messageId): Response
    {
        $this->validateConfig();

        return $this->makeRequest('deleteMessage', [
            'chat_id' => $chatId,
            'message_id' => $messageId,
        ]);
    }

    /**
     * Answer a callback query (for inline buttons).
     */
    public function answerCallbackQuery(string $callbackQueryId, ?string $text = null, bool $showAlert = false): Response
    {
        $this->validateConfig();

        $payload = [
            'callback_query_id' => $callbackQueryId,
            'show_alert' => $showAlert,
        ];

        if ($text) {
            $payload['text'] = $text;
        }

        return $this->makeRequest('answerCallbackQuery', $payload);
    }

    /**
     * Get bot info.
     */
    public function getMe(): Response
    {
        $this->validateConfig();
        return $this->makeRequest('getMe');
    }

    /**
     * Get chat info.
     */
    public function getChat(string $chatId): Response
    {
        $this->validateConfig();
        return $this->makeRequest('getChat', ['chat_id' => $chatId]);
    }

    /**
     * Make a request to the Telegram API.
     */
    protected function makeRequest(string $method, array $payload = []): Response
    {
        $response = $this->http->post($method, $payload);

        // Telegram API returns ok: true/false in the response body
        if ($response->success() && isset($response['ok']) && $response['ok'] === false) {
            return Response::failure(
                $response['description'] ?? 'Unknown Telegram error',
                $response->data(),
                $response['error_code'] ?? 400
            );
        }

        return $response;
    }
}
