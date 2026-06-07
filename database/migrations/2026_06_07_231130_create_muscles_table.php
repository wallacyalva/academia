<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // SQL: CREATE TABLE muscles (
        Schema::create('muscles', function (Blueprint $table) {
            // SQL: id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY
            $table->id();

            // SQL: name VARCHAR(255) NOT NULL UNIQUE
            $table->string('name')->unique();

            // SQL: `created_at` timestamp NULL, `updated_at` timestamp NULL
            $table->timestamps();
        // SQL: );
        });
    }

    public function down(): void
    {
        // SQL: DROP TABLE IF EXISTS muscles;
        Schema::dropIfExists('muscles');
    }
};
