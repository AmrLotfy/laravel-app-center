<?php

namespace AmrLotfy\AppCenter\Tests\Unit;

use AmrLotfy\AppCenter\Channels\WhatsApp\WhatsAppChannel;
use AmrLotfy\AppCenter\Tests\TestCase;

class WhatsAppChannelTest extends TestCase
{
    private WhatsAppChannel $channel;

    protected function setUp(): void
    {
        parent::setUp();

        $this->channel = new WhatsAppChannel([
            'access_token' => 'test-access-token',
            'phone_number_id' => 'test-phone-number-id',
            'api_version' => 'v18.0',
        ]);
    }

    public function test_channel_name(): void
    {
        $this->assertEquals('whatsapp', $this->channel->getName());
    }

    public function test_is_configured(): void
    {
        $this->assertTrue($this->channel->isConfigured());
    }

    public function test_is_not_configured_without_access_token(): void
    {
        $channel = new WhatsAppChannel([
            'phone_number_id' => 'test',
        ]);
        $this->assertFalse($channel->isConfigured());
    }

    public function test_is_not_configured_without_phone_number_id(): void
    {
        $channel = new WhatsAppChannel([
            'access_token' => 'test',
        ]);
        $this->assertFalse($channel->isConfigured());
    }

    public function test_get_config(): void
    {
        $config = $this->channel->getConfig();

        $this->assertArrayHasKey('access_token', $config);
        $this->assertArrayHasKey('phone_number_id', $config);
        $this->assertEquals('test-access-token', $config['access_token']);
        $this->assertEquals('test-phone-number-id', $config['phone_number_id']);
    }
}
