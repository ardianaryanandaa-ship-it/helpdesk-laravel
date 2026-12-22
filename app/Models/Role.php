<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['slug', 'name'])]
class Role extends Model
{
    public const USER = 'user';

    public const TECHNICIAN = 'technician';

    public const SUPER_ADMIN = 'super_admin';

    public const NAMES = [
        self::USER => 'User',
        self::TECHNICIAN => 'Teknisi',
        self::SUPER_ADMIN => 'Super Admin',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class);
    }
}
