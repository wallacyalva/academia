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

            // SQL: target_muscle VARCHAR(255) NOT NULL
            $table->string('target_muscle');

            // SQL: machine_id INTEGER NULL
            $table->unsignedBigInteger('machine_id')->nullable();

            // SQL: `created_at` timestamp NULL, `updated_at` timestamp NULL
            $table->timestamps();

            // SQL: CONSTRAINT fk_movements_machines FOREIGN KEY (machine_id) REFERENCES machines (id)
            $table->foreign('machine_id', 'fk_movements_machines')
                  ->references('id')
                  ->on('machines')
                  ->onDelete('set null'); // Se a máquina for apagada do sistema, o movimento não some, só perde a referência

        // SQL: );
        });
    }

    public function down(): void
    {
        // SQL: DROP TABLE IF EXISTS movements;
        Schema::dropIfExists('movements');
    }
};
