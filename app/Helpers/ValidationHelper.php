<?php
namespace App\Helpers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ValidationHelper
{
    /**
     * Validate the ID selected to show exists within the DB and is numeric.
     *
     * @param int $id
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public static function validateUserId(int $id): \Illuminate\Contracts\Validation\Validator
    {
        $validationRules = [];

        self::validateUserIdValidationRules($validationRules);

        return Validator::make(['id' => $id], $validationRules);
    }

    /**
     * Validation rules for User ID
     *
     * @param array $validationRules
     * @return void
     */
    private static function validateUserIdValidationRules(array&$validationRules): void
    {
        $userIds = UserApiHelper::getAllUserIds();
        $validationRules['id'] = 'in:' . implode(',', $userIds) . '|numeric';
    }

    /**
     * Validate the request data is correct and can be stored in the DB.
     *
     * @param Request $request Request body to validate
     * @param bool $required defaults to true
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public static function validateStoreUpdateUser(
        Request $request,
        bool $required = true,
    ): \Illuminate\Contracts\Validation\Validator
    {
        $validationRules = [];

        // Validate first name
        self::validateName($validationRules, 'first_name', $required);

        // Validate last name
        self::validateName($validationRules, 'last_name', $required);

        // Validate email
        self::validateEmail($validationRules, $required);

        // Validate age
        self::validateAge($validationRules, $required);

        // Validate job title
        self::validateJobTitle($validationRules, $required);

        return Validator::make($request->all(), $validationRules);
    }

    /**
     * Validate the name is a valid string, with a certain length.
     *
     * @param array $validationRules Array of rules
     * @param string $name either 'first_name' or 'last_name'
     * @param bool $required defaults to true
     * @return void
     */
    private static function validateName(
        array &$validationRules,
        string $name,
        bool $required = true
    ): void
    {
        $validationRules[$name] = $required ? 'required' : 'nullable' . '|alpha|max:50';
    }

    /**
     * Validate the email is a valid string, with a certain length, and unique.
     *
     * @param array $validationRules
     * @param bool $required defaults to true
     * @return void
     */
    private static function validateEmail(
        array &$validationRules,
        bool $required = true
    ): void
    {
        $validationRules['email'] = $required ? 'required' : 'nullable' . '|email|max:50|unique:user_apis,email';
    }

    /**
     * Validate Age is a valid number.
     *
     * @param array $validationRules
     * @param bool $required defaults to true
     * @return void
     */
    private static function validateAge(
        array &$validationRules,
        bool $required = true
    ): void
    {
        $validationRules['age'] = $required ? 'required' : 'nullable' . '|numeric|min:1|max:100';
    }

    /**
     * Validate Job Title is a valid string.
     *
     * @param array $validationRules
     * @param bool $required defaults to true
     * @return void
     */
    private static function validateJobTitle(
        array &$validationRules,
        bool $required = true
    ): void
    {
        $validationRules['job_title'] = $required ? 'required' : 'nullable' . '|max:50|string';
    }
}
