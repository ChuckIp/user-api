<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

use App\Helpers\UserApiHelper;
use App\Helpers\ValidationHelper;

class UserApiController extends Controller
{
    /**
     * Gets all the Users in the User APi table and returns a JSON response
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        $users = UserApiHelper::getAllUsers();

        return response()->json($users, '200');
    }

    /**
     * Method to show the user by ID
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        // Validate the ID of the user exists within the User API table.
        $validation = ValidationHelper::validateUserId($id);

        // Validation fails, return error
        if ($validation->fails()) {
            return response()->json($validation->errors(), '400');
        }

        // Validation success
        return response()->json(UserApiHelper::getUser($id), '200');
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        // Validate request data sent.
        $validation = ValidationHelper::validateStoreUpdateUser($request);

        // Validation fails, return error
        if ($validation->fails()) {
            return response()->json($validation->errors(), '400');
        }

        // Create new user.
        $response = UserApiHelper::storeUser($request->all());

        // Validation success
        return response()->json($response, '200');
    }

    /**
     * Patch user data.
     *
     * @param int $id
     * @param Request $request
     * @return JsonResponse
     */
    public function update(int $id, Request $request): JsonResponse
    {
        // Validate the ID of the user exists within the User API table.
        $validationUserId = ValidationHelper::validateUserId($id);

        // Validation fails, return error
        if ($validationUserId->fails()) {
            return response()->json($validationUserId->errors(), '400');
        }

        // Validate the update data before updating record.
        $validation = ValidationHelper::validateStoreUpdateUser($request, false);

        // Validation fails, return error
        if ($validation->fails()) {
            return response()->json($validation->errors(), '400');
        }

        // Update user data.
        $user = UserApiHelper::updateUser($id, $request->all());

        // Validation success
        return response()->json($user ? 'Updated' : 'Not Updated', '200');
    }

    /**
     * Delete User by ID
     *
     * @return string
     */
    public function destroy(int $id): JsonResponse
    {
        // Validate the ID of the user exists within the User API table.
        $validationUserId = ValidationHelper::validateUserId($id);

        // Validation fails, return error
        if ($validationUserId->fails()) {
            return response()->json($validationUserId->errors(), '400');
        }

        // Delete user
        UserApiHelper::deleteUser($id);

        return response()->json('Deleted', '200');
    }
}
