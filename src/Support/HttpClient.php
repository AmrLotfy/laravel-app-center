<?php

namespace AmrLotfy\AppCenter\Support;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\RequestException;
use Psr\Http\Message\ResponseInterface;

class HttpClient
{
    protected Client $client;
    protected array $defaultHeaders = [];
    protected string $baseUrl = '';

    public function __construct(array $config = [])
    {
        $httpConfig = config('app-center.http', []);

        $this->client = new Client([
            'timeout' => $config['timeout'] ?? $httpConfig['timeout'] ?? 30,
            'connect_timeout' => $config['connect_timeout'] ?? $httpConfig['connect_timeout'] ?? 10,
            'http_errors' => false,
        ]);
    }

    /**
     * Set the base URL for requests.
     */
    public function setBaseUrl(string $url): self
    {
        $this->baseUrl = rtrim($url, '/');
        return $this;
    }

    /**
     * Set default headers for all requests.
     */
    public function setHeaders(array $headers): self
    {
        $this->defaultHeaders = array_merge($this->defaultHeaders, $headers);
        return $this;
    }

    /**
     * Set the authorization header with a bearer token.
     */
    public function setBearerToken(string $token): self
    {
        $this->defaultHeaders['Authorization'] = 'Bearer ' . $token;
        return $this;
    }

    /**
     * Make a GET request.
     */
    public function get(string $endpoint, array $query = [], array $headers = []): Response
    {
        return $this->request('GET', $endpoint, [
            'query' => $query,
            'headers' => $headers,
        ]);
    }

    /**
     * Make a POST request with JSON body.
     */
    public function post(string $endpoint, array $data = [], array $headers = []): Response
    {
        return $this->request('POST', $endpoint, [
            'json' => $data,
            'headers' => $headers,
        ]);
    }

    /**
     * Make a POST request with form data.
     */
    public function postForm(string $endpoint, array $data = [], array $headers = []): Response
    {
        return $this->request('POST', $endpoint, [
            'form_params' => $data,
            'headers' => $headers,
        ]);
    }

    /**
     * Make a POST request with multipart form data.
     */
    public function postMultipart(string $endpoint, array $multipart = [], array $headers = []): Response
    {
        return $this->request('POST', $endpoint, [
            'multipart' => $multipart,
            'headers' => $headers,
        ]);
    }

    /**
     * Make a PUT request.
     */
    public function put(string $endpoint, array $data = [], array $headers = []): Response
    {
        return $this->request('PUT', $endpoint, [
            'json' => $data,
            'headers' => $headers,
        ]);
    }

    /**
     * Make a DELETE request.
     */
    public function delete(string $endpoint, array $data = [], array $headers = []): Response
    {
        return $this->request('DELETE', $endpoint, [
            'json' => $data,
            'headers' => $headers,
        ]);
    }

    /**
     * Make a request and return raw response (for binary data like audio).
     */
    public function getRaw(string $endpoint, array $options = []): Response
    {
        $url = $this->buildUrl($endpoint);
        $options['headers'] = array_merge($this->defaultHeaders, $options['headers'] ?? []);

        try {
            $response = $this->client->request('GET', $url, $options);
            return $this->handleRawResponse($response);
        } catch (GuzzleException $e) {
            return $this->handleException($e);
        }
    }

    /**
     * Make a POST request and return raw response (for binary data like audio).
     */
    public function postRaw(string $endpoint, array $data = [], array $headers = []): Response
    {
        $url = $this->buildUrl($endpoint);
        $headers = array_merge($this->defaultHeaders, $headers);

        try {
            $response = $this->client->request('POST', $url, [
                'json' => $data,
                'headers' => $headers,
            ]);
            return $this->handleRawResponse($response);
        } catch (GuzzleException $e) {
            return $this->handleException($e);
        }
    }

    /**
     * Make a request.
     */
    protected function request(string $method, string $endpoint, array $options = []): Response
    {
        $url = $this->buildUrl($endpoint);
        $options['headers'] = array_merge($this->defaultHeaders, $options['headers'] ?? []);

        try {
            $response = $this->client->request($method, $url, $options);
            return $this->handleResponse($response);
        } catch (GuzzleException $e) {
            return $this->handleException($e);
        }
    }

    /**
     * Build the full URL.
     */
    protected function buildUrl(string $endpoint): string
    {
        if (str_starts_with($endpoint, 'http://') || str_starts_with($endpoint, 'https://')) {
            return $endpoint;
        }

        return $this->baseUrl . '/' . ltrim($endpoint, '/');
    }

    /**
     * Handle the response.
     */
    protected function handleResponse(ResponseInterface $response): Response
    {
        $statusCode = $response->getStatusCode();
        $body = $response->getBody()->getContents();
        $headers = $response->getHeaders();

        // Try to decode JSON response
        $data = json_decode($body, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            $data = ['raw' => $body];
        }

        $successful = $statusCode >= 200 && $statusCode < 300;
        $error = $successful ? null : ($data['error']['message'] ?? $data['message'] ?? $data['error'] ?? 'Request failed');

        if (is_array($error)) {
            $error = json_encode($error);
        }

        return new Response($successful, $data, $error, $statusCode, $headers);
    }

    /**
     * Handle raw response (for binary data).
     */
    protected function handleRawResponse(ResponseInterface $response): Response
    {
        $statusCode = $response->getStatusCode();
        $body = $response->getBody()->getContents();
        $headers = $response->getHeaders();

        $successful = $statusCode >= 200 && $statusCode < 300;

        // Check if it's an error response (JSON)
        $contentType = $response->getHeaderLine('Content-Type');
        if (str_contains($contentType, 'application/json')) {
            $data = json_decode($body, true) ?? [];
            $error = $data['error']['message'] ?? $data['message'] ?? 'Request failed';
            return new Response(false, $data, $error, $statusCode, $headers);
        }

        return new Response($successful, ['content' => $body], null, $statusCode, $headers);
    }

    /**
     * Handle exceptions.
     */
    protected function handleException(GuzzleException $e): Response
    {
        $statusCode = 500;
        $error = $e->getMessage();
        $data = [];

        if ($e instanceof RequestException && $e->hasResponse()) {
            $response = $e->getResponse();
            $statusCode = $response->getStatusCode();
            $body = $response->getBody()->getContents();
            $data = json_decode($body, true) ?? ['raw' => $body];
            $error = $data['error']['message'] ?? $data['message'] ?? $e->getMessage();
        }

        return Response::failure($error, $data, $statusCode);
    }
}
