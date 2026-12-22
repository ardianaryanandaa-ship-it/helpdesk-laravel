<?php

namespace App\Models;

use Database\Factories\PriorityFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['code', 'name', 'sort_order'])]
class Priority extends Model
{
    public const SYSTEM_CODES = ['low', 'medium', 'high'];

    /** @use HasFactory<PriorityFactory> */
    use HasFactory;

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'priority', 'code');
    }

    public function sla(): HasOne
    {
        return $this->hasOne(Sla::class);
    }
}
