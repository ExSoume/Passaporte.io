<?php
// database/seeders/DatabaseSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder {
    public function run(): void
{
    // Usa firstOrCreate para não quebrar se a categoria já existir
    $tech = Category::firstOrCreate(['name' => 'Tecnologia']);
    $music = Category::firstOrCreate(['name' => 'Música']);
    $business = Category::firstOrCreate(['name' => 'Negócios']);

    // Cria o Organizador apenas se o e-mail não existir no banco
    User::firstOrCreate(
        ['email' => 'organizador@passaporte.io'],
        [
            'name' => 'Organizador Geral',
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
            'role' => 'Organizador',
        ]
    );

    // Cria o Participante apenas se o e-mail não existir no banco
    User::firstOrCreate(
        ['email' => 'participante@passaporte.io'],
        [
            'name' => 'Participante Teste',
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
            'role' => 'Participante',
        ]
    );
}
}
