<?php

namespace Tests\Unit;

use App\Helpers\UserApiHelper;
use Database\Seeders\UserApiSeeder;
use Tests\TestCase;

class UserApiHelperTest extends TestCase
{
    protected $seeder = UserApiSeeder::class;

    public function testGetAllUsersHasCorrectFields()
    {
        $users = UserApiHelper::getAllUsers();
        $this->assertEquals(UserApiHelper::API_FIELDS, array_keys($users->first()->toArray()));
    }

    public function testGetAllUsersReturnsAllUsers()
    {
        $users = UserApiHelper::getAllUsers();
        $this->assertCount(10, $users);
    }

    public function testGetAllUsersDoesNotReturnUnknownUsers()
    {
        $users = UserApiHelper::getAllUsers();
        $this->assertNotContains('testing', $users->pluck('first_name')->toArray());
    }

    public function testGetUserWhenUserExists()
    {
        // Retrieve the user by ID
        $retrievedUser = UserApiHelper::getUser(1);

        $this->assertEquals(1, $retrievedUser->id);
    }

    public function testGetUserWhenUserDoesNotExist()
    {
        // Attempt to retrieve a user with ID 100 (assuming it doesn't exist)
        $retrievedUser = UserApiHelper::getUser(100);

        $this->assertNull($retrievedUser);
    }
}
