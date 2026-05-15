<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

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
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    public function message(): BelongsTo
    {
        // 'user_id' adalah foreign key di tabel messages
        return $this->belongsTo(Message::class, 'user_id');
    }

    // /**
    //  * Mendapatkan semua pesan yang dikirim oleh user ini
    //  */
    // public function messagesSent(): HasMany
    // {
    //     return $this->hasMany(Message::class, 'user_id');
    // }

    // /**
    //  * Mendapatkan semua pesan yang diterima oleh user ini
    //  */
    // public function messagesReceived(): HasMany
    // {
    //     return $this->hasMany(Message::class, 'receiver_id');
    // }
}
