<?php

namespace App\Models;

use App\Enums\Role;
use App\Notifications\CustomResetPassword;
use App\Notifications\CustomVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'organization',
        'location',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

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
            'role' => Role::class,
            'is_approved' => 'boolean',
            'is_suspended' => 'boolean',
        ];
    }

    public function hasRole(Role|string ...$roles): bool
    {
        if (! $this->role instanceof Role) {
            return false;
        }

        foreach ($roles as $role) {
            $requestedRole = $role instanceof Role ? $role : Role::tryFrom($role);

            if ($requestedRole === $this->role) {
                return true;
            }
        }

        return false;
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(Role::Admin);
    }

    public function isProducteur(): bool
    {
        return $this->hasRole(Role::Producteur);
    }

    public function isConsommateur(): bool
    {
        return $this->hasRole(Role::Consommateur);
    }

    public function isProducerApproved(): bool
    {
        return $this->isProducteur() && $this->is_approved;
    }

    public function produits(): HasMany
    {
        return $this->hasMany(Produit::class, 'user_id');
    }

    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new CustomVerifyEmail);
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new CustomResetPassword($token));
    }
}
