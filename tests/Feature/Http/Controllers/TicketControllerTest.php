<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Category;
use App\Models\Permission;
use App\Models\Priority;
use App\Models\Sla;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TicketControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_is_redirected_to_login_from_ticket_list(): void
    {
        $response = $this->get(route('tickets.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_empty_ticket_list_does_not_render_a_colspan_row_for_datatables(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('tickets.index'));

        $response->assertOk()
            ->assertSee('id="ticketTable"', false)
            ->assertDontSee('colspan=', false);
    }

    public function test_authenticated_user_can_create_a_ticket_for_their_own_account(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('tickets.store'), [
            'subject' => 'Cannot access email',
            'description' => 'Email login fails after password reset.',
            'category' => 'Akun & Akses',
            'priority' => 'high',
            'status' => 'open',
            'user_id' => $anotherUser->id,
        ]);

        $ticket = Ticket::query()->where('subject', 'Cannot access email')->firstOrFail();

        $response->assertRedirect(route('tickets.show', $ticket));
        $this->assertModelExists($ticket);
        $this->assertSame($user->id, $ticket->user_id);
    }

    public function test_ticket_creation_is_denied_when_the_role_permission_is_removed_from_the_database(): void
    {
        $user = User::factory()->user()->create();
        $permission = Permission::query()->where('slug', Permission::TICKETS_CREATE)->firstOrFail();
        $user->role->permissions()->detach($permission);

        $response = $this->actingAs($user)->post(route('tickets.store'), [
            'subject' => 'Permission controlled ticket',
            'description' => 'Ticket creation should be denied.',
            'category' => 'Akun & Akses',
            'priority' => 'medium',
            'status' => 'open',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseMissing('tickets', ['subject' => 'Permission controlled ticket']);
    }

    public function test_authenticated_user_can_create_and_filter_tickets_with_a_custom_category(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['name' => 'Permintaan Khusus']);
        $this->actingAs($user);

        $createResponse = $this->post(route('tickets.store'), [
            'subject' => 'Custom category ticket',
            'description' => 'This ticket uses a category added by a user.',
            'category' => $category->name,
            'priority' => 'medium',
            'status' => 'open',
        ]);
        $ticket = Ticket::query()->where('subject', 'Custom category ticket')->firstOrFail();

        $createResponse->assertRedirect(route('tickets.show', $ticket));
        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'category' => 'Permintaan Khusus',
        ]);

        $this->get(route('tickets.index', ['category' => $category->name]))
            ->assertOk()
            ->assertSee('Custom category ticket')
            ->assertSee('Permintaan Khusus');
    }

    public function test_empty_ticket_submission_returns_required_field_errors_without_creating_a_ticket(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->from(route('tickets.create'))->post(route('tickets.store'));

        $response->assertRedirect(route('tickets.create'))
            ->assertSessionHasErrors(['subject', 'description', 'category', 'priority', 'status']);
        $this->assertDatabaseCount('tickets', 0);
    }

    public function test_ticket_submission_rejects_unknown_categories_priorities_and_statuses(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->from(route('tickets.create'))->post(route('tickets.store'), [
            'subject' => 'Unsupported ticket values',
            'description' => 'The submitted select values are invalid.',
            'category' => 'Unlisted category',
            'priority' => 'urgent',
            'status' => 'closed',
        ]);

        $response->assertRedirect(route('tickets.create'))
            ->assertSessionHasErrors(['category', 'priority', 'status']);
        $this->assertDatabaseCount('tickets', 0);
    }

    public function test_ticket_list_filters_status_across_all_tickets(): void
    {
        $user = User::factory()->superAdmin()->create();
        $otherUser = User::factory()->create();

        $user->tickets()->create([
            'subject' => 'My resolved issue',
            'description' => 'This issue is resolved.',
            'category' => 'Akun & Akses',
            'priority' => 'low',
            'status' => 'resolved',
        ]);
        $user->tickets()->create([
            'subject' => 'My open issue',
            'description' => 'This issue is open.',
            'category' => 'Jaringan',
            'priority' => 'medium',
            'status' => 'open',
        ]);
        $otherUser->tickets()->create([
            'subject' => 'Another users resolved issue',
            'description' => 'This issue belongs to another user.',
            'category' => 'Jaringan',
            'priority' => 'high',
            'status' => 'resolved',
        ]);

        $response = $this->actingAs($user)->get(route('tickets.index', ['status' => 'resolved']));

        $response->assertOk()
            ->assertSee('My resolved issue')
            ->assertDontSee('My open issue')
            ->assertSee('Another users resolved issue');
    }

    public function test_ticket_list_renders_shared_crud_modals_for_all_tickets(): void
    {
        $user = User::factory()->superAdmin()->create();
        $ticket = $user->tickets()->create([
            'subject' => 'My modal ticket',
            'description' => 'This ticket is mine.',
            'category' => 'Perangkat',
            'priority' => 'medium',
            'status' => 'open',
        ]);
        $otherTicket = User::factory()->create()->tickets()->create([
            'subject' => 'Another users modal ticket',
            'description' => 'This ticket belongs to another user.',
            'category' => 'Perangkat',
            'priority' => 'low',
            'status' => 'open',
        ]);

        $response = $this->actingAs($user)->get(route('tickets.index'));

        $response->assertOk()
            ->assertSee('id="createTicketModal"', false)
            ->assertSee('id="editTicketModal"', false)
            ->assertSee('id="deleteTicketModal"', false)
            ->assertSee('data-update-url="'.route('tickets.update', $ticket).'"', false)
            ->assertSee('data-delete-url="'.route('tickets.destroy', $ticket).'"', false)
            ->assertSee(route('tickets.update', $otherTicket), false)
            ->assertSee(route('tickets.destroy', $otherTicket), false);
    }

    public function test_ticket_detail_renders_update_and_delete_modals(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $priority = Priority::query()->where('code', 'medium')->firstOrFail();
        Sla::factory()->for($priority)->create([
            'response_time_minutes' => 60,
            'resolution_time_minutes' => 480,
        ]);
        $ticket = User::factory()->create()->tickets()->create([
            'subject' => 'Ticket detail modal',
            'description' => 'Edit this ticket from its detail page.',
            'category' => 'Perangkat',
            'priority' => 'medium',
            'status' => 'open',
        ]);

        $response = $this->actingAs($admin)->get(route('tickets.show', $ticket));

        $response->assertOk()
            ->assertSee(route('tickets.edit', $ticket), false)
            ->assertSee('js-delete-detail-ticket', false)
            ->assertSee(route('tickets.destroy', $ticket), false)
            ->assertSee('Tiket Membutuhkan Triage')
            ->assertSee('Lakukan Triage')
            ->assertSee('ticket-category')
            ->assertSee('ticket-priority')
            ->assertSee('Ubah Status Tiket')
            ->assertDontSee('Target Selesai')
            ->assertSee('Diskusi Tiket')
            ->assertSee('Target SLA')
            ->assertSee('60 menit')
            ->assertSee('480 menit');
    }

    public function test_ticket_create_modal_reopens_with_validation_errors(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'X-Requested-With' => 'XMLHttpRequest',
        ])->post(route('tickets.store'), []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['subject', 'description', 'category', 'priority', 'status']);
    }

    public function test_ticket_owner_cannot_update_or_delete_their_ticket(): void
    {
        $user = User::factory()->create();
        $ticket = $user->tickets()->create([
            'subject' => 'Original subject',
            'description' => 'Original description.',
            'category' => 'Perangkat',
            'priority' => 'medium',
            'status' => 'open',
        ]);
        $this->actingAs($user);

        $updateResponse = $this->put(route('tickets.update', $ticket), [
            'subject' => 'Updated subject',
            'description' => 'Updated description.',
            'category' => 'Aplikasi & Sistem',
            'priority' => 'high',
            'status' => 'in_progress',
        ]);

        $updateResponse->assertForbidden();
        $this->assertSame('Original subject', $ticket->fresh()->subject);
        $this->assertSame('open', $ticket->fresh()->status);

        $deleteResponse = $this->delete(route('tickets.destroy', $ticket));

        $deleteResponse->assertForbidden();
        $this->assertModelExists($ticket);
    }

    public function test_user_cannot_view_update_or_delete_another_users_ticket(): void
    {
        $user = User::factory()->create();
        $ticket = User::factory()->create()->tickets()->create([
            'subject' => 'Private ticket',
            'description' => 'This belongs to another user.',
            'category' => 'Lainnya',
            'priority' => 'low',
            'status' => 'open',
        ]);
        $this->actingAs($user);

        $this->get(route('tickets.show', $ticket))->assertForbidden();
        $this->put(route('tickets.update', $ticket), [
            'subject' => 'Changed by another user',
            'description' => 'Unauthorized update.',
            'category' => 'Lainnya',
            'priority' => 'low',
            'status' => 'resolved',
        ]);

        $this->assertSame('open', $ticket->fresh()->status);
        $this->delete(route('tickets.destroy', $ticket))->assertForbidden();
        $this->assertModelExists($ticket);
    }

    public function test_ticket_description_is_escaped_in_the_detail_view(): void
    {
        $user = User::factory()->create();
        $ticket = $user->tickets()->create([
            'subject' => 'Unsafe content check',
            'description' => '<script>alert("x")</script>',
            'category' => 'Lainnya',
            'priority' => 'low',
            'status' => 'open',
        ]);

        $response = $this->actingAs($user)->get(route('tickets.show', $ticket));

        $response->assertOk()
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>alert("x")</script>', false);
    }

    public function test_agent_can_assign_ticket_change_status_and_add_comment(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $agent = User::factory()->technician()->create();
        $ticket = User::factory()->create()->tickets()->create([
            'subject' => 'Network issue',
            'description' => 'The office connection is unstable.',
            'category' => 'Jaringan',
            'priority' => 'high',
            'status' => 'open',
        ]);

        $this->actingAs($admin)
            ->put(route('tickets.update', $ticket), [
                'subject' => $ticket->subject,
                'description' => $ticket->description,
                'category' => $ticket->category,
                'priority' => 'high',
                'status' => 'in_progress',
                'assigned_agent_id' => $agent->id,
            ])
            ->assertRedirect(route('tickets.show', $ticket));

        $this->assertSame('in_progress', $ticket->fresh()->status);
        $this->assertSame($agent->id, $ticket->fresh()->assigned_agent_id);

        $this->actingAs($agent)
            ->post(route('tickets.comments.store', $ticket), [
                'body' => 'I have started investigating the network.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('ticket_comments', [
            'ticket_id' => $ticket->id,
            'user_id' => $agent->id,
            'body' => 'I have started investigating the network.',
        ]);
    }

    public function test_ticket_updates_ignore_legacy_manual_deadline_without_removing_stored_value(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $ticket = User::factory()->create()->tickets()->create([
            'subject' => 'Ticket with a legacy deadline',
            'description' => 'The existing deadline should remain untouched.',
            'category' => 'Jaringan',
            'priority' => 'medium',
            'status' => 'open',
        ]);
        DB::table('tickets')->where('id', $ticket->id)->update([
            'due_at' => '2026-12-20 16:51:00',
        ]);

        $this->actingAs($admin)
            ->put(route('tickets.update', $ticket), [
                'subject' => $ticket->subject,
                'description' => $ticket->description,
                'category' => $ticket->category,
                'priority' => $ticket->priority,
                'status' => 'in_progress',
                'due_at' => '2030-01-01 09:00:00',
            ])
            ->assertRedirect(route('tickets.show', $ticket));

        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'status' => 'in_progress',
            'due_at' => '2026-12-20 16:51:00',
        ]);
        $this->assertDatabaseMissing('ticket_histories', [
            'ticket_id' => $ticket->id,
            'field' => 'due_at',
        ]);
    }

    public function test_technician_can_only_view_and_update_tickets_assigned_to_them(): void
    {
        $technician = User::factory()->technician()->create();
        $assignedTicket = User::factory()->create()->tickets()->create([
            'subject' => 'Assigned network ticket',
            'description' => 'This ticket is assigned to the technician.',
            'category' => 'Jaringan',
            'priority' => 'high',
            'status' => 'open',
            'assigned_agent_id' => $technician->id,
        ]);
        $unassignedTicket = User::factory()->create()->tickets()->create([
            'subject' => 'Unassigned device ticket',
            'description' => 'This ticket is not assigned.',
            'category' => 'Perangkat',
            'priority' => 'medium',
            'status' => 'open',
        ]);

        $this->actingAs($technician)
            ->get(route('tickets.index'))
            ->assertOk()
            ->assertSee('Assigned network ticket')
            ->assertDontSee('Unassigned device ticket');
        $this->get(route('tickets.show', $unassignedTicket))->assertForbidden();

        $this->put(route('tickets.update', $assignedTicket), [
            'subject' => 'Updated assigned ticket',
            'description' => $assignedTicket->description,
            'category' => $assignedTicket->category,
            'priority' => $assignedTicket->priority,
            'status' => 'in_progress',
            'assigned_agent_id' => User::factory()->technician()->create()->id,
        ])->assertSessionHasErrors('assigned_agent_id');

        $this->assertSame('Assigned network ticket', $assignedTicket->fresh()->subject);
        $this->assertSame('open', $assignedTicket->fresh()->status);
    }

    public function test_user_cannot_view_internal_comment(): void
    {
        $requester = User::factory()->user()->create();
        $agent = User::factory()->technician()->create();
        $ticket = $requester->tickets()->create([
            'subject' => 'Private support request',
            'description' => 'Please help.',
            'category' => 'Akun & Akses',
            'priority' => 'medium',
            'status' => 'open',
            'assigned_agent_id' => $agent->id,
        ]);
        $ticket->comments()->create([
            'user_id' => $agent->id,
            'body' => 'Internal diagnostic note',
            'is_internal' => true,
        ]);

        $this->actingAs($requester)
            ->get(route('tickets.show', $ticket))
            ->assertOk()
            ->assertDontSee('Internal diagnostic note');
    }

    public function test_user_cannot_create_an_internal_comment_by_forging_the_request(): void
    {
        $user = User::factory()->create();
        $ticket = $user->tickets()->create([
            'subject' => 'Public conversation',
            'description' => 'A user may add a public comment.',
            'category' => 'Akun & Akses',
            'priority' => 'medium',
            'status' => 'open',
        ]);

        $this->actingAs($user)
            ->post(route('tickets.comments.store', $ticket), [
                'body' => 'This should remain a public comment.',
                'is_internal' => true,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('ticket_comments', [
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'body' => 'This should remain a public comment.',
            'is_internal' => false,
        ]);
    }

    public function test_technician_with_database_permission_can_add_an_internal_comment(): void
    {
        $technician = User::factory()->technician()->create();
        $ticket = User::factory()->user()->create()->tickets()->create([
            'subject' => 'Internal note permission',
            'description' => 'Technicians may add internal notes.',
            'category' => 'Akun & Akses',
            'priority' => 'medium',
            'status' => 'open',
            'assigned_agent_id' => $technician->id,
        ]);

        $this->actingAs($technician)
            ->post(route('tickets.comments.store', $ticket), [
                'body' => 'Technician-only diagnostic note.',
                'is_internal' => true,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('ticket_comments', [
            'ticket_id' => $ticket->id,
            'user_id' => $technician->id,
            'body' => 'Technician-only diagnostic note.',
            'is_internal' => true,
        ]);
    }

    public function test_bulk_ticket_delete_removes_selected_tickets(): void
    {
        $user = User::factory()->superAdmin()->create();
        $first = $user->tickets()->create([
            'subject' => 'Bulk ticket one',
            'description' => 'First ticket.',
            'category' => 'Perangkat',
            'priority' => 'low',
            'status' => 'open',
        ]);
        $second = $user->tickets()->create([
            'subject' => 'Bulk ticket two',
            'description' => 'Second ticket.',
            'category' => 'Jaringan',
            'priority' => 'medium',
            'status' => 'open',
        ]);
        $kept = $user->tickets()->create([
            'subject' => 'Keep ticket',
            'description' => 'This ticket remains.',
            'category' => 'Akun & Akses',
            'priority' => 'high',
            'status' => 'open',
        ]);

        $response = $this->actingAs($user)
            ->withHeaders([
                'Accept' => 'application/json',
                'X-Requested-With' => 'XMLHttpRequest',
            ])
            ->delete(route('tickets.bulk-destroy'), [
                'ids' => [$first->id, $second->id],
            ]);

        $response->assertOk()
            ->assertJson([
                'message' => '2 tiket berhasil dihapus.',
            ]);
        $this->assertModelMissing($first);
        $this->assertModelMissing($second);
        $this->assertModelExists($kept);
    }

    public function test_ajax_ticket_crud_returns_json_redirect_urls(): void
    {
        $requester = User::factory()->superAdmin()->create();
        $headers = [
            'Accept' => 'application/json',
            'X-Requested-With' => 'XMLHttpRequest',
        ];

        $createResponse = $this->actingAs($requester)
            ->withHeaders($headers)
            ->post(route('tickets.store'), [
                'subject' => 'AJAX ticket',
                'description' => 'Created through AJAX.',
                'category' => 'Perangkat',
                'priority' => 'medium',
                'status' => 'open',
            ]);

        $createResponse->assertCreated()->assertJsonStructure(['message', 'redirect_url']);
        $ticket = Ticket::query()->where('subject', 'AJAX ticket')->firstOrFail();

        $updateResponse = $this->actingAs($requester)
            ->withHeaders($headers)
            ->put(route('tickets.update', $ticket), [
                'subject' => 'AJAX ticket updated',
                'description' => 'Updated through AJAX.',
                'category' => 'Perangkat',
                'priority' => 'high',
                'status' => 'open',
            ]);

        $updateResponse->assertOk()->assertJsonStructure(['message', 'redirect_url']);

        $deleteResponse = $this->actingAs($requester)
            ->withHeaders($headers)
            ->delete(route('tickets.destroy', $ticket));

        $deleteResponse->assertOk()->assertJsonStructure(['message', 'redirect_url']);
        $this->assertModelMissing($ticket);
    }

    public function test_ticket_attachment_can_be_uploaded_and_downloaded_by_the_owner(): void
    {
        Storage::fake('public');
        $requester = User::factory()->user()->create();
        $ticket = $requester->tickets()->create([
            'subject' => 'Device screenshot',
            'description' => 'The attached screenshot shows the issue.',
            'category' => 'Perangkat',
            'priority' => 'medium',
            'status' => 'open',
        ]);

        $this->actingAs($requester)
            ->post(route('tickets.attachments.store', $ticket), [
                'attachment' => UploadedFile::fake()->image('device-error.png'),
            ])
            ->assertRedirect();

        $attachment = $ticket->attachments()->firstOrFail();
        Storage::disk('public')->assertExists($attachment->stored_path);

        $this->actingAs($requester)
            ->get(route('tickets.attachments.download', [$ticket, $attachment]))
            ->assertOk();
    }
}
