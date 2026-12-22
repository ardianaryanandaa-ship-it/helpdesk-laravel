<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_login_page_renders_the_existing_auth_view(): void
    {
        $response = $this->get('/login');

        $response->assertOk()->assertViewIs('backend.auth.index');
    }

    public function test_valid_user_credentials_redirect_to_their_ticket_panel(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('tickets.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_valid_super_admin_credentials_redirect_to_the_admin_dashboard(): void
    {
        $user = User::factory()->superAdmin()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_credentials_return_to_login_with_an_error(): void
    {
        $user = User::factory()->create();

        $response = $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/login')->assertSessionHasErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ]);
        $this->assertGuest();
    }

    public function test_missing_credentials_return_validation_errors(): void
    {
        $response = $this->from('/login')
            ->followingRedirects()
            ->post('/login');

        $response->assertOk()
            ->assertSee('Email wajib diisi.')
            ->assertSee('Password wajib diisi.')
            ->assertSee('aria-invalid="true"', false);
        $this->assertGuest();
    }

    public function test_invalid_email_displays_an_inline_validation_error(): void
    {
        $response = $this->from('/login')
            ->followingRedirects()
            ->post('/login', [
                'email' => 'not-an-email',
                'password' => 'password',
            ]);

        $response->assertOk()
            ->assertSee('Masukkan alamat email yang valid.')
            ->assertSee('aria-invalid="true"', false);
    }

    public function test_dashboard_redirects_guests_to_login(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect(route('login'));
    }

    public function test_backend_session_expires_after_two_minutes_without_activity(): void
    {
        $user = User::factory()->create();
        $lastActivity = now()->subSeconds(121)->timestamp;

        $response = $this->actingAs($user)
            ->withSession(['backend_last_activity' => $lastActivity])
            ->get('/dashboard');

        $response->assertRedirect(route('login'))
            ->assertSessionHas('status', 'Sesi Anda berakhir karena tidak ada aktivitas selama 2 menit. Silakan masuk kembali.');
        $this->assertGuest();
    }

    public function test_backend_session_activity_endpoint_keeps_a_recent_session_active(): void
    {
        $user = User::factory()->create();
        $lastActivity = now()->subSeconds(60)->timestamp;

        $response = $this->actingAs($user)
            ->withSession(['backend_last_activity' => $lastActivity])
            ->postJson(route('session.activity'));

        $response->assertNoContent();
        $this->assertAuthenticatedAs($user);
    }

    public function test_authenticated_user_can_open_the_dashboard(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk()->assertViewIs('backend.layouts.dashboard');
    }

    public function test_authenticated_user_can_update_profile_and_upload_avatar(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->patch(route('users.profile.update'), [
            'name' => 'Updated Profile Name',
            'email' => 'updated-profile@example.com',
            'avatar' => UploadedFile::fake()->image('profile.jpg'),
        ]);

        $response->assertRedirect();
        $this->assertSame('Updated Profile Name', $user->fresh()->name);
        $this->assertSame('updated-profile@example.com', $user->fresh()->email);
        Storage::disk('public')->assertExists($user->fresh()->avatar_path);
    }

    public function test_authenticated_user_can_change_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('old-password'),
        ]);

        $response = $this->actingAs($user)->patch(route('users.password.update'), [
            'current_password' => 'old-password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

        $response->assertRedirect();
        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = User::factory()->create([
            'is_active' => false,
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/login')
            ->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }
}
