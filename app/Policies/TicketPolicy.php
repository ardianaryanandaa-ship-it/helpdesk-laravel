<?php

namespace App\Policies;

use App\Models\Permission;
use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo(Permission::TICKETS_VIEW_ANY)
            || $user->hasPermissionTo(Permission::TICKETS_VIEW_ASSIGNED)
            || $user->hasPermissionTo(Permission::TICKETS_VIEW_OWN);
    }

    public function view(User $user, Ticket $ticket): bool
    {
        return $user->hasPermissionTo(Permission::TICKETS_VIEW_ANY)
            || ($user->hasPermissionTo(Permission::TICKETS_VIEW_ASSIGNED) && $ticket->assigned_agent_id === $user->id)
            || ($user->hasPermissionTo(Permission::TICKETS_VIEW_OWN) && $ticket->user_id === $user->id);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo(Permission::TICKETS_CREATE);
    }

    public function update(User $user, Ticket $ticket): bool
    {
        return $user->hasPermissionTo(Permission::TICKETS_UPDATE_ANY)
            || ($user->hasPermissionTo(Permission::TICKETS_UPDATE_ASSIGNED) && $ticket->assigned_agent_id === $user->id);
    }

    public function delete(User $user, Ticket $ticket): bool
    {
        return $user->hasPermissionTo(Permission::TICKETS_DELETE_ANY);
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasPermissionTo(Permission::TICKETS_DELETE_ANY);
    }

    public function comment(User $user, Ticket $ticket): bool
    {
        return $user->hasPermissionTo(Permission::TICKETS_COMMENT)
            && $this->view($user, $ticket);
    }

    public function uploadAttachment(User $user, Ticket $ticket): bool
    {
        return $user->hasPermissionTo(Permission::TICKETS_ATTACH)
            && $this->view($user, $ticket);
    }
}
