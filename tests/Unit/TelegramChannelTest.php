<?php

namespace AmrLotfy\AppCenter\Tests\Unit;

use AmrLotfy\AppCenter\Channels\Telegram\TelegramChannel;
use AmrLotfy\AppCenter\Tests\TestCase;

class TelegramChannelTest extends TestCase
{
    private TelegramChannel $channel;

    protected function setUp(): void
    {
        parent::setUp();

        $this->channel = new TelegramChannel([
            'bot_token' => 'test-bot-token',
            'parse_mode' => 'HTML',
        ]);
    }

    public function test_channel_name(): void
    {
        $this->assertEquals('telegram', $this->channel->getName());
    }

    public function test_is_configured(): void
    {
        $this->assertTrue($this->channel->isConfigured());
    }

    public function test_is_not_configured_without_token(): void
    {
        $channel = new TelegramChannel([]);
        $this->assertFalse($channel->isConfigured());
    }

    public function test_parse_mode_returns_clone(): void
    {
        $clone = $this->channel->parseMode('Markdown');

        $this->assertNotSame($this->channel, $clone);
        $this->assertInstanceOf(TelegramChannel::class, $clone);
    }

    public function test_silent_returns_clone(): void
    {
        $clone = $this->channel->silent();

        $this->assertNotSame($this->channel, $clone);
        $this->assertInstanceOf(TelegramChannel::class, $clone);
    }

    public function test_reply_to_returns_clone(): void
    {
        $clone = $this->channel->replyTo(123);

        $this->assertNotSame($this->channel, $clone);
        $this->assertInstanceOf(TelegramChannel::class, $clone);
    }

    public function test_with_inline_keyboard_returns_clone(): void
    {
        $clone = $this->channel->withInlineKeyboard([
            [['text' => 'Button', 'callback_data' => 'data']]
        ]);

        $this->assertNotSame($this->channel, $clone);
        $this->assertInstanceOf(TelegramChannel::class, $clone);
    }

    public function test_with_keyboard_returns_clone(): void
    {
        $clone = $this->channel->withKeyboard([
            [['text' => 'Button']]
        ]);

        $this->assertNotSame($this->channel, $clone);
        $this->assertInstanceOf(TelegramChannel::class, $clone);
    }

    public function test_remove_keyboard_returns_clone(): void
    {
        $clone = $this->channel->removeKeyboard();

        $this->assertNotSame($this->channel, $clone);
        $this->assertInstanceOf(TelegramChannel::class, $clone);
    }

    public function test_chaining(): void
    {
        $clone = $this->channel
            ->parseMode('HTML')
            ->silent()
            ->withInlineKeyboard([
                [['text' => 'Button', 'callback_data' => 'data']]
            ]);

        $this->assertInstanceOf(TelegramChannel::class, $clone);
    }
}
