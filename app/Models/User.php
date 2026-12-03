<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'receives_communications'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'receives_communications' => 'boolean',
        ];
    }

    /** Utenti con la spunta «Ricevi comunicazioni»: destinatari delle e-mail del backend. */
    public function scopeReceivingCommunications(Builder $query): void
    {
        $query->where('receives_communications', true);
    }

    /**
     * Accesso al backend /admin. Gli utenti si creano solo da riga di comando
     * (sail artisan make:filament-user): non c'è registrazione pubblica.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }
}
