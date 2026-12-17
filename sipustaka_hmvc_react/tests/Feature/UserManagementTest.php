<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_module_pages()
    {
        $this->get('/buku')->assertRedirect(route('login'));
        $this->get('/peminjaman')->assertRedirect(route('login'));
        $this->get('/admin/users')->assertRedirect(route('login'));
    }

    public function test_registered_user_always_gets_the_user_role()
    {
        $this->post('/register', [
            'name' => 'Anggota Baru',
            'email' => 'anggota@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'admin',
        ]);

        $this->assertFalse(User::where('email', 'anggota@example.com')->first()->isAdmin());
    }

    public function test_user_cannot_open_the_user_management_page()
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin/users')
            ->assertForbidden();
    }

    public function test_admin_can_see_the_user_list_rendered_by_the_module_page()
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get('/admin/users')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('UserManagement::index', false)
                ->has('users.data', 1));
    }

    public function test_admin_can_create_a_user()
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post('/admin/users', [
                'name' => 'User Baru',
                'email' => 'baru@example.com',
                'role' => 'user',
                'password' => 'password',
                'password_confirmation' => 'password',
            ])
            ->assertRedirect('/admin/users')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', ['email' => 'baru@example.com', 'role' => 'user']);
    }

    public function test_admin_cannot_demote_or_delete_their_own_account()
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put("/admin/users/{$admin->id}", [
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => 'user',
            ])
            ->assertSessionHasErrors('role');

        $this->actingAs($admin)
            ->delete("/admin/users/{$admin->id}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id, 'role' => 'admin']);
    }
}
