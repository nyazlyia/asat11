<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\User;
use App\Models\VehicleTypes;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Location::firstOrCreate([
            'location_name' => 'Gedung A',
        ], [
            'max_motorcycle' => 3,
            'max_car' => 0,
            'other' => 0,
        ]);

        Location::firstOrCreate([
            'location_name' => 'Gedung B',
        ], [
            'max_motorcycle' => 3,
            'max_car' => 3,
            'other' => 0,
        ]);

        Location::firstOrCreate([
            'location_name' => 'Gedung C',
        ], [
            'max_motorcycle' => 3,
            'max_car' => 3,
            'other' => 3,
        ]);

        VehicleTypes::firstOrCreate([
            'type' => 'motorcycle',
        ], [
            'perjam_pertama' => 2000,
            'perjam_berikutnya' => 1000,
            'max_perhari' => 10000,
        ]);

        VehicleTypes::firstOrCreate([
            'type' => 'car',
        ], [
            'perjam_pertama' => 3000,
            'perjam_berikutnya' => 2000,
            'max_perhari' => 15000,
        ]);

        VehicleTypes::firstOrCreate([
            'type' => 'other',
        ], [
            'perjam_pertama' => 3000,
            'perjam_berikutnya' => 5000,
            'max_perhari' => 30000,
        ]);
    }
}
