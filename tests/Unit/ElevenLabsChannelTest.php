<?php

namespace AmrLotfy\AppCenter\Tests\Unit;

use AmrLotfy\AppCenter\Channels\ElevenLabs\ElevenLabsChannel;
use AmrLotfy\AppCenter\Tests\TestCase;

class ElevenLabsChannelTest extends TestCase
{
    private ElevenLabsChannel $channel;

    protected function setUp(): void
    {
        parent::setUp();

        $this->channel = new ElevenLabsChannel([
            'api_key' => 'test-api-key',
            'default_voice' => 'rachel',
            'default_model' => 'eleven_monolingual_v1',
            'output_format' => 'mp3_44100_128',
        ]);
    }

    public function test_channel_name(): void
    {
        $this->assertEquals('elevenlabs', $this->channel->getName());
    }

    public function test_is_configured(): void
    {
        $this->assertTrue($this->channel->isConfigured());
    }

    public function test_is_not_configured_without_api_key(): void
    {
        $channel = new ElevenLabsChannel([]);
        $this->assertFalse($channel->isConfigured());
    }

    public function test_voice_returns_clone(): void
    {
        $clone = $this->channel->voice('adam');

        $this->assertNotSame($this->channel, $clone);
        $this->assertInstanceOf(ElevenLabsChannel::class, $clone);
    }

    public function test_model_returns_clone(): void
    {
        $clone = $this->channel->model('eleven_multilingual_v2');

        $this->assertNotSame($this->channel, $clone);
        $this->assertInstanceOf(ElevenLabsChannel::class, $clone);
    }

    public function test_format_returns_clone(): void
    {
        $clone = $this->channel->format('mp3_44100_192');

        $this->assertNotSame($this->channel, $clone);
        $this->assertInstanceOf(ElevenLabsChannel::class, $clone);
    }

    public function test_settings_returns_clone(): void
    {
        $clone = $this->channel->settings(0.7, 0.8, 0.5, true);

        $this->assertNotSame($this->channel, $clone);
        $this->assertInstanceOf(ElevenLabsChannel::class, $clone);
    }

    public function test_chaining(): void
    {
        $clone = $this->channel
            ->voice('adam')
            ->model('eleven_multilingual_v2')
            ->format('mp3_44100_192')
            ->settings(0.7, 0.8, 0.5, true);

        $this->assertInstanceOf(ElevenLabsChannel::class, $clone);
    }
}
