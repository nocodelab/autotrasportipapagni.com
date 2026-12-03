<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Utente admin di PROVA per il backend Filament (/admin), solo in locale.
 * In produzione gli utenti si creano con: php artisan make:filament-user
 */
class LocalAdminSeeder extends Seeder
{
    public const EMAIL = 'admin@papagni.test';

    public const PASSWORD = '22o8GhvfVDSZZc18';

    public function run(): void
    {
        if (! app()->environment('local')) {
            $this->command?->warn('LocalAdminSeeder: saltato, gira solo in locale.');

            return;
        }

        User::updateOrCreate(
            ['email' => self::EMAIL],
            ['name' => 'Admin (prova)', 'password' => self::PASSWORD, 'email_verified_at' => now()],
        );
    }
}
