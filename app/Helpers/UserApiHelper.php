<?php
namespace App\Helpers;

use App\Models\UserApi;
use Illuminate\Database\Eloquent\Collection;

class UserApiHelper
{
    /**
     * User API fields to define columns to be returned
     */
    const API_FIELDS = [
        'first_name',
        'last_name',
        'age',
        'email',
        'job_title'
    ];

    /**
     * Get all users from User Api table.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getAllUsers(): Collection
    {
        return UserApi::all(self::API_FIELDS);
    }

    /**
     * Get the user data by ID
     *
     * @param int $id
     * @return UserApi|null return user data or null if not found
     */
    public static function getUser(int $id): UserApi|null
    {
        return UserApi::where('id', $id)->first();
    }

    /**
     * Get all User Ids.
     *
     * @return array
     */
    public static function getAllUserIds(): array
    {
        return UserApi::pluck('id')->toArray();
    }

    /**
     * Store user in User Api table
     *
     * @param array $data User data to be stored
     * @return UserApi
     */
    public static function storeUser(array $data): UserApi
    {
        return UserApi::create($data);
    }

    /**
     * Update user record
     *
     * @param int $id user ID
     * @param array $data data to update the user
     * @return bool success or failure
     */
    public static function updateUser(int $id, array $data): bool
    {
        return UserApi::where('id', $id)->update($data);
    }

    /**
     * Delete user by ID
     *
     * @param int $id user ID
     * @return bool success or failure
     */
    public static function deleteUser(int $id): bool
    {
        return UserApi::destroy($id);
    }
}
