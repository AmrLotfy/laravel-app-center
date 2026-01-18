<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Channel
    |--------------------------------------------------------------------------
    |
    | This option defines the default channel that will be used when you
    | call AppCenter methods without specifying a channel.
    |
    */
    'default' => env('APP_CENTER_DEFAULT_CHANNEL', 'slack'),

    /*
    |--------------------------------------------------------------------------
    | Channel Configurations
    |--------------------------------------------------------------------------
    |
    | Here you may configure the channels used by your application. Each
    | channel has its own configuration options based on the service it
    | connects to.
    |
    */
    'channels' => [
        'slack' => [
            'webhook_url' => env('SLACK_WEBHOOK_URL'),
            'bot_token' => env('SLACK_BOT_TOKEN'),
            'default_channel' => env('SLACK_DEFAULT_CHANNEL', '#general'),
        ],

        'whatsapp' => [
            'access_token' => env('WHATSAPP_ACCESS_TOKEN'),
            'phone_number_id' => env('WHATSAPP_PHONE_NUMBER_ID'),
            'api_version' => env('WHATSAPP_API_VERSION', 'v18.0'),
        ],

        'telegram' => [
            'bot_token' => env('TELEGRAM_BOT_TOKEN'),
            'parse_mode' => env('TELEGRAM_PARSE_MODE', 'HTML'),
        ],

        'elevenlabs' => [
            'api_key' => env('ELEVENLABS_API_KEY'),
            'default_voice' => env('ELEVENLABS_DEFAULT_VOICE', 'rachel'),
            'default_model' => env('ELEVENLABS_MODEL', 'eleven_monolingual_v1'),
            'output_format' => env('ELEVENLABS_OUTPUT_FORMAT', 'mp3_44100_128'),
        ],

        'openai' => [
            'api_key' => env('OPENAI_API_KEY'),
            'organization' => env('OPENAI_ORGANIZATION'),
            'default_model' => env('OPENAI_MODEL', 'gpt-4'),
            'tts_model' => env('OPENAI_TTS_MODEL', 'tts-1'),
            'tts_voice' => env('OPENAI_TTS_VOICE', 'alloy'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | HTTP Client Options
    |--------------------------------------------------------------------------
    |
    | Configure the default HTTP client options for all API requests.
    |
    */
    'http' => [
        'timeout' => env('APP_CENTER_HTTP_TIMEOUT', 30),
        'connect_timeout' => env('APP_CENTER_CONNECT_TIMEOUT', 10),
        'retry' => [
            'times' => env('APP_CENTER_RETRY_TIMES', 3),
            'sleep' => env('APP_CENTER_RETRY_SLEEP', 100),
        ],
    ],
];
