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
        // SQL: CREATE TABLE `users` (
        Schema::create('users', function (Blueprint $table) {

            // SQL: `id` bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY
            $table->id();

            // SQL: `name` varchar(255) NOT NULL
            $table->string('name');

            // SQL: `email` varchar(255) NOT NULL
            // SQL: ALTER TABLE `users` ADD UNIQUE `users_email_unique`(`email`)
            $table->string('email')->unique();

            // SQL: `email_verified_at` timestamp NULL
            $table->timestamp('email_verified_at')->nullable();

            // SQL: `password` varchar(255) NOT NULL
            $table->string('password');

            // SQL: `remember_token` varchar(100) NULL
            $table->rememberToken();

            // SQL: `created_at` timestamp NULL, `updated_at` timestamp NULL
            $table->timestamps();

        // SQL: );
        });

        // SQL: CREATE TABLE password_reset_tokens (
        Schema::create('password_reset_tokens', function (Blueprint $table) {

            // SQL: email VARCHAR(255) NOT NULL PRIMARY KEY
            $table->string('email')->primary();

            // SQL: token VARCHAR(255) NOT NULL
            $table->string('token');

            // SQL: created_at TIMESTAMP NULL
            $table->timestamp('created_at')->nullable();
        // SQL: );
        });

        // SQL: CREATE TABLE sessions (
        Schema::create('sessions', function (Blueprint $table) {
            // SQL: id VARCHAR(255) NOT NULL PRIMARY KEY
            $table->string('id')->primary();

            // SQL: user_id BIGINT UNSIGNED NULL
            // SQL: ALTER TABLE sessions ADD INDEX sessions_user_id_index(user_id)
            $table->unsignedBigInteger('user_id')->nullable()->index();

            // SQL: ip_address VARCHAR(45) NULL
            $table->string('ip_address', 45)->nullable();

            // SQL: user_agent TEXT NULL
            $table->text('user_agent')->nullable();

            // SQL: payload LONGTEXT NOT NULL
            $table->longText('payload');

            // SQL: last_activity INTEGER NOT NULL
            // SQL: ALTER TABLE sessions ADD INDEX sessions_last_activity_index(last_activity)
            $table->integer('last_activity')->index();
        // SQL: );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // SQL: DROP TABLE IF EXISTS `sessions`;
        Schema::dropIfExists('sessions');
        // SQL: DROP TABLE IF EXISTS `password_reset_tokens`;
        Schema::dropIfExists('password_reset_tokens');
        // SQL: DROP TABLE IF EXISTS `users`
        Schema::dropIfExists('users');
    }
};
