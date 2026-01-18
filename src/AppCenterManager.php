<?php

namespace AmrLotfy\AppCenter;

use AmrLotfy\AppCenter\Channels\ElevenLabs\ElevenLabsChannel;
use AmrLotfy\AppCenter\Channels\OpenAI\OpenAIChannel;
use AmrLotfy\AppCenter\Channels\Slack\SlackChannel;
use AmrLotfy\AppCenter\Channels\Telegram\TelegramChannel;
use AmrLotfy\AppCenter\Channels\WhatsApp\WhatsAppChannel;
use AmrLotfy\AppCenter\Contracts\ChannelInterface;
use AmrLotfy\AppCenter\Exceptions\ChannelNotFoundException;
use Illuminate\Support\Manager;

class AppCenterManager extends Manager
{
    /**
     * The array of resolved channel instances.
     */
    protected array $channels = [];

    /**
     * Get the default driver name.
     */
    public function getDefaultDriver(): string
    {
        return $this->config->get('app-center.default', 'slack');
    }

    /**
     * Get a channel instance by name.
     */
    public function channel(?string $name = null): ChannelInterface
    {
        $name = $name ?? $this->getDefaultDriver();

        if (!isset($this->channels[$name])) {
            $this->channels[$name] = $this->resolve($name);
        }

        return $this->channels[$name];
    }

    /**
     * Resolve a channel instance.
     */
    protected function resolve(string $name): ChannelInterface
    {
        $config = $this->getChannelConfig($name);

        if (empty($config)) {
            throw new ChannelNotFoundException($name);
        }

        $method = 'create' . ucfirst($name) . 'Driver';

        if (method_exists($this, $method)) {
            return $this->{$method}($config);
        }

        throw new ChannelNotFoundException($name);
    }

    /**
     * Get the channel configuration.
     */
    protected function getChannelConfig(string $name): array
    {
        return $this->config->get("app-center.channels.{$name}", []);
    }

    /**
     * Create the Slack driver.
     */
    protected function createSlackDriver(array $config): SlackChannel
    {
        return new SlackChannel($config);
    }

    /**
     * Create the WhatsApp driver.
     */
    protected function createWhatsappDriver(array $config): WhatsAppChannel
    {
        return new WhatsAppChannel($config);
    }

    /**
     * Create the Telegram driver.
     */
    protected function createTelegramDriver(array $config): TelegramChannel
    {
        return new TelegramChannel($config);
    }

    /**
     * Create the ElevenLabs driver.
     */
    protected function createElevenlabsDriver(array $config): ElevenLabsChannel
    {
        return new ElevenLabsChannel($config);
    }

    /**
     * Create the OpenAI driver.
     */
    protected function createOpenaiDriver(array $config): OpenAIChannel
    {
        return new OpenAIChannel($config);
    }

    /**
     * Get the Slack channel.
     */
    public function slack(): SlackChannel
    {
        return $this->channel('slack');
    }

    /**
     * Get the WhatsApp channel.
     */
    public function whatsapp(): WhatsAppChannel
    {
        return $this->channel('whatsapp');
    }

    /**
     * Get the Telegram channel.
     */
    public function telegram(): TelegramChannel
    {
        return $this->channel('telegram');
    }

    /**
     * Get the ElevenLabs channel.
     */
    public function elevenlabs(): ElevenLabsChannel
    {
        return $this->channel('elevenlabs');
    }

    /**
     * Get the OpenAI channel.
     */
    public function openai(): OpenAIChannel
    {
        return $this->channel('openai');
    }
}
