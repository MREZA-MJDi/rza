<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('slug', 32)->unique();
            $table->string('event_type', 40);
            $table->string('title', 160);
            $table->string('host_name', 120);
            $table->dateTime('event_at');
            $table->string('venue', 180)->nullable();
            $table->string('map_url', 500)->nullable();
            $table->text('message')->nullable();
            $table->string('theme', 30)->default('midnight');
            $table->dateTime('rsvp_deadline')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();
            $table->index(['user_id', 'created_at']);
        });

        Schema::create('invitation_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->cascadeOnDelete();
            $table->string('guest_name', 120);
            $table->string('phone', 30)->nullable();
            $table->string('response', 20);
            $table->unsignedSmallInteger('guest_count')->default(1);
            $table->text('note')->nullable();
            $table->timestamps();
            $table->index(['invitation_id', 'response']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitation_responses');
        Schema::dropIfExists('invitations');
    }
};
