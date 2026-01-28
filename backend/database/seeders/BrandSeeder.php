<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Lunar\Models\Brand;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brandsPath = base_path('brands.json');

        if (!file_exists($brandsPath)) {
            $this->command->error("brands.json not found at: {$brandsPath}");
            return;
        }

        $data = json_decode(file_get_contents($brandsPath), true);

        if (!$data || !isset($data['brands'])) {
            $this->command->error("Invalid brands.json structure");
            return;
        }

        $this->command->info("Seeding brands...");

        $count = 0;
        foreach ($data['brands'] as $brandData) {
            Brand::firstOrCreate(
                ['name' => $brandData['name']],
            );
            $count++;
        }

        $this->command->info("Created {$count} brands successfully!");
    }
}