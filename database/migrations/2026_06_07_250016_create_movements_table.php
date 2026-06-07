<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // SQL: CREATE TABLE movements (
        Schema::create('movements', function (Blueprint $table) {
            // SQL: id INTEGER PRIMARY KEY auto_increment
            $table->id();

            // SQL: name VARCHAR(255) NOT NULL
            $table->string('name');

            // SQL: muscle_id BIGINT UNSIGNED NOT NULL
            $table->unsignedBigInteger('muscle_id');

            // SQL: machine_id INTEGER NULL
            $table->unsignedBigInteger('machine_id')->nullable();

            // SQL: `created_at` timestamp NULL, `updated_at` timestamp NULL
            $table->timestamps();

            // SQL: CONSTRAINT fk_movements_muscles FOREIGN KEY (muscle_id) REFERENCES muscles (id)
            $table->foreign('muscle_id', 'fk_movements_muscles')
                  ->references('id')
                  ->on('muscles');

            // SQL: CONSTRAINT fk_movements_machines FOREIGN KEY (machine_id) REFERENCES machines (id)
            $table->foreign('machine_id', 'fk_movements_machines')
                  ->references('id')
                  ->on('machines')
                  ->onDelete('set null');

        // SQL: );
        });
    }

    public function down(): void
    {
        // SQL: DROP TABLE IF EXISTS movements;
        Schema::dropIfExists('movements');
    }
};
