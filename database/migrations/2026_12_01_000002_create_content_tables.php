<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('summary', 400)->nullable();
            $t->longText('body')->nullable();
            $t->string('cover')->nullable();
            $t->string('tech')->nullable();          // مثال: Laravel, Livewire, MySQL
            $t->string('url')->nullable();
            $t->string('status')->default('live');   // live | dev | archived
            $t->boolean('is_featured')->default(false);
            $t->boolean('is_published')->default(true);
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('type')->default('tool');     // tool | giftcard | projectpack | source
            $t->string('subtitle')->nullable();
            $t->longText('description')->nullable();
            $t->string('cover')->nullable();
            $t->unsignedBigInteger('price');         // تومان
            $t->unsignedBigInteger('old_price')->nullable();
            $t->string('delivery')->default('file'); // file | manual
            $t->string('file_path')->nullable();     // روی دیسک خصوصی (storage/app/private)
            $t->integer('stock')->nullable();        // null = نامحدود
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('courses', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('summary', 400)->nullable();
            $t->longText('body')->nullable();
            $t->string('cover')->nullable();
            $t->boolean('is_free')->default(true);
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete(); // محصول مرتبط برای دوره‌ی پولی
            $t->boolean('is_published')->default(true);
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('lessons', function (Blueprint $t) {
            $t->id();
            $t->foreignId('course_id')->constrained()->cascadeOnDelete();
            $t->string('title');
            $t->string('slug');
            $t->longText('content')->nullable();
            $t->string('video_url')->nullable();
            $t->boolean('is_preview')->default(false); // در دوره‌ی پولی هم باز باشد
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
            $t->unique(['course_id', 'slug']);
        });

        Schema::create('posts', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('kind')->default('trick');    // trick | article
            $t->string('excerpt', 400)->nullable();
            $t->longText('body')->nullable();
            $t->string('cover')->nullable();
            $t->boolean('is_published')->default(true);
            $t->timestamp('published_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['posts', 'lessons', 'courses', 'products', 'projects'] as $tbl) {
            Schema::dropIfExists($tbl);
        }
    }
};
