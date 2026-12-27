<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('VEHIQO_ADMIN_EMAIL');
        $password = env('VEHIQO_ADMIN_PASSWORD');
        $name = env('VEHIQO_ADMIN_NAME', 'Administrateur Vehiqo');

        if (! $email || ! $password || strlen($password) < 8) {
            throw new RuntimeException('Définissez VEHIQO_ADMIN_EMAIL et VEHIQO_ADMIN_PASSWORD (8 caractères minimum) avant de lancer ce seeder.');
        }

        User::updateOrCreate(
            ['email' => $email],
            ['name' => $name, 'password' => Hash::make($password), 'role' => 'admin', 'status' => 'actif'],
        );
    }
}
