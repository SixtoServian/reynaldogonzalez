<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

#[Signature('admin:password {email : Correo de la cuenta administradora} {--password= : Nueva contraseña (se solicita si se omite)} {--generate : Generar una contraseña aleatoria} {--temporary : Obligar el cambio en el próximo ingreso}')]
#[Description('Restablece la contraseña de una cuenta administradora')]
class AdminPassword extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = (string) $this->argument('email');
        $user = User::query()->where('email', $email)->where('role', 'admin')->first();

        if (! $user) {
            $this->error("No se encontró una cuenta administradora con el correo {$email}.");

            return self::FAILURE;
        }

        $password = $this->option('password');
        $generate = (bool) $this->option('generate');

        if ($generate && filled($password)) {
            $this->error('Usá --generate o --password, no las dos opciones a la vez.');

            return self::FAILURE;
        }

        if ($generate) {
            $password = Str::password(24, true, true, true, false);
        }

        if (blank($password)) {
            if (! $this->input->isInteractive()) {
                $this->error('Indicá --password o --generate cuando el comando no es interactivo.');

                return self::FAILURE;
            }

            $password = $this->secret('Nueva contraseña');
            $confirmation = $this->secret('Confirmar contraseña');

            if ($password !== $confirmation) {
                $this->error('Las contraseñas no coinciden.');

                return self::FAILURE;
            }
        }

        $validator = Validator::make(
            ['password' => $password],
            ['password' => ['required', Password::defaults()]],
            ['password' => 'La contraseña debe tener al menos 12 caracteres, mayúsculas, minúsculas, números y símbolos.'],
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user->forceFill([
            'password' => $password,
            'must_change_password' => (bool) $this->option('temporary'),
        ])->save();

        $this->info("Contraseña actualizada para {$user->email}.");

        if ($generate) {
            $this->line("Nueva contraseña: {$password}");
        }

        if ($this->option('temporary')) {
            $this->line('La cuenta deberá cambiar la contraseña en el próximo ingreso.');
        }

        return self::SUCCESS;
    }
}
