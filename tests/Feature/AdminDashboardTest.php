<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_login_and_view_dashboard(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@ruralagronet.org',
            'password' => bcrypt('Admin123!'),
        ]);

        $response = $this->post('/admin/login', [
            'email' => 'admin@ruralagronet.org',
            'password' => 'Admin123!',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs(User::where('email', 'admin@ruralagronet.org')->first());
    }

    public function test_admin_can_create_a_post_from_dashboard(): void
    {
        $user = User::create([
            'name' => 'Admin User',
            'email' => 'admin@ruralagronet.org',
            'password' => bcrypt('Admin123!'),
        ]);

        $this->actingAs($user);

        $response = $this->post('/admin/posts', [
            'title' => 'New agroecology update',
            'body' => 'A new community training post for the website.',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertDatabaseHas('posts', [
            'title' => 'New agroecology update',
            'body' => 'A new community training post for the website.',
            'user_id' => $user->id,
        ]);
    }
}
