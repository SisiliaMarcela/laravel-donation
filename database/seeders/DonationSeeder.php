<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DonationSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('donations')->insert([
            [
                'category_id' => 1, 
                'title' => 'Donation',
                'description' => 'On this auspicious Sangha Day, cultivate merit by offering necessities to the Bhikkhu and Bhikkhuni Sangha. Your generosity supports their noble practice',
                'image' => 'donation-photos/donasi-1.jpg',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'category_id' => 2, 
                'title' => 'Temple Constructions',
                'description' => 'Lend a Hand in Building the Temple – Your Donation Makes a Difference',
                'image' => 'donation-photos/donasi-3.jpg',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'category_id' => 3, 
                'title' => 'Galangan Dana Banjir',
                'description' => 'Bantu korban banjir di kota kami yang terkena musibah banjir...',
                'image' => 'donation-photos/donasi-1.jpg',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'category_id' => 4, 
                'title' => 'Donasi Yatim Piatu',
                'description' => 'Bantu anak yatim piatu di panti asuhan kami yang sangat membutuhkan...',
                'image' => 'donation-photos/afd4f61f-6eae-420f-a862-795ab145bba2.png',
                'created_at' => now(), 'updated_at' => now()
            ],
        ]);
    }
}