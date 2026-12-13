<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('studio_services', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('icon', 10);
            $table->string('color', 20);
            $table->unsignedTinyInteger('lead_service');
            $table->string('title');
            $table->text('description');
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('studio_projects', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->text('description');
            $table->string('url')->nullable();
            $table->boolean('is_published')->default(false);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('studio_faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question')->unique();
            $table->text('answer');
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('studio_faqs');
        Schema::dropIfExists('studio_projects');
        Schema::dropIfExists('studio_services');
    }
};
