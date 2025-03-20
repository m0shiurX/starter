<?php

declare(strict_types=1);

namespace Domain\Platform\User\Models;

use Domain\Platform\User\Enums\UserType;
use Illuminate\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laragear\TwoFactor\Contracts\TwoFactorAuthenticatable;
use Laragear\TwoFactor\TwoFactorAuthentication;
use Spatie\Permission\Traits\HasRoles;

final class User extends Authenticatable implements TwoFactorAuthenticatable
{
    use HasFactory, HasRoles, MustVerifyEmail, Notifiable, TwoFactorAuthentication;

    protected $fillable = [
        'name',
        'email',
        'password',
        'type',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function isPlatformUser(): bool
    {
        return $this->type === UserType::Platform;
    }

    public function isRegularUser(): bool
    {
        return $this->type === UserType::Regular;
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
