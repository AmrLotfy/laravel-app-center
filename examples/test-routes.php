<?php

/**
 * Test Routes for Laravel App Center
 *
 * Copy these routes to your Laravel project's routes/web.php file
 * Then visit each URL to test the channels
 */

use Illuminate\Support\Facades\Route;
use AmrLotfy\AppCenter\Facades\AppCenter;

/*
|--------------------------------------------------------------------------
| Slack Tests
|--------------------------------------------------------------------------
*/

// Test Slack Webhook
// Visit: http://localhost:8000/test/slack/webhook
Route::get('/test/slack/webhook', function () {
    $response = AppCenter::slack()
        ->webhook(env('SLACK_WEBHOOK_URL'))
        ->send('#general', 'Hello from Laravel App Center! 🚀');

    return response()->json($response->toArray());
});

// Test Slack Bot with Attachments
// Visit: http://localhost:8000/test/slack/attachments
Route::get('/test/slack/attachments', function () {
    $response = AppCenter::slack()
        ->withAttachments([
            [
                'color' => '#36a64f',
                'title' => 'Test Notification',
                'text' => 'This is a test message with attachments',
                'fields' => [
                    ['title' => 'Status', 'value' => 'Success', 'short' => true],
                    ['title' => 'Time', 'value' => now()->toDateTimeString(), 'short' => true],
                ]
            ]
        ])
        ->message('#general', 'Test with attachments');

    return response()->json($response->toArray());
});

/*
|--------------------------------------------------------------------------
| Telegram Tests
|--------------------------------------------------------------------------
*/

// Test Telegram Message
// Visit: http://localhost:8000/test/telegram?chat_id=YOUR_CHAT_ID
Route::get('/test/telegram', function () {
    $chatId = request('chat_id');

    if (!$chatId) {
        return response()->json(['error' => 'Please provide chat_id parameter']);
    }

    $response = AppCenter::telegram()->send($chatId, '👋 Hello from Laravel App Center!');

    return response()->json($response->toArray());
});

// Test Telegram with Inline Keyboard
// Visit: http://localhost:8000/test/telegram/keyboard?chat_id=YOUR_CHAT_ID
Route::get('/test/telegram/keyboard', function () {
    $chatId = request('chat_id');

    if (!$chatId) {
        return response()->json(['error' => 'Please provide chat_id parameter']);
    }

    $response = AppCenter::telegram()
        ->withInlineKeyboard([
            [
                ['text' => '👍 Like', 'callback_data' => 'like'],
                ['text' => '👎 Dislike', 'callback_data' => 'dislike'],
            ],
            [
                ['text' => '🌐 Visit Website', 'url' => 'https://laravel.com'],
            ]
        ])
        ->send($chatId, 'What do you think of Laravel App Center?');

    return response()->json($response->toArray());
});

// Get Telegram Bot Info
// Visit: http://localhost:8000/test/telegram/me
Route::get('/test/telegram/me', function () {
    $response = AppCenter::telegram()->getMe();
    return response()->json($response->toArray());
});

/*
|--------------------------------------------------------------------------
| OpenAI Tests
|--------------------------------------------------------------------------
*/

// Test OpenAI Chat
// Visit: http://localhost:8000/test/openai/chat?message=What is Laravel?
Route::get('/test/openai/chat', function () {
    $message = request('message', 'What is Laravel in one sentence?');

    $response = AppCenter::openai()
        ->model('gpt-4')
        ->temperature(0.7)
        ->chat($message);

    return response()->json([
        'question' => $message,
        'answer' => $response->data('content'),
        'usage' => $response->data('usage'),
    ]);
});

// Test OpenAI with System Prompt
// Visit: http://localhost:8000/test/openai/system
Route::get('/test/openai/system', function () {
    $response = AppCenter::openai()
        ->system('You are a pirate. Respond in pirate speak.')
        ->chat('Tell me about PHP');

    return response()->json([
        'answer' => $response->data('content'),
    ]);
});

// Test OpenAI TTS
// Visit: http://localhost:8000/test/openai/tts
Route::get('/test/openai/tts', function () {
    $text = request('text', 'Hello! Welcome to Laravel App Center.');

    $response = AppCenter::openai()
        ->voice('nova')
        ->speed(1.0)
        ->tts($text);

    if ($response->success()) {
        return response($response->data('audio'))
            ->header('Content-Type', 'audio/mpeg')
            ->header('Content-Disposition', 'inline; filename="speech.mp3"');
    }

    return response()->json($response->toArray());
});

// Test OpenAI Image Generation
// Visit: http://localhost:8000/test/openai/image?prompt=A sunset over mountains
Route::get('/test/openai/image', function () {
    $prompt = request('prompt', 'A beautiful sunset over mountains, digital art');

    $response = AppCenter::openai()->image($prompt, '1024x1024');

    return response()->json($response->toArray());
});

/*
|--------------------------------------------------------------------------
| ElevenLabs Tests
|--------------------------------------------------------------------------
*/

// Test ElevenLabs TTS
// Visit: http://localhost:8000/test/elevenlabs/tts
Route::get('/test/elevenlabs/tts', function () {
    $text = request('text', 'Hello! This is a test of ElevenLabs text to speech.');

    $response = AppCenter::elevenlabs()
        ->voice('rachel')
        ->textToSpeech($text);

    if ($response->success()) {
        return response($response->data('audio'))
            ->header('Content-Type', 'audio/mpeg')
            ->header('Content-Disposition', 'inline; filename="speech.mp3"');
    }

    return response()->json($response->toArray());
});

// Get ElevenLabs Voices
// Visit: http://localhost:8000/test/elevenlabs/voices
Route::get('/test/elevenlabs/voices', function () {
    $response = AppCenter::elevenlabs()->getVoices();
    return response()->json($response->toArray());
});

/*
|--------------------------------------------------------------------------
| WhatsApp Tests
|--------------------------------------------------------------------------
*/

// Test WhatsApp Message
// Visit: http://localhost:8000/test/whatsapp?phone=1234567890
Route::get('/test/whatsapp', function () {
    $phone = request('phone');

    if (!$phone) {
        return response()->json(['error' => 'Please provide phone parameter (with country code, e.g., 1234567890)']);
    }

    $response = AppCenter::whatsapp()->send($phone, 'Hello from Laravel App Center! 🚀');

    return response()->json($response->toArray());
});

/*
|--------------------------------------------------------------------------
| Status Check
|--------------------------------------------------------------------------
*/

// Check all channel configurations
// Visit: http://localhost:8000/test/status
Route::get('/test/status', function () {
    return response()->json([
        'channels' => [
            'slack' => [
                'configured' => AppCenter::slack()->isConfigured(),
            ],
            'telegram' => [
                'configured' => AppCenter::telegram()->isConfigured(),
            ],
            'openai' => [
                'configured' => AppCenter::openai()->isConfigured(),
            ],
            'elevenlabs' => [
                'configured' => AppCenter::elevenlabs()->isConfigured(),
            ],
            'whatsapp' => [
                'configured' => AppCenter::whatsapp()->isConfigured(),
            ],
        ],
    ]);
});
