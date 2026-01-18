<?php

namespace AmrLotfy\AppCenter\Tests;

use AmrLotfy\AppCenter\AppCenterServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    protected function getPackageProviders($app): array
    {
        return [
            AppCenterServiceProvider::class,
        ];
    }

    protected function getPackageAliases($app): array
    {
        return [
            'AppCenter' => \AmrLotfy\AppCenter\Facades\AppCenter::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app-center.channels.slack', [
            'webhook_url' => 'https://hooks.slack.com/test',
            'bot_token' => 'xoxb-test-token',
        ]);

        $app['config']->set('app-center.channels.whatsapp', [
            'access_token' => 'test-access-token',
            'phone_number_id' => 'test-phone-number-id',
            'api_version' => 'v18.0',
        ]);

        $app['config']->set('app-center.channels.telegram', [
            'bot_token' => 'test-bot-token',
        ]);

        $app['config']->set('app-center.channels.elevenlabs', [
            'api_key' => 'test-api-key',
            'default_voice' => 'rachel',
        ]);

        $app['config']->set('app-center.channels.openai', [
            'api_key' => 'test-api-key',
            'default_model' => 'gpt-4',
        ]);
    }
}
