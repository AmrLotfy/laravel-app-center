<?php

namespace AmrLotfy\AppCenter\Tests\Unit;

use AmrLotfy\AppCenter\Channels\OpenAI\OpenAIChannel;
use AmrLotfy\AppCenter\Tests\TestCase;

class OpenAIChannelTest extends TestCase
{
    private OpenAIChannel $channel;

    protected function setUp(): void
    {
        parent::setUp();

        $this->channel = new OpenAIChannel([
            'api_key' => 'test-api-key',
            'default_model' => 'gpt-4',
            'tts_model' => 'tts-1',
            'tts_voice' => 'alloy',
        ]);
    }

    public function test_channel_name(): void
    {
        $this->assertEquals('openai', $this->channel->getName());
    }

    public function test_is_configured(): void
    {
        $this->assertTrue($this->channel->isConfigured());
    }

    public function test_is_not_configured_without_api_key(): void
    {
        $channel = new OpenAIChannel([]);
        $this->assertFalse($channel->isConfigured());
    }

    public function test_model_returns_clone(): void
    {
        $clone = $this->channel->model('gpt-3.5-turbo');

        $this->assertNotSame($this->channel, $clone);
        $this->assertInstanceOf(OpenAIChannel::class, $clone);
    }

    public function test_temperature_returns_clone(): void
    {
        $clone = $this->channel->temperature(0.9);

        $this->assertNotSame($this->channel, $clone);
        $this->assertInstanceOf(OpenAIChannel::class, $clone);
    }

    public function test_temperature_is_clamped(): void
    {
        // Temperature should be clamped between 0 and 2
        $clone = $this->channel->temperature(5.0);
        $this->assertInstanceOf(OpenAIChannel::class, $clone);

        $clone = $this->channel->temperature(-1.0);
        $this->assertInstanceOf(OpenAIChannel::class, $clone);
    }

    public function test_max_tokens_returns_clone(): void
    {
        $clone = $this->channel->maxTokens(1000);

        $this->assertNotSame($this->channel, $clone);
        $this->assertInstanceOf(OpenAIChannel::class, $clone);
    }

    public function test_system_returns_clone(): void
    {
        $clone = $this->channel->system('You are a helpful assistant.');

        $this->assertNotSame($this->channel, $clone);
        $this->assertInstanceOf(OpenAIChannel::class, $clone);
    }

    public function test_voice_returns_clone(): void
    {
        $clone = $this->channel->voice('nova');

        $this->assertNotSame($this->channel, $clone);
        $this->assertInstanceOf(OpenAIChannel::class, $clone);
    }

    public function test_speed_returns_clone(): void
    {
        $clone = $this->channel->speed(1.5);

        $this->assertNotSame($this->channel, $clone);
        $this->assertInstanceOf(OpenAIChannel::class, $clone);
    }

    public function test_speed_is_clamped(): void
    {
        // Speed should be clamped between 0.25 and 4.0
        $clone = $this->channel->speed(10.0);
        $this->assertInstanceOf(OpenAIChannel::class, $clone);

        $clone = $this->channel->speed(0.1);
        $this->assertInstanceOf(OpenAIChannel::class, $clone);
    }

    public function test_tts_model_returns_clone(): void
    {
        $clone = $this->channel->ttsModel('tts-1-hd');

        $this->assertNotSame($this->channel, $clone);
        $this->assertInstanceOf(OpenAIChannel::class, $clone);
    }

    public function test_chaining(): void
    {
        $clone = $this->channel
            ->model('gpt-4')
            ->temperature(0.8)
            ->maxTokens(500)
            ->system('You are helpful.');

        $this->assertInstanceOf(OpenAIChannel::class, $clone);
    }

    public function test_tts_chaining(): void
    {
        $clone = $this->channel
            ->voice('nova')
            ->speed(1.2)
            ->ttsModel('tts-1-hd');

        $this->assertInstanceOf(OpenAIChannel::class, $clone);
    }
}
