<?php

namespace Ho3inpgmer\ApiWrapper\Tests;

use Orchestra\Testbench\TestCase;
use Ho3inpgmer\ApiWrapper\ApiResponse;
use Ho3inpgmer\ApiWrapper\ApiWrapperServiceProvider;

class ApiResponseTest extends TestCase
{
    protected function getPackageProviders($app)
    {
        return [ApiWrapperServiceProvider::class];
    }

    public function test_success_response_structure()
    {
        $response = ApiResponse::success(['test' => 'data']);
        $json = $response->toResponse(request())->getData(true);

        $this->assertTrue($json['ok']);
        $this->assertArrayHasKey('data', $json);
        $this->assertEquals(['test' => 'data'], $json['data']);
    }

    public function test_error_response_structure()
    {
        $response = ApiResponse::error(['error' => 'message'], 422);
        $json = $response->toResponse(request())->getData(true);

        $this->assertFalse($json['ok']);
        $this->assertArrayHasKey('errors', $json);
        $this->assertEquals(['error' => 'message'], $json['errors']);
    }

    public function test_without_data()
    {
        $response = ApiResponse::success(['test' => 'data'])->withoutData();
        $json = $response->toResponse(request())->getData(true);

        $this->assertArrayNotHasKey('data', $json);
    }

    public function test_add_extra_fields()
    {
        $response = ApiResponse::success()
            ->add('meta', ['page' => 1])
            ->add('custom', 'value');
        
        $json = $response->toResponse(request())->getData(true);

        $this->assertEquals(['page' => 1], $json['meta']);
        $this->assertEquals('value', $json['custom']);
    }

    public function test_custom_status_code()
    {
        $response = ApiResponse::success()->withStatus(201);
        $jsonResponse = $response->toResponse(request());

        $this->assertEquals(201, $jsonResponse->getStatusCode());
    }

    public function test_without_message()
    {
        $response = ApiResponse::success()->withoutMessage();
        $json = $response->toResponse(request())->getData(true);

        $this->assertArrayNotHasKey('message', $json);
    }
}
