<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CasebookContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_casebook_contact_form_creates_a_service_request(): void
    {
        $this->postJson(route('request.store'), [
            'name' => 'Casebook Visitor',
            'contact' => 'visitor@example.com',
            'service' => 'Web development',
            'message' => 'I need a new website for my business.',
        ])
            ->assertCreated()
            ->assertJsonStructure(['message', 'request_id']);

        $this->assertDatabaseHas('service_requests', [
            'name' => 'Casebook Visitor',
            'contact' => 'visitor@example.com',
            'service' => 'Web development',
        ]);
    }

    public function test_casebook_contact_form_validates_the_project_brief(): void
    {
        $this->postJson(route('request.store'), [
            'name' => 'Casebook Visitor',
            'contact' => 'visitor@example.com',
            'service' => 'Web development',
            'message' => 'short',
        ])->assertUnprocessable()->assertJsonValidationErrors(['message']);

        $this->assertDatabaseCount('service_requests', 0);
    }
}
