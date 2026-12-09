<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminMilestone2Test extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login()
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/admin/login');
    }

    public function test_admin_can_login_with_valid_credentials()
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->post('/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_can_access_dashboard_and_crud_sections()
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $this->get('/admin')->assertStatus(200);
        $this->get('/admin/profile')->assertStatus(200);
        $this->get('/admin/experiences')->assertStatus(200);
        $this->get('/admin/educations')->assertStatus(200);
        $this->get('/admin/skills')->assertStatus(200);
    }
}
