<?php

namespace AmrLotfy\AppCenter\Facades;

use AmrLotfy\AppCenter\AppCenterManager;
use AmrLotfy\AppCenter\Channels\ElevenLabs\ElevenLabsChannel;
use AmrLotfy\AppCenter\Channels\OpenAI\OpenAIChannel;
use AmrLotfy\AppCenter\Channels\Slack\SlackChannel;
use AmrLotfy\AppCenter\Channels\Telegram\TelegramChannel;
use AmrLotfy\AppCenter\Channels\WhatsApp\WhatsAppChannel;
use Illuminate\Support\Facades\Facade;

/**
 * @method static SlackChannel slack()
 * @method static WhatsAppChannel whatsapp()
 * @method static TelegramChannel telegram()
 * @method static ElevenLabsChannel elevenlabs()
 * @method static OpenAIChannel openai()
 * @method static \AmrLotfy\AppCenter\Contracts\ChannelInterface channel(?string $name = null)
 *
 * @see \AmrLotfy\AppCenter\AppCenterManager
 */
class AppCenter extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'app-center';
    }
}
