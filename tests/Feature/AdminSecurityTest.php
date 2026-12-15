<?php

namespace Tests\Feature;

use App\Models\User;
use Filament\Auth\Notifications\ResetPassword;
use Filament\Auth\Pages\PasswordReset\RequestPasswordReset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\TestCase;

class AdminSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_registration_route_is_disabled(): void
    {
        $this->get('/admin/register')->assertNotFound();
    }

    public function test_non_admin_user_is_redirected_from_admin_panel(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)
            ->get('/admin')
            ->assertRedirect('/');
    }

    public function test_store_email_without_admin_flag_cannot_access_admin_panel(): void
    {
        $user = User::factory()->create([
            'email' => 'info@riwaa.store',
            'is_admin' => false,
        ]);

        $this->assertFalse($user->canAccessPanel(filament()->getPanel('admin')));

        $this->actingAs($user)
            ->get('/admin')
            ->assertRedirect('/');
    }

    public function test_csrf_is_not_disabled_on_admin_or_livewire(): void
    {
        $bootstrap = file_get_contents(base_path('bootstrap/app.php'));

        $this->assertStringNotContainsString("'admin/*'", $bootstrap);
        $this->assertStringNotContainsString("'livewire/*'", $bootstrap);
    }

    public function test_admin_login_includes_password_reset_for_admins_only(): void
    {
        Notification::fake();

        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('/admin/password-reset/request');

        $this->get('/admin/password-reset/request')->assertOk();

        $nonAdmin = User::factory()->create(['is_admin' => false]);
        $admin = User::factory()->create(['is_admin' => true]);

        Livewire::test(RequestPasswordReset::class)
            ->fillForm(['email' => $nonAdmin->email])
            ->call('request')
            ->assertHasNoFormErrors();

        Notification::assertNothingSentTo($nonAdmin);

        Livewire::test(RequestPasswordReset::class)
            ->fillForm(['email' => $admin->email])
            ->call('request')
            ->assertHasNoFormErrors();

        Notification::assertSentTo(
            $admin,
            ResetPassword::class
        );
    }
}
