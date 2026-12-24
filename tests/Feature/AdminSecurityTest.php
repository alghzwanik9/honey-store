<?php

namespace Tests\Feature;

use App\Models\User;
use Filament\Auth\Notifications\ResetPassword;
use Filament\Auth\Pages\PasswordReset\RequestPasswordReset;
use Illuminate\Database\Eloquent\MassAssignmentException;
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
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin')
            ->assertRedirect('/');
    }

    public function test_store_email_without_admin_flag_cannot_access_admin_panel(): void
    {
        $user = User::factory()->create([
            'email' => 'info@riwaa.store',
        ]);

        $this->assertFalse($user->canAccessPanel(filament()->getPanel('admin')));

        $this->actingAs($user)
            ->get('/admin')
            ->assertRedirect('/');
    }

    public function test_is_admin_cannot_be_mass_assigned(): void
    {
        $this->assertNotContains('is_admin', (new User)->getFillable());

        $this->expectException(MassAssignmentException::class);

        User::create([
            'name' => 'Attacker',
            'email' => 'attacker@example.com',
            'password' => 'StrongPass123',
            'is_admin' => true,
        ]);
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
            ->assertSee('/admin/password-reset/request')
            ->assertSee('password-reveal.js')
            ->assertSee('isPasswordRevealed', false);

        $this->assertFileExists(public_path('js/filament/forms/components/text-input/password-reveal.js'));

        $this->get('/admin/password-reset/request')->assertOk();

        $nonAdmin = User::factory()->create();
        $admin = User::factory()->admin()->create();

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

    public function test_security_headers_are_applied_to_responses(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=(self), payment=()')
            ->assertHeader('X-Permitted-Cross-Domain-Policies', 'none');
    }

    public function test_weak_passwords_are_rejected_on_registration(): void
    {
        $this->post('/register', [
            'name' => 'Weak User',
            'email' => 'weak@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors('password');

        $this->assertGuest();
    }

    public function test_livewire_script_route_serves_js_and_nginx_falls_back_to_laravel(): void
    {
        $html = $this->get('/admin/login')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('#src="[^"]*(/livewire-[a-z0-9]+/livewire(?:\.min)?\.js)[^"]*"#i', $html);
        preg_match('#src="[^"]*(/livewire-[a-z0-9]+/livewire(?:\.min)?\.js)[^"]*"#i', $html, $matches);
        $scriptPath = $matches[1] ?? '';
        $this->assertNotSame('', $scriptPath);

        $this->get($scriptPath)->assertOk();

        $nginxConf = file_get_contents(base_path('.docker/nginx.conf'));
        $this->assertIsString($nginxConf);
        $this->assertStringContainsString('try_files $uri /index.php?$query_string;', $nginxConf);
    }

    public function test_admin_panel_supports_configurable_path_and_hides_link_from_non_admins(): void
    {
        $panel = filament()->getPanel('admin');
        $this->assertSame(config('store.admin_path', 'admin'), $panel->getPath());

        $user = User::factory()->create();
        $admin = User::factory()->admin()->create();

        config(['store.admin_path' => 'secret-panel']);

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertDontSee('/secret-panel');

        $this->actingAs($admin)
            ->get('/')
            ->assertOk()
            ->assertSee('/secret-panel');
    }

    public function test_admin_panel_enables_app_and_email_mfa_and_protects_mfa_fields(): void
    {
        $panel = filament()->getPanel('admin');

        $this->assertTrue($panel->hasMultiFactorAuthentication());
        $this->assertTrue($panel->hasProfile());
        $this->assertFalse($panel->isMultiFactorAuthenticationRequired());
        $this->assertCount(2, $panel->getMultiFactorAuthenticationProviders());

        $user = new User;
        $this->assertNotContains('app_authentication_secret', $user->getFillable());
        $this->assertNotContains('app_authentication_recovery_codes', $user->getFillable());
        $this->assertNotContains('has_email_authentication', $user->getFillable());
        $this->assertContains('app_authentication_secret', $user->getHidden());
        $this->assertContains('app_authentication_recovery_codes', $user->getHidden());

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/profile')
            ->assertOk();
    }
}
