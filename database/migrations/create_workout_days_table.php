<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // SQL: CREATE TABLE workout_days (
        Schema::create('workout_days', function (Blueprint $table) {
            // SQL: id INTEGER PRIMARY KEY auto_increment
            $table->id();

            // SQL: workout_id INTEGER NOT NULL
            $table->unsignedBigInteger('workout_id');

            // SQL: split VARCHAR(255) NOT NULL (Ex: 'A', 'B', 'Push', 'Pull')
            $table->string('split');

            // SQL: suggested_day_of_week VARCHAR(255) NULL
            $table->string('suggested_day_of_week')->nullable();

            // SQL: `created_at` timestamp NULL, `updated_at` timestamp NULL
            $table->timestamps();

            // SQL: CONSTRAINT fk_workout_days_workouts FOREIGN KEY (workout_id) REFERENCES workouts (id) ON DELETE CASCADE
            $table->foreign('workout_id', 'fk_workout_days_workouts')
                  ->references('id')
                  ->on('workouts')
                  ->onDelete('cascade');

        // SQL: );
        });
    }

    public function down(): void
    {
        // SQL: DROP TABLE IF EXISTS workout_days;
        Schema::dropIfExists('workout_days');
    }
};
