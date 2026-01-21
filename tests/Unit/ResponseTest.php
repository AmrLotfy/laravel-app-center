<?php

namespace AmrLotfy\AppCenter\Tests\Unit;

use AmrLotfy\AppCenter\Support\Response;
use AmrLotfy\AppCenter\Tests\TestCase;

class ResponseTest extends TestCase
{
    public function test_success_response(): void
    {
        $response = Response::success(['key' => 'value'], 200);

        $this->assertTrue($response->successful());
        $this->assertTrue($response->ok());
        $this->assertTrue($response->isSuccess());
        $this->assertFalse($response->failed());
        $this->assertEquals(['key' => 'value'], $response->data());
        $this->assertEquals('value', $response->data('key'));
        $this->assertNull($response->error());
        $this->assertEquals(200, $response->statusCode());
    }

    public function test_failure_response(): void
    {
        $response = Response::failure('Something went wrong', ['error_code' => 500], 500);

        $this->assertFalse($response->successful());
        $this->assertFalse($response->ok());
        $this->assertFalse($response->isSuccess());
        $this->assertTrue($response->failed());
        $this->assertEquals('Something went wrong', $response->error());
        $this->assertEquals(500, $response->statusCode());
    }

    public function test_data_with_default(): void
    {
        $response = Response::success(['exists' => 'value']);

        $this->assertEquals('value', $response->data('exists'));
        $this->assertNull($response->data('missing'));
        $this->assertEquals('default', $response->data('missing', 'default'));
    }

    public function test_array_access(): void
    {
        $response = Response::success(['key' => 'value']);

        $this->assertTrue(isset($response['key']));
        $this->assertFalse(isset($response['missing']));
        $this->assertEquals('value', $response['key']);
    }

    public function test_to_array(): void
    {
        $response = Response::success(['key' => 'value'], 200);

        $array = $response->toArray();

        $this->assertArrayHasKey('success', $array);
        $this->assertArrayHasKey('data', $array);
        $this->assertArrayHasKey('error', $array);
        $this->assertArrayHasKey('status_code', $array);
        $this->assertTrue($array['success']);
    }

    public function test_to_json(): void
    {
        $response = Response::success(['key' => 'value']);

        $json = $response->toJson();

        $this->assertJson($json);
        $decoded = json_decode($json, true);
        $this->assertTrue($decoded['success']);
        $this->assertEquals(['key' => 'value'], $decoded['data']);
    }

    public function test_json_serializable(): void
    {
        $response = Response::success(['key' => 'value']);

        $json = json_encode($response);

        $this->assertJson($json);
    }

    public function test_throw_on_failure(): void
    {
        $response = Response::failure('Error message', [], 400);

        $this->expectException(\AmrLotfy\AppCenter\Exceptions\ApiException::class);
        $this->expectExceptionMessage('Error message');

        $response->throw();
    }

    public function test_throw_returns_self_on_success(): void
    {
        $response = Response::success(['key' => 'value']);

        $result = $response->throw();

        $this->assertSame($response, $result);
    }

    public function test_headers(): void
    {
        $response = new Response(true, [], null, 200, ['Content-Type' => 'application/json']);

        $this->assertEquals(['Content-Type' => 'application/json'], $response->headers());
        $this->assertEquals('application/json', $response->header('Content-Type'));
        $this->assertNull($response->header('Missing'));
    }
}
