<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // SQL: CREATE TABLE workouts (
        Schema::create('workouts', function (Blueprint $table) {
            // SQL: id INTEGER PRIMARY KEY auto_increment
            $table->id();

            // SQL: user_id INTEGER NOT NULL
            $table->unsignedBigInteger('user_id');

            // SQL: program_name VARCHAR(255) NOT NULL
            $table->string('program_name');

            // SQL: start_date DATE NOT NULL
            $table->date('start_date');

            // SQL: is_active TINYINT(1) NOT NULL DEFAULT 1
            $table->boolean('is_active')->default(true);

            // SQL: `created_at` timestamp NULL, `updated_at` timestamp NULL
            $table->timestamps();

            // SQL: CONSTRAINT fk_workouts_users FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
            $table->foreign('user_id', 'fk_workouts_users')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');

        // SQL: );
        });
    }

    public function down(): void
    {
        // SQL: DROP TABLE IF EXISTS workouts;
        Schema::dropIfExists('workouts');
    }
};
