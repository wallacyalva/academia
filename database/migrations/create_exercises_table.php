<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // SQL: CREATE TABLE exercises (
        Schema::create('exercises', function (Blueprint $table) {
            // SQL: id INTEGER PRIMARY KEY auto_increment
            $table->id();

            // SQL: workout_day_id INTEGER NOT NULL
            $table->unsignedBigInteger('workout_day_id');

            // SQL: movement_id INTEGER NOT NULL
            $table->unsignedBigInteger('movement_id');

            // Campos de especificação do exercício prático
            // SQL: sets INTEGER NOT NULL
            $table->integer('sets');

            // SQL: reps VARCHAR(255) NOT NULL
            $table->string('reps');

            // SQL: weight DECIMAL(8,2) NOT NULL
            $table->decimal('weight', 8, 2);

            // SQL: rest_time INTEGER NOT NULL
            $table->integer('rest_time');

            // SQL: execution_order INTEGER NOT NULL
            $table->integer('execution_order');

            // SQL: `created_at` timestamp NULL, `updated_at` timestamp NULL
            $table->timestamps();

            // SQL: CONSTRAINT fk_exercises_workout_days FOREIGN KEY (workout_day_id) REFERENCES workout_days (id) ON DELETE CASCADE
            $table->foreign('workout_day_id', 'fk_exercises_workout_days')
                  ->references('id')
                  ->on('workout_days')
                  ->onDelete('cascade');

            // SQL: CONSTRAINT fk_exercises_movements FOREIGN KEY (movement_id) REFERENCES movements (id)
            $table->foreign('movement_id', 'fk_exercises_movements')
                  ->references('id')
                  ->on('movements');

        // SQL: );
        });
    }

    public function down(): void
    {
        // SQL: DROP TABLE IF EXISTS exercises;
        Schema::dropIfExists('exercises');
    }
};
