<?php

namespace Database\Seeders;

use App\Models\CulturalHeritageSite;
use App\Models\PlaceToVisit;
use App\Models\Travel;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        User::truncate();
        Travel::truncate();
        PlaceToVisit::truncate();
        CulturalHeritageSite::truncate();

        Schema::enableForeignKeyConstraints();

        Travel::factory(30)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
