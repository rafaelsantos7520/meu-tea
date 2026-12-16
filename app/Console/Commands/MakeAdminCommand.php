<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeAdminCommand extends Command
{
    protected $signature = 'admin:promote
        {email : E-mail do usuário}
        {--name= : Nome caso o usuário ainda não exista}
        {--password= : Senha caso o usuário ainda não exista}';

    protected $description = 'Promove um usuário existente a administrador ou cria uma nova conta admin';

    public function handle(): int
    {
        $email = mb_strtolower(trim((string) $this->argument('email')));
        $user = User::query()->where('email', $email)->first();

        if ($user) {
            $user->forceFill(['is_admin' => true])->save();
            $this->info("Usuário {$user->email} promovido a administrador.");

            return self::SUCCESS;
        }

        $name = $this->option('name') ?: $this->ask('Nome do administrador');
        $password = $this->option('password') ?: $this->secret('Senha do administrador (mín. 8 caracteres)');

        if (! $name || ! $password || mb_strlen((string) $password) < 8) {
            $this->error('Informe um nome válido e uma senha com pelo menos 8 caracteres.');

            return self::FAILURE;
        }

        $user = User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);
        $user->forceFill(['is_admin' => true])->save();

        $this->info("Administrador {$user->email} criado com sucesso.");

        return self::SUCCESS;
    }
}
