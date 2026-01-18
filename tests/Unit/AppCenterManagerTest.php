<?php

namespace AmrLotfy\AppCenter\Tests\Unit;

use AmrLotfy\AppCenter\Channels\ElevenLabs\ElevenLabsChannel;
use AmrLotfy\AppCenter\Channels\OpenAI\OpenAIChannel;
use AmrLotfy\AppCenter\Channels\Slack\SlackChannel;
use AmrLotfy\AppCenter\Channels\Telegram\TelegramChannel;
use AmrLotfy\AppCenter\Channels\WhatsApp\WhatsAppChannel;
use AmrLotfy\AppCenter\Exceptions\ChannelNotFoundException;
use AmrLotfy\AppCenter\Facades\AppCenter;
use AmrLotfy\AppCenter\Tests\TestCase;

class AppCenterManagerTest extends TestCase
{
    public function test_can_get_slack_channel(): void
    {
        $channel = AppCenter::slack();

        $this->assertInstanceOf(SlackChannel::class, $channel);
        $this->assertEquals('slack', $channel->getName());
    }

    public function test_can_get_whatsapp_channel(): void
    {
        $channel = AppCenter::whatsapp();

        $this->assertInstanceOf(WhatsAppChannel::class, $channel);
        $this->assertEquals('whatsapp', $channel->getName());
    }

    public function test_can_get_telegram_channel(): void
    {
        $channel = AppCenter::telegram();

        $this->assertInstanceOf(TelegramChannel::class, $channel);
        $this->assertEquals('telegram', $channel->getName());
    }

    public function test_can_get_elevenlabs_channel(): void
    {
        $channel = AppCenter::elevenlabs();

        $this->assertInstanceOf(ElevenLabsChannel::class, $channel);
        $this->assertEquals('elevenlabs', $channel->getName());
    }

    public function test_can_get_openai_channel(): void
    {
        $channel = AppCenter::openai();

        $this->assertInstanceOf(OpenAIChannel::class, $channel);
        $this->assertEquals('openai', $channel->getName());
    }

    public function test_channel_by_name(): void
    {
        $slack = AppCenter::channel('slack');
        $whatsapp = AppCenter::channel('whatsapp');

        $this->assertInstanceOf(SlackChannel::class, $slack);
        $this->assertInstanceOf(WhatsAppChannel::class, $whatsapp);
    }

    public function test_throws_exception_for_unknown_channel(): void
    {
        $this->expectException(ChannelNotFoundException::class);
        $this->expectExceptionMessage('Channel [unknown] is not configured');

        AppCenter::channel('unknown');
    }

    public function test_channels_are_cached(): void
    {
        $first = AppCenter::slack();
        $second = AppCenter::slack();

        $this->assertSame($first, $second);
    }

    public function test_channel_configuration(): void
    {
        $slack = AppCenter::slack();
        $config = $slack->getConfig();

        $this->assertArrayHasKey('webhook_url', $config);
        $this->assertArrayHasKey('bot_token', $config);
    }

    public function test_channel_is_configured(): void
    {
        $slack = AppCenter::slack();
        $this->assertTrue($slack->isConfigured());

        $whatsapp = AppCenter::whatsapp();
        $this->assertTrue($whatsapp->isConfigured());

        $telegram = AppCenter::telegram();
        $this->assertTrue($telegram->isConfigured());

        $elevenlabs = AppCenter::elevenlabs();
        $this->assertTrue($elevenlabs->isConfigured());

        $openai = AppCenter::openai();
        $this->assertTrue($openai->isConfigured());
    }
}
