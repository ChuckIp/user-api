<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_apis', function (Blueprint $table) {
            $table->id();
            $table->char('first_name', 50);
            $table->char('last_name', 50);
            $table->tinyInteger('age');
            $table->char('email', 50)->unique();
            $table->char('job_title', 50);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user-apis');
    }
};
