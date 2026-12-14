<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('title_en', 160)->nullable()->after('title');
            $table->string('badge_en', 60)->nullable()->after('badge');
            $table->string('summary_en', 400)->nullable()->after('summary');
            $table->longText('body_en')->nullable()->after('body');
        });

        Schema::table('project_categories', function (Blueprint $table) {
            $table->string('name_en', 80)->nullable()->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['title_en', 'badge_en', 'summary_en', 'body_en']);
        });

        Schema::table('project_categories', function (Blueprint $table) {
            $table->dropColumn('name_en');
        });
    }
};
