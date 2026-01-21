<?php

namespace AmrLotfy\AppCenter\Support;

use ArrayAccess;
use JsonSerializable;

class Response implements ArrayAccess, JsonSerializable
{
    protected bool $successful;
    protected array $data;
    protected ?string $error;
    protected int $statusCode;
    protected array $headers;

    public function __construct(
        bool $successful = true,
        array $data = [],
        ?string $error = null,
        int $statusCode = 200,
        array $headers = []
    ) {
        $this->successful = $successful;
        $this->data = $data;
        $this->error = $error;
        $this->statusCode = $statusCode;
        $this->headers = $headers;
    }

    /**
     * Create a successful response.
     */
    public static function success(array $data = [], int $statusCode = 200, array $headers = []): self
    {
        return new self(true, $data, null, $statusCode, $headers);
    }

    /**
     * Create a failed response.
     */
    public static function failure(string $error, array $data = [], int $statusCode = 400, array $headers = []): self
    {
        return new self(false, $data, $error, $statusCode, $headers);
    }

    /**
     * Check if the response was successful.
     */
    public function successful(): bool
    {
        return $this->successful;
    }

    /**
     * Alias for successful().
     */
    public function ok(): bool
    {
        return $this->successful();
    }

    /**
     * Alias for successful().
     */
    public function isSuccess(): bool
    {
        return $this->successful();
    }

    /**
     * Check if the response failed.
     */
    public function failed(): bool
    {
        return !$this->successful;
    }

    /**
     * Get the response data.
     */
    public function data(?string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return $this->data;
        }

        return $this->data[$key] ?? $default;
    }

    /**
     * Get the error message.
     */
    public function error(): ?string
    {
        return $this->error;
    }

    /**
     * Get the HTTP status code.
     */
    public function statusCode(): int
    {
        return $this->statusCode;
    }

    /**
     * Get the response headers.
     */
    public function headers(): array
    {
        return $this->headers;
    }

    /**
     * Get a specific header.
     */
    public function header(string $key): ?string
    {
        return $this->headers[$key] ?? null;
    }

    /**
     * Get the response as JSON string.
     */
    public function toJson(): string
    {
        return json_encode($this->toArray());
    }

    /**
     * Get the response as array.
     */
    public function toArray(): array
    {
        return [
            'success' => $this->successful,
            'data' => $this->data,
            'error' => $this->error,
            'status_code' => $this->statusCode,
        ];
    }

    /**
     * Throw an exception if the response failed.
     */
    public function throw(): self
    {
        if ($this->failed()) {
            throw new \AmrLotfy\AppCenter\Exceptions\ApiException(
                $this->error ?? 'Request failed',
                $this->statusCode
            );
        }

        return $this;
    }

    // ArrayAccess implementation
    public function offsetExists(mixed $offset): bool
    {
        return isset($this->data[$offset]);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->data[$offset] ?? null;
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        $this->data[$offset] = $value;
    }

    public function offsetUnset(mixed $offset): void
    {
        unset($this->data[$offset]);
    }

    // JsonSerializable implementation
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
