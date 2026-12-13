<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->ulid('public_id')->unique();          // در لینک پیگیری سفارش
            $t->string('code')->unique();             // کد کوتاه مثل RZ-7K2M9Q
            $t->string('name');
            $t->string('phone', 20);
            $t->string('email')->nullable();
            $t->unsignedBigInteger('total');
            $t->string('status')->default('pending'); // pending | paid | delivered | canceled
            $t->string('gateway')->default('manual'); // manual | zarinpal
            $t->string('payment_ref')->nullable();    // شماره پیگیری کارت‌به‌کارت یا RefID زرین‌پال
            $t->string('authority')->nullable();
            $t->text('note')->nullable();
            $t->timestamp('paid_at')->nullable();
            $t->timestamps();
        });

        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title');                      // نسخه‌ی ثابت از عنوان در لحظه‌ی خرید
            $t->unsignedBigInteger('price');
            $t->unsignedInteger('qty')->default(1);
            $t->string('download_token', 64)->unique();
            $t->unsignedInteger('downloads')->default(0);
            $t->text('delivery_note')->nullable();    // کد گیفت‌کارت یا توضیح تحویل دستی
            $t->timestamps();
        });

        Schema::create('service_requests', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('contact');                    // موبایل، تلگرام یا ایمیل
            $t->string('service')->nullable();
            $t->string('budget')->nullable();
            $t->text('message');
            $t->string('status')->default('new');     // new | contacted | done | rejected
            $t->text('admin_note')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['service_requests', 'order_items', 'orders'] as $tbl) {
            Schema::dropIfExists($tbl);
        }
    }
};
