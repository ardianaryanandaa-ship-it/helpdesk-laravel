<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class TicketStatusControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_is_redirected_to_login_from_ticket_status_list(): void
    {
        $this->get(route('ticket-statuses.index'))->assertRedirect(route('login'));
    }

    public function test_super_admin_can_view_create_and_update_ticket_statuses(): void
    {
        $user = User::factory()->superAdmin()->create();
        $ticketStatus = TicketStatus::factory()->create([
            'code' => 'waiting',
            'name' => 'Menunggu',
        ]);

        $this->actingAs($user)
            ->get(route('ticket-statuses.index'))
            ->assertOk()
            ->assertSee('id="ticketStatusTable"', false)
            ->assertSeeInOrder(['Urutan', 'Kode', 'Nama Status', 'Jumlah Tiket', 'Aksi'])
            ->assertSee('Menunggu')
            ->assertSee(route('ticket-statuses.store'), false);

        $this->put(route('ticket-statuses.update', $ticketStatus), [
            'name' => 'Menunggu Tindak Lanjut',
            'sort_order' => 4,
        ])->assertRedirect(route('ticket-statuses.index'))
            ->assertSessionHas('status', 'Status tiket berhasil diperbarui.');

        $this->assertDatabaseHas('ticket_statuses', [
            'id' => $ticketStatus->id,
            'code' => 'waiting',
            'name' => 'Menunggu Tindak Lanjut',
            'sort_order' => 4,
        ]);
    }

    public function test_super_admin_can_create_a_status_and_ticket_forms_use_it(): void
    {
        $user = User::factory()->superAdmin()->create();
        $this->actingAs($user);

        $this->post(route('ticket-statuses.store'), [
            'code' => 'waiting',
            'name' => 'Menunggu',
            'sort_order' => 4,
        ])->assertRedirect(route('ticket-statuses.index'))
            ->assertSessionHas('status', 'Status tiket berhasil ditambahkan.');

        $this->assertDatabaseHas('ticket_statuses', [
            'code' => 'waiting',
            'name' => 'Menunggu',
            'sort_order' => 4,
        ]);

        $this->get(route('tickets.index'))
            ->assertOk()
            ->assertSee('option value="waiting">Menunggu', false);

        $ticket = Ticket::factory()->create(['status' => 'open']);

        $this->put(route('tickets.update', $ticket), [
            'subject' => $ticket->subject,
            'description' => $ticket->description,
            'category' => $ticket->category,
            'priority' => $ticket->priority,
            'status' => 'waiting',
        ])->assertRedirect(route('tickets.show', $ticket));

        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'status' => 'waiting',
        ]);
    }

    public function test_ticket_status_code_and_name_must_be_unique(): void
    {
        $this->actingAs(User::factory()->superAdmin()->create());

        $this->from(route('ticket-statuses.index'))
            ->post(route('ticket-statuses.store'), [
                'code' => 'open',
                'name' => 'Menunggu',
                'sort_order' => 4,
            ])
            ->assertRedirect(route('ticket-statuses.index'))
            ->assertSessionHasErrors('code');

        $this->from(route('ticket-statuses.index'))
            ->post(route('ticket-statuses.store'), [
                'code' => 'waiting',
                'name' => 'Terbuka',
                'sort_order' => 4,
            ])
            ->assertRedirect(route('ticket-statuses.index'))
            ->assertSessionHasErrors('name');
    }

    public function test_ticket_status_cannot_be_deleted_when_reserved_or_used_by_a_ticket(): void
    {
        $ticketStatus = TicketStatus::factory()->create([
            'code' => 'waiting',
            'name' => 'Menunggu',
        ]);
        User::factory()->create()->tickets()->create([
            'subject' => 'Status is in use',
            'description' => 'Ticket using a custom status.',
            'category' => 'Jaringan',
            'priority' => 'medium',
            'status' => $ticketStatus->code,
        ]);
        $this->actingAs(User::factory()->superAdmin()->create());

        $this->delete(route('ticket-statuses.destroy', TicketStatus::query()->where('code', 'open')->firstOrFail()))
            ->assertRedirect()
            ->assertSessionHasErrors('ticket_status');

        $this->delete(route('ticket-statuses.destroy', $ticketStatus))
            ->assertRedirect()
            ->assertSessionHasErrors('ticket_status');

        $this->assertModelExists($ticketStatus);
    }

    public function test_user_cannot_manage_ticket_statuses(): void
    {
        $this->actingAs(User::factory()->user()->create())
            ->get(route('ticket-statuses.index'))
            ->assertForbidden();
    }
}
