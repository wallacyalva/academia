<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // SQL: CREATE TABLE machines (
        Schema::create('machines', function (Blueprint $table) {
            // SQL: id INTEGER PRIMARY KEY auto_increment
            $table->id();

            // SQL: name VARCHAR(255) NOT NULL
            $table->string('name');

            // SQL: `created_at` timestamp NULL, `updated_at` timestamp NULL
            $table->timestamps();
        // SQL: );
        });
    }

    public function down(): void
    {
        // SQL: DROP TABLE IF EXISTS machines;
        Schema::dropIfExists('machines');
    }
};
