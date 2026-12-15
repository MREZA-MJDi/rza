<?php

namespace Database\Seeders;

use App\Models\StudioProject;
use Illuminate\Database\Seeder;

class StudioProjectSeeder extends Seeder
{
    public function run(): void
    {
        // Legacy entries in this separate table were created for earlier demos.
        // Do not publish them as client work or as evidence of completed delivery.
        StudioProject::query()->update(['is_published' => false]);
    }
}
