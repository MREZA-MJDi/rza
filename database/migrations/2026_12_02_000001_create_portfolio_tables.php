<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('project_categories', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::table('projects', function (Blueprint $t) {
            $t->foreignId('category_id')->nullable()->after('id')->constrained('project_categories')->nullOnDelete();
            $t->string('badge')->nullable();       // برچسب روی کارت: LMS Platform، E-Commerce ...
            $t->string('client')->nullable();
            $t->string('demo_url')->nullable();
            $t->string('source_url')->nullable();
        });
        DB::table('projects')->update(['demo_url' => DB::raw('url')]); // انتقال فیلد قدیمی

        Schema::create('project_images', function (Blueprint $t) {
            $t->id();
            $t->foreignId('project_id')->constrained()->cascadeOnDelete();
            $t->string('path');
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('technologies', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('symbol', 12);               // حرف یا ایموجی نمایشی
            $t->string('color', 9)->default('#ffffff');
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('process_steps', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('description')->nullable();
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->string('key')->primary();
            $t->text('value')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('process_steps');
        Schema::dropIfExists('technologies');
        Schema::dropIfExists('project_images');
        Schema::table('projects', function (Blueprint $t) {
            $t->dropConstrainedForeignId('category_id');
            $t->dropColumn(['badge', 'client', 'demo_url', 'source_url']);
        });
        Schema::dropIfExists('project_categories');
    }
};
