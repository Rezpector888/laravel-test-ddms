<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class LoginTest extends TestCase
{
    public function test_guest_can_open_login_but_is_redirected_from_dashboard(): void
    {
        $this->withoutVite();

        $this->get(route('login'))->assertOk()->assertSee('Masuk ke DDMS');
        $this->get(route('dashboard'))->assertRedirectToRoute('login');
    }

    public function test_admin_can_access_admin_area_after_logging_in(): void
    {
        $this->withoutVite();

        $this->post(route('login.store'), [
            'email' => 'ADMIN@example.test',
            'password' => 'AdminDemo123!',
        ])->assertRedirectToRoute('dashboard');

        Auth::forgetGuards();

        $this->get(route('dashboard'))->assertOk()->assertSee('Admin Demo')->assertSee('Buka area admin');
        $this->get(route('admin'))->assertOk()->assertSee('Area admin');
    }

    public function test_viewer_cannot_grant_themselves_admin_access(): void
    {
        $this->withoutVite();

        $this->post(route('login.store'), [
            'email' => 'viewer@example.test',
            'password' => 'ViewerDemo123!',
            'role' => 'admin',
        ])->assertRedirectToRoute('dashboard');

        Auth::forgetGuards();

        $this->get(route('dashboard'))->assertOk()->assertSee('Viewer Demo')->assertDontSee('Buka area admin');
        $this->get(route('admin'))->assertForbidden();
    }

    public function test_login_validates_required_fields(): void
    {
        $this->fromRoute('login')->post(route('login.store'))
            ->assertRedirectToRoute('login')
            ->assertSessionHasErrors(['email', 'password']);

        $this->assertGuest();
    }

    public function test_invalid_credentials_are_rejected_and_repeated_failures_are_limited(): void
    {
        $this->freezeTime();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->fromRoute('login')->post(route('login.store'), [
                'email' => 'viewer@example.test',
                'password' => 'salah',
            ])->assertSessionHasErrors(['email' => 'Email atau kata sandi salah.']);
        }

        $this->fromRoute('login')->post(route('login.store'), [
            'email' => 'VIEWER@example.test',
            'password' => 'ViewerDemo123!',
        ])->assertSessionHasErrors(['email' => 'Terlalu banyak percobaan. Coba lagi dalam 60 detik.']);

        $this->assertGuest();
    }

    public function test_demo_accounts_are_disabled_in_production(): void
    {
        $this->app->instance('env', 'production');
        $token = str_repeat('a', 40);

        $this->withSession(['_token' => $token])->fromRoute('login')
            ->post(route('login.store'), [
                '_token' => $token,
                'email' => 'admin@example.test',
                'password' => 'AdminDemo123!',
            ])->assertRedirectToRoute('login')
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi salah.']);

        $this->assertGuest();
    }

    public function test_logout_ends_the_session(): void
    {
        $this->post(route('login.store'), [
            'email' => 'viewer@example.test',
            'password' => 'ViewerDemo123!',
        ])->assertRedirectToRoute('dashboard');

        Auth::forgetGuards();

        $this->post(route('logout'))->assertRedirectToRoute('login');

        Auth::forgetGuards();

        $this->get(route('dashboard'))->assertRedirectToRoute('login');
    }
}
