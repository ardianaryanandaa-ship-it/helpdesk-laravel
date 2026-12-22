<?php

namespace App\Models;

use Database\Factories\SlaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['priority_id', 'response_time_minutes', 'resolution_time_minutes'])]
class Sla extends Model
{
    /** @use HasFactory<SlaFactory> */
    use HasFactory;

    public function priority(): BelongsTo
    {
        return $this->belongsTo(Priority::class);
    }
}
