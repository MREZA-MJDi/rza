<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvitationStudioTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_publish_an_invitation_and_receive_a_shareable_link(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)->post(route('invitations.store'), [
            'event_type' => 'birthday',
            'title' => 'A birthday night',
            'host_name' => 'Alex',
            'event_at' => now()->addDays(10)->format('Y-m-d H:i:s'),
            'venue' => 'Garden Hall',
            'theme' => 'midnight',
        ]);

        $invitation = $user->invitations()->firstOrFail();

        $response->assertRedirect(route('invitations.show', $invitation->slug));
        $this->assertTrue($invitation->is_published);
        $this->get(route('invitations.show', $invitation->slug))->assertOk()->assertSee('A birthday night');
    }

    public function test_guest_can_submit_an_rsvp_to_a_published_invitation(): void
    {
        $user = User::factory()->create();
        $invitation = $user->invitations()->create([
            'slug' => 'party-link-123',
            'event_type' => 'party',
            'title' => 'Saturday party',
            'host_name' => 'Alex',
            'event_at' => now()->addDays(5),
            'theme' => 'ivory',
            'is_published' => true,
        ]);

        $this->post(route('invitations.respond', $invitation->slug), [
            'guest_name' => 'Sam',
            'response' => 'yes',
            'guest_count' => 2,
        ])->assertRedirect();

        $this->assertDatabaseHas('invitation_responses', [
            'invitation_id' => $invitation->id,
            'guest_name' => 'Sam',
            'response' => 'yes',
            'guest_count' => 2,
        ]);
    }

    public function test_unpublished_invitation_is_not_publicly_visible(): void
    {
        $user = User::factory()->create();
        $invitation = $user->invitations()->create([
            'slug' => 'draft-link-123',
            'event_type' => 'gathering',
            'title' => 'Private gathering',
            'host_name' => 'Alex',
            'event_at' => now()->addDays(5),
            'theme' => 'rose',
            'is_published' => false,
        ]);

        $this->get(route('invitations.show', $invitation->slug))->assertNotFound();
    }
}
