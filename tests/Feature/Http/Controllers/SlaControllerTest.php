<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Priority;
use App\Models\Sla;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SlaControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_is_redirected_to_login_from_sla_list(): void
    {
        $this->get(route('slas.index'))->assertRedirect(route('login'));
    }

    public function test_super_admin_can_view_and_update_priority_sla_targets(): void
    {
        $priority = Priority::factory()->create([
            'code' => 'urgent',
            'name' => 'Mendesak',
        ]);
        $this->actingAs(User::factory()->superAdmin()->create());

        $this->get(route('slas.index'))
            ->assertOk()
            ->assertViewIs('backend.slas.index')
            ->assertSee('Mendesak')
            ->assertSee('Belum diatur')
            ->assertSee(route('slas.update', $priority), false);

        $this->put(route('slas.update', $priority), [
            'response_time_minutes' => '15 menit',
            'resolution_time_minutes' => '2 jam',
        ])->assertRedirect(route('slas.index'))
            ->assertSessionHas('status', 'SLA untuk prioritas Mendesak berhasil diperbarui.');

        $this->get(route('slas.index'))
            ->assertOk()
            ->assertSee('15 menit')
            ->assertSee('120 menit');

        $this->put(route('slas.update', $priority), [
            'response_time_minutes' => '45',
            'resolution_time_minutes' => '1 hari',
        ])->assertRedirect(route('slas.index'));

        $this->assertDatabaseHas('slas', [
            'priority_id' => $priority->id,
            'response_time_minutes' => 45,
            'resolution_time_minutes' => 1440,
        ]);
        $this->assertDatabaseCount('slas', 1);
        $sla = Sla::query()->where('priority_id', $priority->id)->firstOrFail();

        $this->assertSame($priority->id, $sla->priority->id);
        $this->assertSame($sla->id, $priority->fresh()->sla->id);

        $ticket = Ticket::factory()->create(['priority' => $priority->code]);
        $ticket = Ticket::query()
            ->with('priorityMaster.sla')
            ->findOrFail($ticket->id);

        $this->assertSame(45, $ticket->priorityMaster->sla->response_time_minutes);
    }

    public function test_sla_targets_must_be_positive_minutes(): void
    {
        $priority = Priority::factory()->create(['code' => 'urgent']);
        $this->actingAs(User::factory()->superAdmin()->create());

        $this->from(route('slas.index'))
            ->put(route('slas.update', $priority), [
                'response_time_minutes' => '0 menit',
                'resolution_time_minutes' => 'teks bebas',
            ])
            ->assertRedirect(route('slas.index'))
            ->assertSessionHasErrors([
                'response_time_minutes' => 'Format target waktu respons tidak valid. Contoh: 15 menit, 2 jam, atau 1 hari.',
                'resolution_time_minutes' => 'Format target waktu penyelesaian tidak valid. Contoh: 15 menit, 2 jam, atau 1 hari.',
            ]);

        $this->assertDatabaseMissing('slas', ['priority_id' => $priority->id]);
    }

    public function test_user_cannot_manage_sla_targets(): void
    {
        $priority = Priority::factory()->create(['code' => 'urgent']);
        $this->actingAs(User::factory()->user()->create());

        $this->get(route('slas.index'))->assertForbidden();
        $this->put(route('slas.update', $priority), [
            'response_time_minutes' => '30 menit',
            'resolution_time_minutes' => '2 jam',
        ])->assertForbidden();
    }
}
