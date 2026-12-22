<?php

namespace Tests\Unit;

use App\Models\Ticket;
use App\Models\User;
use App\Policies\TicketPolicy;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class TicketPolicyTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_ticket_permissions_follow_the_role_and_ownership_matrix(): void
    {
        $policy = new TicketPolicy;
        $superAdmin = User::factory()->superAdmin()->create();
        $technician = User::factory()->technician()->create();
        $user = User::factory()->user()->create();
        $assignedTicket = new Ticket;
        $assignedTicket->user_id = $user->id;
        $assignedTicket->assigned_agent_id = $technician->id;
        $unassignedTicket = new Ticket;
        $unassignedTicket->user_id = $superAdmin->id;

        foreach ([$superAdmin, $technician, $user] as $roleUser) {
            $this->assertTrue($policy->viewAny($roleUser));
            $this->assertTrue($policy->create($roleUser));
        }

        $this->assertTrue($policy->view($superAdmin, $unassignedTicket));
        $this->assertTrue($policy->update($superAdmin, $unassignedTicket));
        $this->assertTrue($policy->delete($superAdmin, $unassignedTicket));
        $this->assertTrue($policy->deleteAny($superAdmin));
        $this->assertTrue($policy->comment($superAdmin, $unassignedTicket));
        $this->assertTrue($policy->uploadAttachment($superAdmin, $unassignedTicket));

        $this->assertTrue($policy->view($technician, $assignedTicket));
        $this->assertTrue($policy->update($technician, $assignedTicket));
        $this->assertTrue($policy->comment($technician, $assignedTicket));
        $this->assertTrue($policy->uploadAttachment($technician, $assignedTicket));
        $this->assertFalse($policy->view($technician, $unassignedTicket));
        $this->assertFalse($policy->update($technician, $unassignedTicket));
        $this->assertFalse($policy->delete($technician, $assignedTicket));
        $this->assertFalse($policy->deleteAny($technician));
        $this->assertFalse($policy->comment($technician, $unassignedTicket));
        $this->assertFalse($policy->uploadAttachment($technician, $unassignedTicket));

        $this->assertTrue($policy->view($user, $assignedTicket));
        $this->assertTrue($policy->comment($user, $assignedTicket));
        $this->assertTrue($policy->uploadAttachment($user, $assignedTicket));
        $this->assertFalse($policy->update($user, $assignedTicket));
        $this->assertFalse($policy->view($user, $unassignedTicket));
        $this->assertFalse($policy->delete($user, $assignedTicket));
        $this->assertFalse($policy->deleteAny($user));
    }
}
