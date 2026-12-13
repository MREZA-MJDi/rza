<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_page_renders_from_database(): void
    {
        $this->seed();
        $res = $this->get(route('portfolio.index'))->assertOk()->assertSee('OUR FEATURED WORKS')->assertSee('Laravel');

        $payload = $res->viewData('payload');
        $this->assertCount(10, $payload['projects']);
        $this->assertSame(['Web Development', 'Mobile Apps', 'UI/UX Design', 'Video Production', 'Digital Marketing'], $payload['cats']);
        $this->assertCount(4, array_filter($payload['projects'], fn ($p) => $p['f']));
    }

    public function test_unpublished_projects_are_hidden(): void
    {
        $this->seed();
        Project::where('title', 'Pay Wallet')->update(['is_published' => false]);
        $titles = collect($this->get(route('portfolio.index'))->viewData('payload')['projects'])->pluck('t');
        $this->assertFalse($titles->contains('Pay Wallet'));
    }

    public function test_project_page(): void
    {
        $this->seed();
        $p = Project::where('title', 'Sila Gallery')->firstOrFail();
        $this->get(route('portfolio.show', $p))->assertOk()->assertSee('Sila Gallery');
        $p->update(['is_published' => false]);
        $this->get(route('portfolio.show', $p))->assertNotFound();
    }

    public function test_admin_controls_texts_counts_and_sections(): void
    {
        $this->seed();
        $values = Setting::map();
        $values['hero_title'] = 'Hello Studio';
        $values['featured_count'] = 2;
        $values['view_mode'] = 'page';
        $values['sort_mode'] = 'newest';
        $values['show_cta'] = '0';
        $values['show_process'] = '0';
        $values['enable_filter'] = '1';
        $values['social_github'] = 'https://github.com/rza';

        $this->actingAs($this->admin())->post(route('admin.portfolio.update'), $values)->assertSessionHas('ok');

        $res = $this->get(route('portfolio.index'))->assertOk();
        $res->assertSee('Hello Studio')->assertSee('https://github.com/rza');
        $res->assertDontSee('Start Your Project?')->assertDontSee('OUR PROCESS');
        $res->assertSee('OUR TECHNOLOGIES');

        $cfg = $res->viewData('payload')['cfg'];
        $this->assertSame(2, $cfg['featuredCount']);
        $this->assertSame('page', $cfg['viewMode']);
        // جدیدترین اول: آخرین پروژه‌ی ساخته‌شده اولِ لیست است
        $this->assertSame('Growth Campaign', $res->viewData('payload')['projects'][0]['t']);
    }

    public function test_settings_validation_rejects_bad_values(): void
    {
        $values = Setting::map();
        $values['featured_count'] = 99;
        $values['view_mode'] = 'nope';
        $this->actingAs($this->admin())->post(route('admin.portfolio.update'), $values)
            ->assertSessionHasErrors(['featured_count', 'view_mode']);
    }

    public function test_settings_page_requires_admin(): void
    {
        $this->get(route('admin.portfolio.edit'))->assertRedirect(route('admin.login'));
        $this->actingAs($this->admin())->get(route('admin.portfolio.edit'))->assertOk()->assertSee('کنترل صفحه‌ی نمونه‌کار');
    }

    public function test_gallery_upload_and_delete(): void
    {
        Storage::fake('public');
        $project = Project::create(['title' => 'Gallery Test']);
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.projects.gallery.store', $project->id), [
            'images' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')],
        ])->assertSessionHas('ok');

        $this->assertSame(2, $project->images()->count());
        $img = $project->images()->first();
        Storage::disk('public')->assertExists($img->path);

        $this->delete(route('admin.gallery.destroy', $img->id))->assertSessionHas('ok');
        $this->assertSame(1, $project->images()->count());
        Storage::disk('public')->assertMissing($img->path);
    }

    public function test_project_crud_with_category(): void
    {
        $this->seed();
        $catId = \App\Models\ProjectCategory::where('name', 'UI/UX Design')->value('id');
        $this->actingAs($this->admin())->post(route('admin.resource.store', 'projects'), [
            'title' => 'پروژه‌ی تازه', 'category_id' => $catId, 'badge' => 'Design', 'status' => 'live',
            'is_featured' => '1', 'is_published' => '1', 'sort' => '', 'demo_url' => 'https://example.com',
        ])->assertRedirect(route('admin.resource.index', 'projects'));

        $p = Project::where('title', 'پروژه‌ی تازه')->firstOrFail();
        $this->assertSame($catId, $p->category_id);
        $this->assertTrue($p->is_featured);
    }
}
