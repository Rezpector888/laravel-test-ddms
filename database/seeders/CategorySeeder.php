<?php

namespace Database\Seeders;

use App\Models\Categories;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Elektronik' => 'Perangkat kerja bertenaga listrik.',
            'Furnitur' => 'Meja, kursi, dan perlengkapan ruang kerja.',
            'Alat Tulis' => 'Perlengkapan menulis dan administrasi kantor.',
        ];

        foreach ($categories as $name => $description) {
            Categories::withTrashed()->firstOrCreate(['name' => $name], ['description' => $description]);
        }
    }
}
