<?php

namespace Tests\Feature;

use App\Jobs\SendStudioLeadNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class StudioLeadTest extends TestCase
{
    use RefreshDatabase;

    private array $payload = ['brand' => 'Acme', 'contact' => 'a@example.com', 'service' => '0', 'scope' => '1'];

    public function test_it_stores_a_lead(): void
    {
        Queue::fake();

        $this->postJson(route('studio.leads.store'), $this->payload)
            ->assertCreated()
            ->assertJsonStructure(['data' => ['reference'], 'message']);

        $this->assertDatabaseHas('studio_leads', ['brand' => 'Acme', 'service' => 0]);
        Queue::assertPushed(SendStudioLeadNotification::class);
    }

    public function test_it_rejects_invalid_and_bot_input(): void
    {
        $this->postJson(route('studio.leads.store'), ['service' => '99', 'website' => 'spam'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['brand', 'contact', 'service', 'website']);

        $this->assertDatabaseCount('studio_leads', 0);
    }
}
