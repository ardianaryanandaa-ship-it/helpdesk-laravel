<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role_id', 'avatar_path', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function isSuperAdmin(): bool
    {
        return $this->role?->slug === Role::SUPER_ADMIN;
    }

    public function isTechnician(): bool
    {
        return $this->role?->slug === Role::TECHNICIAN;
    }

    public function isUser(): bool
    {
        return $this->role?->slug === Role::USER;
    }

    public function isAdmin(): bool
    {
        return $this->isSuperAdmin();
    }

    public function isAgent(): bool
    {
        return $this->isTechnician();
    }

    public function isRequester(): bool
    {
        return $this->isUser();
    }

    public function hasPermissionTo(string $permissionSlug): bool
    {
        $role = $this->role;

        if ($role === null) {
            return false;
        }

        $role->loadMissing('permissions:id,slug');

        return $role->permissions->contains('slug', $permissionSlug);
    }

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
            'is_active' => 'boolean',
        ];
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }
}
