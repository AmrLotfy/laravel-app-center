<?php

namespace AmrLotfy\AppCenter\Tests\Unit;

use AmrLotfy\AppCenter\Channels\Slack\SlackChannel;
use AmrLotfy\AppCenter\Tests\TestCase;

class SlackChannelTest extends TestCase
{
    private SlackChannel $channel;

    protected function setUp(): void
    {
        parent::setUp();

        $this->channel = new SlackChannel([
            'webhook_url' => 'https://hooks.slack.com/test',
            'bot_token' => 'xoxb-test-token',
        ]);
    }

    public function test_channel_name(): void
    {
        $this->assertEquals('slack', $this->channel->getName());
    }

    public function test_is_configured(): void
    {
        $this->assertTrue($this->channel->isConfigured());
    }

    public function test_is_not_configured_without_credentials(): void
    {
        $channel = new SlackChannel([]);
        $this->assertFalse($channel->isConfigured());
    }

    public function test_webhook_method_returns_clone(): void
    {
        $clone = $this->channel->webhook('https://new-webhook.com');

        $this->assertNotSame($this->channel, $clone);
        $this->assertInstanceOf(SlackChannel::class, $clone);
    }

    public function test_to_method_returns_clone(): void
    {
        $clone = $this->channel->to('#random');

        $this->assertNotSame($this->channel, $clone);
        $this->assertInstanceOf(SlackChannel::class, $clone);
    }

    public function test_with_attachments_returns_clone(): void
    {
        $clone = $this->channel->withAttachments([
            ['text' => 'Attachment']
        ]);

        $this->assertNotSame($this->channel, $clone);
        $this->assertInstanceOf(SlackChannel::class, $clone);
    }

    public function test_with_blocks_returns_clone(): void
    {
        $clone = $this->channel->withBlocks([
            ['type' => 'section', 'text' => ['type' => 'mrkdwn', 'text' => 'Hello']]
        ]);

        $this->assertNotSame($this->channel, $clone);
        $this->assertInstanceOf(SlackChannel::class, $clone);
    }

    public function test_chaining(): void
    {
        $clone = $this->channel
            ->to('#random')
            ->withAttachments([['text' => 'Test']])
            ->withBlocks([['type' => 'section']]);

        $this->assertInstanceOf(SlackChannel::class, $clone);
    }
}
