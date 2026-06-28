<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run()
    {
        // Clear existing categories
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('content_category')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // ========== CONTENT CATEGORY ==========
        $categories = [
            ['name' => 'Tutorial', 'description' => 'Panduan tutorial langkah demi langkah'],
            ['name' => 'Review Produk', 'description' => 'Review produk dan jasa'],
            ['name' => 'Vlog Harian', 'description' => 'Konten vlogging kehidupan sehari-hari'],
            ['name' => 'Challenge', 'description' => 'Tantangan seru dan trend terbaru'],
            ['name' => 'Tanya Jawab', 'description' => 'Sesi tanya jawab dengan followers'],
            ['name' => 'Behind the Scenes', 'description' => 'Konten di balik layar'],
            ['name' => 'Edukasi', 'description' => 'Konten pembelajaran dan edukasi'],
            ['name' => 'Hiburan', 'description' => 'Konten hiburan murni'],
            ['name' => 'Berita', 'description' => 'Berita dan update terbaru'],
            ['name' => 'Promosi', 'description' => 'Konten promosi dan marketing'],
        ];
        
        foreach ($categories as $category) {
            DB::table('content_category')->insert([
                'name' => $category['name'],
                'description' => $category['description'],
                'publish' => 1, // true
                'total_used' => rand(10, 100),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Content categories seeded successfully!');
        $this->command->info('Total categories: ' . count($categories));
    }
}
