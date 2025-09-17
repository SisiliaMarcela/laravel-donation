<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Donation;
use App\Models\User;
use Carbon\Carbon;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        User::insert([
            [
                'name' => 'Sisilia Marcela',
                'email' => 'sisilia@example.com',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Sai Prashanth',
                'email' => 'sai@example.com',
                'password' => bcrypt('password'),
                'role' => 'user',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);

        Category::insert([
            [
                'name' => 'Donation',
                'icon' => 'category-photos/berdana.png',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Temple Constructions',
                'icon' => 'category-photos/vihara.png',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Natural Disasters',
                'icon' => 'category-photos/bencana-alam.png',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Orphanages',
                'icon' => 'category-photos/panti-asuhan.png',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);

        Donation::insert([
            [
                'category_id' => 1,
                'title' => 'Donation',
                'description' => 'On this auspicious Sangha Day, cultivate merit by offering necessities to the Bhikkhu and Bhikkhuni Sangha. Your generosity supports their noble practice',
                'image' => 'donation-photos/donasi.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'category_id' => 2,
                'title' => 'Temple Constructions',
                'description' => 'We are opening up the opportunity for you to contribute to the ongoing construction of the Temple.',
                'image' => 'donation-photos/vihara.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'category_id' => 3,
                'title' => 'Flood Fundraising',
                'description' => 'Help flood victims in our city who have been affected by flash floods.',
                'image' => 'donation-photos/banjir.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'category_id' => 4,
                'title' => 'Orphan Donations',
                'description' => 'Help the orphans in our orphanage who are in desperate need of assistance.',
                'image' => 'donation-photos/panti.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);

    }
}
