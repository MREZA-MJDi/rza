<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('studio_leads', function (Blueprint $table) {
            $table->id();
            $table->string('brand', 100);
            $table->string('contact', 120);
            $table->unsignedTinyInteger('service');
            $table->unsignedTinyInteger('scope');
            $table->text('brief')->nullable();
            $table->string('status', 20)->default('new')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('studio_leads');
    }
};
