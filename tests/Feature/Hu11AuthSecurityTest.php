<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Hu11AuthSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_on_all_admin_routes(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get('/admin/news')->assertRedirect(route('login'));
        $this->get('/admin/playoffs')->assertRedirect(route('login'));
        $this->get('/admin/matches')->assertRedirect(route('login'));
        $this->get('/admin/usuarios')->assertRedirect(route('login'));
    }

    public function test_public_registration_creates_regular_user_and_blocks_admin_panel(): void
    {
        $response = $this->post('/register', [
            'name' => 'Juan Perez',
            'email' => 'juan@aficionado.pe',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('home'));

        $user = User::where('email', 'juan@aficionado.pe')->firstOrFail();
        $this->assertSame(User::ROLE_USER, $user->role);

        $this->actingAs($user)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_can_login_and_access_full_admin_panel(): void
    {
        $admin = User::create([
            'name' => 'Admin Principal',
            'email' => 'admin@liga.pe',
            'password' => 'Admin1234!',
            'role' => User::ROLE_ADMIN,
        ]);

        $this->post('/login', [
            'email' => 'admin@liga.pe',
            'password' => 'Admin1234!',
        ])->assertRedirect(route('admin.dashboard'));

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/usuarios')->assertOk();
        $this->actingAs($admin)->get('/admin/news')->assertOk();
    }

    public function test_planillero_can_access_matches_but_cannot_manage_users_or_news(): void
    {
        $planillero = User::create([
            'name' => 'Planillero Mesa',
            'email' => 'mesa@liga.pe',
            'password' => 'Mesa1234!',
            'role' => User::ROLE_PLANILLERO,
        ]);

        $this->actingAs($planillero)->get('/admin')->assertOk();
        $this->actingAs($planillero)->get('/admin/matches')->assertOk();
        $this->actingAs($planillero)->get('/admin/usuarios')->assertForbidden();
        $this->actingAs($planillero)->get('/admin/news')->assertForbidden();
    }
}
