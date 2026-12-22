<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Priority;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PriorityControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_is_redirected_to_login_from_priority_list(): void
    {
        $this->get(route('priorities.index'))->assertRedirect(route('login'));
    }

    public function test_super_admin_can_view_create_and_update_priorities(): void
    {
        $user = User::factory()->superAdmin()->create();
        $priority = Priority::factory()->create([
            'code' => 'urgent',
            'name' => 'Mendesak',
        ]);

        $this->actingAs($user)
            ->get(route('priorities.index'))
            ->assertOk()
            ->assertSee('id="priorityTable"', false)
            ->assertSeeInOrder(['Urutan', 'Kode', 'Nama Prioritas', 'Jumlah Tiket', 'Aksi'])
            ->assertSee('Mendesak')
            ->assertDontSee('Target Waktu Respons')
            ->assertSee(route('priorities.store'), false);

        $this->put(route('priorities.update', $priority), [
            'name' => 'Sangat Mendesak',
            'sort_order' => 4,
        ])->assertRedirect(route('priorities.index'))
            ->assertSessionHas('status', 'Prioritas berhasil diperbarui.');

        $this->assertDatabaseHas('priorities', [
            'id' => $priority->id,
            'code' => 'urgent',
            'name' => 'Sangat Mendesak',
            'sort_order' => 4,
        ]);
    }

    public function test_super_admin_can_create_a_priority_and_ticket_forms_use_it(): void
    {
        $user = User::factory()->superAdmin()->create();
        $this->actingAs($user);

        $this->post(route('priorities.store'), [
            'code' => 'critical',
            'name' => 'Kritis',
            'sort_order' => 4,
        ])->assertRedirect(route('priorities.index'))
            ->assertSessionHas('status', 'Prioritas berhasil ditambahkan.');

        $this->assertDatabaseHas('priorities', [
            'code' => 'critical',
            'name' => 'Kritis',
            'sort_order' => 4,
        ]);

        $this->get(route('tickets.index'))
            ->assertOk()
            ->assertSee('option value="critical">Kritis', false);

        $this->post(route('tickets.store'), [
            'subject' => 'Ticket with a custom priority',
            'description' => 'The priority is configured in the master list.',
            'category' => 'Jaringan',
            'priority' => 'critical',
            'status' => 'open',
        ])->assertRedirect();

        $this->assertDatabaseHas('tickets', [
            'subject' => 'Ticket with a custom priority',
            'priority' => 'critical',
            'status' => 'open',
        ]);
    }

    public function test_priority_code_and_name_must_be_unique(): void
    {
        $this->actingAs(User::factory()->superAdmin()->create());

        $this->from(route('priorities.index'))
            ->post(route('priorities.store'), [
                'code' => 'low',
                'name' => 'Urgent',
                'sort_order' => 4,
            ])
            ->assertRedirect(route('priorities.index'))
            ->assertSessionHasErrors('code');

        $this->from(route('priorities.index'))
            ->post(route('priorities.store'), [
                'code' => 'urgent',
                'name' => 'Rendah',
                'sort_order' => 4,
            ])
            ->assertRedirect(route('priorities.index'))
            ->assertSessionHasErrors('name');
    }

    public function test_priority_cannot_be_deleted_when_reserved_or_used_by_a_ticket(): void
    {
        $priority = Priority::factory()->create([
            'code' => 'critical',
            'name' => 'Kritis',
        ]);
        User::factory()->create()->tickets()->create([
            'subject' => 'Priority is in use',
            'description' => 'Ticket using a custom priority.',
            'category' => 'Jaringan',
            'priority' => $priority->code,
            'status' => 'open',
        ]);
        $this->actingAs(User::factory()->superAdmin()->create());

        $this->delete(route('priorities.destroy', Priority::query()->where('code', 'medium')->firstOrFail()))
            ->assertRedirect()
            ->assertSessionHasErrors('priority');

        $this->delete(route('priorities.destroy', $priority))
            ->assertRedirect()
            ->assertSessionHasErrors('priority');

        $this->assertModelExists($priority);
    }

    public function test_user_cannot_manage_priorities(): void
    {
        $this->actingAs(User::factory()->user()->create())
            ->get(route('priorities.index'))
            ->assertForbidden();
    }
}
