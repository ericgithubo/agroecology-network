<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_submit_a_contact_message(): void
    {
        $response = $this->post('/contact-message', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'message' => 'I want to collaborate with your network.',
        ]);

        $response->assertStatus(200)
            ->assertJson(['message' => 'Thank you for your message. We will get back to you soon.']);

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'message' => 'I want to collaborate with your network.',
        ]);
    }

    public function test_admin_can_view_contact_messages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $this->post('/contact-message', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'message' => 'Hello there',
        ]);

        $response = $this->get('/admin/contact-messages');

        $response->assertStatus(200)
            ->assertSee('John Doe')
            ->assertSee('john@example.com');
    }
}
