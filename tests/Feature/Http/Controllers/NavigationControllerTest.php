<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class NavigationControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_backend_navigation_destinations_render_for_super_admins(): void
    {
        $user = User::factory()->superAdmin()->create();
        $this->actingAs($user);

        $dashboard = $this->get(route('dashboard'));

        $dashboard->assertOk()
            ->assertViewIs('backend.layouts.dashboard')
            ->assertSee(route('tickets.index'))
            ->assertSee(route('categories.index'))
            ->assertSee(route('priorities.index'))
            ->assertSee(route('slas.index'))
            ->assertSee(route('ticket-statuses.index'))
            ->assertSee(route('agents.index'))
            ->assertSee(route('permissions.index'))
            ->assertSee(route('users.index'))
            ->assertSee(route('reports.index'))
            ->assertSee(route('tickets.index', ['show_modal' => 'createTicketModal']));

        $navigationHtml = $dashboard->getContent();
        $administratorMenuPosition = strpos($navigationHtml, '<span class="menu-title">Administrator</span>');
        $agentsLinkPosition = strpos($navigationHtml, route('agents.index'));
        $permissionsLinkPosition = strpos($navigationHtml, route('permissions.index'));
        $reportsLinkPosition = strpos($navigationHtml, route('reports.index'));

        $this->assertIsInt($administratorMenuPosition);
        $this->assertIsInt($agentsLinkPosition);
        $this->assertIsInt($permissionsLinkPosition);
        $this->assertIsInt($reportsLinkPosition);
        $this->assertTrue($administratorMenuPosition < $agentsLinkPosition);
        $this->assertTrue($agentsLinkPosition < $permissionsLinkPosition);
        $this->assertTrue($permissionsLinkPosition < $reportsLinkPosition);
        $dashboard->assertSee('Hak Akses / Role Permission');

        foreach ([
            ['route' => 'tickets.index', 'view' => 'backend.tickets.index'],
            ['route' => 'tickets.create', 'view' => 'backend.tickets.create'],
            ['route' => 'categories.index', 'view' => 'backend.categories.index'],
            ['route' => 'priorities.index', 'view' => 'backend.priorities.index'],
            ['route' => 'slas.index', 'view' => 'backend.slas.index'],
            ['route' => 'ticket-statuses.index', 'view' => 'backend.ticket-statuses.index'],
            ['route' => 'agents.index', 'view' => 'backend.agents.index'],
            ['route' => 'users.index', 'view' => 'backend.users.index'],
            ['route' => 'reports.index', 'view' => 'backend.reports.index'],
        ] as $destination) {
            $this->get(route($destination['route']))
                ->assertOk()
                ->assertViewIs($destination['view']);
        }
    }

    public function test_logout_invalidates_the_authenticated_session(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_only_super_admin_can_access_management_and_report_pages(): void
    {
        foreach ([User::factory()->create(), User::factory()->technician()->create()] as $user) {
            $this->actingAs($user);

            $this->get(route('categories.index'))->assertForbidden();
            $this->get(route('priorities.index'))->assertForbidden();
            $this->get(route('slas.index'))->assertForbidden();
            $this->get(route('ticket-statuses.index'))->assertForbidden();
            $this->get(route('agents.index'))->assertForbidden();
            $this->get(route('reports.index'))->assertForbidden();
            $this->get(route('dashboard'))
                ->assertOk()
                ->assertDontSee(route('agents.index'))
                ->assertDontSee(route('permissions.index'));
        }
    }

    public function test_user_visiting_a_restricted_url_sees_the_forbidden_page(): void
    {
        $user = User::factory()->user()->create();

        $response = $this->actingAs($user)->get('/agents');

        $response->assertForbidden()
            ->assertSee('403')
            ->assertSee('Akses Ditolak')
            ->assertSee('Anda tidak memiliki izin untuk membuka halaman ini.');
    }

    public function test_super_admin_dashboard_counts_tickets_across_all_users(): void
    {
        $user = User::factory()->superAdmin()->create();
        $otherUser = User::factory()->create();
        $user->tickets()->create([
            'subject' => 'Open issue',
            'description' => 'Needs attention.',
            'category' => 'Jaringan',
            'priority' => 'medium',
            'status' => 'open',
        ]);
        $user->tickets()->create([
            'subject' => 'Resolved issue',
            'description' => 'Already resolved.',
            'category' => 'Akun & Akses',
            'priority' => 'low',
            'status' => 'resolved',
        ]);
        $otherUser->tickets()->create([
            'subject' => 'Another users issue',
            'description' => 'Belongs to a different user.',
            'category' => 'Perangkat',
            'priority' => 'high',
            'status' => 'in_progress',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk()
            ->assertViewHas('counts', fn (array $counts): bool => $counts === [
                'total' => 3,
                'open' => 1,
                'in_progress' => 1,
                'resolved' => 1,
            ])
            ->assertSee('Open issue')
            ->assertSee('Resolved issue')
            ->assertSee('Another users issue');
    }

    public function test_super_admin_report_counts_include_tickets_across_all_users(): void
    {
        $user = User::factory()->superAdmin()->create();
        $otherUser = User::factory()->create();
        $user->tickets()->create([
            'subject' => 'One account ticket',
            'description' => 'Account help requested.',
            'category' => 'Akun & Akses',
            'priority' => 'medium',
            'status' => 'open',
        ]);
        $user->tickets()->create([
            'subject' => 'Another account ticket',
            'description' => 'More account help requested.',
            'category' => 'Akun & Akses',
            'priority' => 'low',
            'status' => 'in_progress',
        ]);
        $otherUser->tickets()->create([
            'subject' => 'Other users ticket',
            'description' => 'This ticket is private.',
            'category' => 'Jaringan',
            'priority' => 'high',
            'status' => 'resolved',
        ]);

        $response = $this->actingAs($user)->get(route('reports.index'));

        $response->assertOk()
            ->assertSee('Cetak Laporan')
            ->assertSee('printReportArea', false)
            ->assertSee('Rata-rata Penyelesaian')
            ->assertSee('Kinerja Teknisi')
            ->assertViewHas('statusCounts', fn (array $counts): bool => $counts === [
                'open' => 1,
                'in_progress' => 1,
                'resolved' => 1,
            ])
            ->assertViewHas('categoryCounts', fn ($counts): bool => $counts->toArray() === [
                'Akun & Akses' => 2,
                'Jaringan' => 1,
            ]);
    }

    public function test_user_page_displays_only_the_authenticated_users_account(): void
    {
        $user = User::factory()->create(['name' => 'Current User']);
        $otherUser = User::factory()->create(['name' => 'Other Private User']);

        $response = $this->actingAs($user)->get(route('users.index'));

        $response->assertOk()
            ->assertSee('Current User')
            ->assertSee($user->email)
            ->assertDontSee('Other Private User')
            ->assertDontSee($otherUser->email);
    }

    public function test_user_dashboard_and_profile_only_show_owned_tickets(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $user->tickets()->create([
            'subject' => 'My private dashboard ticket',
            'description' => 'Owned by this user.',
            'category' => 'Jaringan',
            'priority' => 'medium',
            'status' => 'open',
        ]);
        $otherUser->tickets()->create([
            'subject' => 'Another private dashboard ticket',
            'description' => 'Owned by a different user.',
            'category' => 'Jaringan',
            'priority' => 'medium',
            'status' => 'open',
        ]);

        $dashboard = $this->actingAs($user)->get(route('dashboard'));
        $profile = $this->get(route('users.index'));

        $dashboard->assertOk()
            ->assertSee('My private dashboard ticket')
            ->assertDontSee('Another private dashboard ticket');
        $profile->assertOk()
            ->assertSee('My private dashboard ticket')
            ->assertDontSee('Another private dashboard ticket');
    }
}
