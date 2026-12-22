<?php

namespace App\Models;

use Database\Factories\TicketFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['subject', 'description', 'category', 'priority', 'status', 'ticket_number', 'assigned_agent_id'])]
class Ticket extends Model
{
    /** @use HasFactory<TicketFactory> */
    use HasFactory;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function priorityMaster(): BelongsTo
    {
        return $this->belongsTo(Priority::class, 'priority', 'code');
    }

    public function statusMaster(): BelongsTo
    {
        return $this->belongsTo(TicketStatus::class, 'status', 'code');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_agent_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(TicketComment::class)->latest();
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(TicketAttachment::class)->latest();
    }

    public function histories(): HasMany
    {
        return $this->hasMany(TicketHistory::class)->latest();
    }

    #[Scope]
    protected function visibleTo(Builder $query, User $user): void
    {
        if ($user->hasPermissionTo(Permission::TICKETS_VIEW_ANY)) {
            return;
        }

        $canViewOwn = $user->hasPermissionTo(Permission::TICKETS_VIEW_OWN);
        $canViewAssigned = $user->hasPermissionTo(Permission::TICKETS_VIEW_ASSIGNED);

        if ($canViewOwn && $canViewAssigned) {
            $query->where(fn (Builder $query) => $query
                ->whereBelongsTo($user)
                ->orWhere('assigned_agent_id', $user->id));

            return;
        }

        if ($canViewOwn) {
            $query->whereBelongsTo($user);

            return;
        }

        if ($canViewAssigned) {
            $query->where('assigned_agent_id', $user->id);

            return;
        }

        $query->whereRaw('1 = 0');
    }

    public function displayNumber(): string
    {
        return $this->ticket_number ?: '#TKT-'.str_pad((string) $this->id, 6, '0', STR_PAD_LEFT);
    }
}
