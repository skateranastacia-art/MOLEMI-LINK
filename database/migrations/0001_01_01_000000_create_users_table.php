<?php
// database/migrations/0001_01_01_000000_create_users_table.php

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
       Schema::create('users', function (Blueprint $table) {
    $table->id();

    $table->string('name');

    $table->string('email')->nullable()->unique();

    $table->string('phone')->unique();

    $table->string('district'); // ✅ added (from registration form)

    $table->string('user_type')->default('buyer'); // ✅ matches form dropdown

    $table->string('password');

    $table->string('ussd_pin')->nullable();

    $table->boolean('is_verified')->default(false);

    $table->string('verification_code')->nullable();

    $table->string('preferred_language')->default('en');

    $table->timestamp('email_verified_at')->nullable();
    $table->timestamp('phone_verified_at')->nullable();

    $table->rememberToken();
    $table->timestamps();

    // Indexes
    $table->index('phone');
    $table->index('user_type');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};