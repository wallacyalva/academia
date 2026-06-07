<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // SQL: CREATE TABLE personal_access_tokens (
        Schema::create('personal_access_tokens', function (Blueprint $table) {
            // SQL: id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY
            $table->id();

            // O comando morphs() é um facilitador do Laravel para relações polimórficas.
            // Ele cria duas colunas para descobrir QUEM é o dono do token e aplica um INDEX composto.
            // SQL: tokenable_type VARCHAR(255) NOT NULL
            // SQL: tokenable_id BIGINT UNSIGNED NOT NULL
            // SQL: ALTER TABLE personal_access_tokens ADD INDEX personal_access_tokens_tokenable_type_tokenable_id_index(tokenable_type, tokenable_id)
            $table->morphs('tokenable');

            // SQL: name TEXT NOT NULL
            $table->text('name');

            // SQL: token VARCHAR(64) NOT NULL
            // SQL: ALTER TABLE personal_access_tokens ADD UNIQUE personal_access_tokens_token_unique(token)
            $table->string('token', 64)->unique();

            // SQL: abilities TEXT NULL
            $table->text('abilities')->nullable();

            // SQL: last_used_at TIMESTAMP NULL
            $table->timestamp('last_used_at')->nullable();

            // SQL: expires_at TIMESTAMP NULL
            // SQL: ALTER TABLE personal_access_tokens ADD INDEX personal_access_tokens_expires_at_index(expires_at)
            $table->timestamp('expires_at')->nullable()->index();

            $table->timestamps();
        // SQL: );
        });
    }

    public function down(): void
    {
        // SQL: DROP TABLE IF EXISTS personal_access_tokens;
        Schema::dropIfExists('personal_access_tokens');
    }
};
