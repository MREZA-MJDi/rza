<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('version', 40)->nullable();
            $table->string('license', 100)->nullable();
            $table->string('tech_stack', 500)->nullable();
            $table->string('demo_url', 500)->nullable();
            $table->text('requirements')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['version', 'license', 'tech_stack', 'demo_url', 'requirements']);
        });
    }
};
