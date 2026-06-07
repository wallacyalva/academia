<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // SQL: CREATE TABLE cache (
        Schema::create('cache', function (Blueprint $table) {
            // SQL: key VARCHAR(255) NOT NULL PRIMARY KEY
            $table->string('key')->primary();

            // SQL: value MEDIUMTEXT NOT NULL
            $table->mediumText('value');

            // SQL: expiration INTEGER NOT NULL
            // SQL: ALTER TABLE cache ADD INDEX cache_expiration_index(expiration)
            $table->integer('expiration')->index();
        // SQL: );
        });

        // SQL: CREATE TABLE cache_locks (
        Schema::create('cache_locks', function (Blueprint $table) {
            // SQL: key VARCHAR(255) NOT NULL PRIMARY KEY
            $table->string('key')->primary();

            // SQL: owner VARCHAR(255) NOT NULL
            $table->string('owner');

            // SQL: expiration INTEGER NOT NULL
            // SQL: ALTER TABLE cache_locks ADD INDEX cache_locks_expiration_index(expiration)
            $table->integer('expiration')->index();
        // SQL: );
        });
    }

    public function down(): void
    {
        // SQL: DROP TABLE IF EXISTS cache;
        Schema::dropIfExists('cache');
        // SQL: DROP TABLE IF EXISTS cache_locks;
        Schema::dropIfExists('cache_locks');
    }
};
