<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudioTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_then_payment_unlocks_download(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('products/pack.zip', 'data');
        $p = Product::create(['title' => 'پک تست', 'type' => 'tool', 'price' => 1000, 'delivery' => 'file', 'file_path' => 'products/pack.zip']);

        $this->post(route('cart.add', $p))->assertRedirect(route('cart.show'));
        $this->post(route('checkout.store'), ['name' => 'علی', 'phone' => '09123456789'])
            ->assertRedirect(route('orders.show', Order::firstOrFail()));

        $order = Order::firstOrFail();
        $item = $order->items()->firstOrFail();
        $this->assertSame('pending', $order->status);

        // قبل از پرداخت دانلود ممنوع است
        $this->get(route('download', $item->download_token))->assertForbidden();

        $order->markPaid('REF-1');
        $this->get(route('download', $item->download_token))->assertOk();
        $this->assertSame(1, $item->fresh()->downloads);
    }

    public function test_invalid_phone_is_rejected(): void
    {
        $p = Product::create(['title' => 'x', 'type' => 'tool', 'price' => 1, 'delivery' => 'manual']);
        $this->post(route('cart.add', $p));
        $this->post(route('checkout.store'), ['name' => 'علی', 'phone' => '123'])->assertSessionHasErrors('phone');
        $this->assertSame(0, Order::count());
    }

    public function test_out_of_stock_product_cannot_be_added(): void
    {
        $p = Product::create(['title' => 'تمام‌شده', 'type' => 'giftcard', 'price' => 1, 'delivery' => 'manual', 'stock' => 0]);
        $this->post(route('cart.add', $p))->assertNotFound();
    }

    public function test_admin_area_requires_admin(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));

        $user = User::factory()->create();
        $this->actingAs($user)->get('/admin')->assertRedirect(route('admin.login'));

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_admin_can_create_product_through_generic_crud(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->post(route('admin.resource.store', 'products'), [
            'title' => 'محصول جدید', 'type' => 'tool', 'delivery' => 'manual', 'price' => 5000,
            'is_active' => '1', 'stock' => '', 'sort' => '',
        ])->assertRedirect(route('admin.resource.index', 'products'));

        $p = Product::firstOrFail();
        $this->assertNull($p->stock);
        $this->assertSame(0, $p->sort);
        $this->assertSame('محصول-جدید', $p->slug);
    }

    public function test_request_form_stores_and_honeypot_blocks_bots(): void
    {
        $data = ['name' => 'سارا', 'contact' => '09120000000', 'message' => 'یک فروشگاه آنلاین می‌خواهم.'];
        $this->post(route('request.store'), $data)->assertSessionHas('ok');
        $this->assertSame(1, ServiceRequest::count());

        $this->post(route('request.store'), $data + ['website' => 'spam']);
        $this->assertSame(1, ServiceRequest::count());
    }

    public function test_public_pages_render(): void
    {
        $this->seed();
        foreach (['/', '/solutions', '/shop', '/academy', '/tricks', '/cart'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/portfolio')->assertStatus(301)->assertRedirect('/shop');
        $this->get('/workshop')->assertStatus(301)->assertRedirect('/#services');
        $this->get('/post-office')->assertStatus(301)->assertRedirect('/#contact');
    }

    public function test_old_projects_urls_redirect_to_the_library(): void
    {
        $this->get('/projects')->assertStatus(301)->assertRedirect('/solutions');
    }
}
