<?php

namespace Tests\Feature;

use App\Models\StudioLead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudioLaunchTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_homepage_explains_services_and_has_a_real_inquiry_form(): void
    {
        $this->seed();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('RZA')
            ->assertSee(route('studio.leads.store'), false)
            ->assertSee('شناخت مسئله')
            ->assertSee('تحویل مرحله‌ای');
    }

    public function test_sitemap_and_robots_are_served_by_laravel(): void
    {
        $this->get(route('sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<urlset', false);

        $this->get(route('robots'))
            ->assertOk()
            ->assertSee('Disallow: /admin/')
            ->assertSee(route('sitemap'));
    }

    public function test_public_casebook_does_not_expose_repository_or_source_links(): void
    {
        $this->seed();

        $this->get(route('portfolio.index'))
            ->assertOk()
            ->assertDontSee('github.com')
            ->assertDontSee('View Source');
    }

    public function test_studio_lead_inbox_is_admin_only_and_displays_saved_requests(): void
    {
        $lead = StudioLead::create([
            'brand' => 'Acme Manufacturing',
            'contact' => 'owner@example.test',
            'service' => 0,
            'scope' => 2,
            'brief' => 'A custom operations dashboard.',
        ]);

        $this->get(route('admin.studio-leads.index'))
            ->assertRedirect(route('admin.login'));

        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(route('admin.studio-leads.index'))
            ->assertOk()
            ->assertSee('Acme Manufacturing');

        $this->actingAs($admin)
            ->get(route('admin.studio-leads.show', $lead))
            ->assertOk()
            ->assertSee('owner@example.test');
    }
}
