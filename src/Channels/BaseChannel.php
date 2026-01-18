<?php

namespace AmrLotfy\AppCenter\Channels;

use AmrLotfy\AppCenter\Contracts\ChannelInterface;
use AmrLotfy\AppCenter\Exceptions\ConfigurationException;
use AmrLotfy\AppCenter\Support\HttpClient;

abstract class BaseChannel implements ChannelInterface
{
    protected array $config;
    protected HttpClient $http;
    protected array $requiredConfig = [];

    public function __construct(array $config)
    {
        $this->config = $config;
        $this->http = new HttpClient();
        $this->boot();
    }

    /**
     * Boot the channel (called after construction).
     */
    protected function boot(): void
    {
        // Override in child classes if needed
    }

    /**
     * Get the channel configuration.
     */
    public function getConfig(): array
    {
        return $this->config;
    }

    /**
     * Check if the channel is properly configured.
     */
    public function isConfigured(): bool
    {
        foreach ($this->requiredConfig as $key) {
            if (empty($this->config[$key])) {
                return false;
            }
        }
        return true;
    }

    /**
     * Validate that all required configuration is present.
     */
    protected function validateConfig(): void
    {
        foreach ($this->requiredConfig as $key) {
            if (empty($this->config[$key])) {
                throw new ConfigurationException($this->getName(), $key);
            }
        }
    }

    /**
     * Get a configuration value.
     */
    protected function getConfigValue(string $key, mixed $default = null): mixed
    {
        return $this->config[$key] ?? $default;
    }
}
