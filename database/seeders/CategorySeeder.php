<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            [
                'name' => 'Donation',
                'icon' => 'category-photos/berdana.png',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'name' => 'Temple Constructions',
                'icon' => 'category-photos/vihara.png',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'name' => 'Natural Disasters',
                'icon' => 'category-photos/bencana-alam.png',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'name' => 'Orphanages',
                'icon' => 'category-photos/panti-asuhan.png',
                'created_at' => now(), 'updated_at' => now()
            ],
        ]);
    }
}