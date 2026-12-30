<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    /**
     * Create the two client administrator accounts when they do not exist yet.
     */
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Reynaldo González',
                'email' => 'admin@reynaldogonzalez.com.ar',
            ],
            [
                'name' => 'Administrador designado',
                'email' => 'admin2@reynaldogonzalez.com.ar',
            ],
        ];

        foreach ($accounts as $account) {
            if (User::query()->where('email', $account['email'])->exists()) {
                $this->command?->line("La cuenta {$account['email']} ya existe; no se modifica.");

                continue;
            }

            $password = Str::password(24, true, true, true, false);

            User::query()->create([
                'name' => $account['name'],
                'email' => $account['email'],
                'password' => $password,
                'role' => 'admin',
                'is_active' => true,
                'must_change_password' => true,
            ]);

            $this->command?->warn("Cuenta creada: {$account['email']}");
            $this->command?->warn("Contraseña inicial temporal: {$password}");
        }
    }
}
