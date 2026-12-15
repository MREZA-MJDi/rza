<?php

namespace Database\Seeders;

use App\Models\ProcessStep;
use App\Models\ProjectCategory;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = env('ADMIN_EMAIL');
        $adminPassword = env('ADMIN_PASSWORD');

        if (filled($adminEmail) && filled($adminPassword)) {
            // Do not reset a manually changed administrator password on every deploy.
            User::firstOrCreate(
                ['email' => $adminEmail],
                ['name' => 'RZA Administrator', 'password' => $adminPassword, 'is_admin' => true]
            );
        } elseif (app()->environment('production') && ! User::where('is_admin', true)->exists()) {
            throw new RuntimeException('Create the first administrator by setting ADMIN_EMAIL and ADMIN_PASSWORD before seeding production.');
        }

        $this->call(StudioSeeder::class);
        $this->seedReferenceData();
    }

    private function seedReferenceData(): void
    {
        $categories = [
            ['سامانه‌های فروش', 'Commerce Systems'],
            ['سامانه‌های مدیریتی', 'Business Platforms'],
            ['آموزش و یادگیری', 'Learning Platforms'],
            ['ابزارهای تخصصی', 'Specialized Tools'],
            ['تجربه‌های دیجیتال', 'Digital Experiences'],
        ];

        foreach ($categories as $index => [$fa, $en]) {
            ProjectCategory::updateOrCreate(
                ['name' => $fa],
                ['name_en' => $en, 'sort' => $index + 1]
            );
        }

        $technologies = [
            ['Laravel', 'L', '#ff2d20'],
            ['PHP', 'php', '#8892bf'],
            ['JavaScript', 'JS', '#f7df1e'],
            ['React', '⚛', '#61dafb'],
            ['Tailwind CSS', '~', '#38bdf8'],
            ['MySQL', 'My', '#4a90c0'],
            ['PostgreSQL', 'Pg', '#4169e1'],
            ['Docker', 'D', '#2496ed'],
            ['Git', '✦', '#f05033'],
        ];

        foreach ($technologies as $index => [$name, $symbol, $color]) {
            Technology::updateOrCreate(
                ['name' => $name],
                ['symbol' => $symbol, 'color' => $color, 'sort' => $index + 1, 'is_active' => true]
            );
        }

        $steps = [
            ['Discovery', 'Understand the problem and users'],
            ['Scope', 'Define deliverables and priorities'],
            ['Engineering', 'Build and validate the solution'],
            ['Handover', 'Document, deploy and transfer ownership'],
        ];

        foreach ($steps as $index => [$title, $description]) {
            ProcessStep::updateOrCreate(
                ['title' => $title],
                ['description' => $description, 'sort' => $index + 1]
            );
        }
    }
}
