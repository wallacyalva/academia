<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = File::get(database_path('seeders/json/users.json'));
        $data = json_decode($json);

        foreach ($data as $item) {

            $array = [
                "name" => $item->name,
                "email" => $item->email,
                "password" => bcrypt($item->password)
            ];

            // O método create() monta e executa um INSERT adicionando automaticamente os timestamps.
            //
            // SQL: INSERT INTO muscles (name, email, password, created_at, updated_at)
            //      VALUES (?, ?, ?, 'YYYY-MM-DD HH:MM:SS', 'YYYY-MM-DD HH:MM:SS');
            User::create($array);
        }
    }
}
