<?php

namespace Database\Seeders;

use App\Models\UserApi;
use Illuminate\Database\Seeder;

class UserApiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        UserApi::factory()
            ->count(10)
            ->create();
    }
}
