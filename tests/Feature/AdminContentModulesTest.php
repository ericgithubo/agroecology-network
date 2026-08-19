<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminContentModulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_all_content_module_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $this->get(route('admin.resources.index'))
            ->assertOk()
            ->assertSee('No resources have been added yet.');
        $this->get(route('admin.gallery.index'))
            ->assertOk()
            ->assertSee('No gallery items uploaded yet.');
        $this->get(route('admin.events.index'))
            ->assertOk()
            ->assertSee('No events have been created yet.');
        $this->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee($user->email);
        $this->get(route('admin.settings.index'))
            ->assertOk()
            ->assertSee('General website configuration');
    }

    public function test_admin_can_create_a_resource_item(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = $this->post('/admin/resources', [
            'title' => 'Agroecology starter guide',
            'description' => 'A practical guide for community farms.',
            'link' => 'https://example.org/guide',
            'category' => 'Training',
        ]);

        $response->assertRedirect('/admin/resources');
        $this->assertDatabaseHas('resource_items', [
            'title' => 'Agroecology starter guide',
            'category' => 'Training',
        ]);
    }

    public function test_admin_can_create_an_event_item(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = $this->post('/admin/events', [
            'title' => 'Community Soil Workshop',
            'description' => 'Hands-on soil restoration training.',
            'event_date' => '2026-09-15',
            'location' => 'Kotido',
        ]);

        $response->assertRedirect('/admin/events');
        $this->assertDatabaseHas('event_items', [
            'title' => 'Community Soil Workshop',
            'location' => 'Kotido',
        ]);
    }

    public function test_admin_can_update_and_delete_content_items(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $resource = \App\Models\ResourceItem::create([
            'title' => 'Old resource',
            'category' => 'General',
        ]);
        $galleryItem = \App\Models\GalleryItem::create([
            'title' => 'Old gallery item',
            'image_url' => 'https://example.org/old.jpg',
        ]);
        $event = \App\Models\EventItem::create([
            'title' => 'Old event',
            'event_date' => '2026-09-15',
        ]);

        $this->put(route('admin.resources.update', $resource), [
            'title' => 'Updated resource',
            'category' => 'Training',
        ])->assertRedirect(route('admin.resources.index'));

        $this->put(route('admin.gallery.update', $galleryItem), [
            'title' => 'Updated gallery item',
            'image_url' => 'https://example.org/new.jpg',
        ])->assertRedirect(route('admin.gallery.index'));

        $this->put(route('admin.events.update', $event), [
            'title' => 'Updated event',
            'event_date' => '2026-10-01',
            'location' => 'Gulu',
        ])->assertRedirect(route('admin.events.index'));

        $this->assertDatabaseHas('resource_items', ['title' => 'Updated resource']);
        $this->assertDatabaseHas('gallery_items', ['title' => 'Updated gallery item']);
        $this->assertDatabaseHas('event_items', ['title' => 'Updated event', 'location' => 'Gulu']);

        $this->delete(route('admin.resources.destroy', $resource));
        $this->delete(route('admin.gallery.destroy', $galleryItem));
        $this->delete(route('admin.events.destroy', $event));

        $this->assertDatabaseMissing('resource_items', ['id' => $resource->id]);
        $this->assertDatabaseMissing('gallery_items', ['id' => $galleryItem->id]);
        $this->assertDatabaseMissing('event_items', ['id' => $event->id]);
    }

    public function test_admin_can_manage_users_and_save_settings(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $this->post(route('admin.users.store'), [
            'name' => 'Content Editor',
            'email' => 'editor@example.org',
            'password' => 'Password123!',
        ])->assertRedirect(route('admin.users.index'));

        $editor = User::where('email', 'editor@example.org')->firstOrFail();

        $this->put(route('admin.users.update', $editor), [
            'name' => 'Senior Content Editor',
            'email' => 'senior-editor@example.org',
        ])->assertRedirect(route('admin.users.index'));

        $this->post(route('admin.settings.update'), [
            'site_name' => 'Updated Agroecology Network',
            'support_email' => 'support@example.org',
            'footer_text' => 'Updated footer text.',
        ])->assertRedirect(route('admin.settings.index'));

        $this->assertDatabaseHas('users', [
            'id' => $editor->id,
            'name' => 'Senior Content Editor',
            'email' => 'senior-editor@example.org',
        ]);
        $this->assertDatabaseHas('site_settings', [
            'key' => 'site_name',
            'value' => 'Updated Agroecology Network',
        ]);

        $this->delete(route('admin.users.destroy', $editor))
            ->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $editor->id]);
    }
}
