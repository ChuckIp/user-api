<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use App\Http\Controllers\Api\UserApiController;
use Tests\TestCase;

class ShowAllUsersApiTest extends TestCase
{
    public function testIndexReturnsJsonResponse()
    {
        $userApiController = new UserApiController();
        $response = $userApiController->index();

        $this->assertInstanceOf(\Illuminate\Http\JsonResponse::class, $response);
    }

    public function testIndexReturnsStatusCode200()
    {
        $userApiController = new UserApiController();
        $response = $userApiController->index();

        $this->assertEquals(200, $response->getStatusCode());
    }
}
