<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    /**
     * Seed the application's countries.
     */
    public function run(): void
    {
        $countries = [
            ['persian_name' => 'ایران', 'english_name' => 'Iran'],
            ['persian_name' => 'ژاپن', 'english_name' => 'Japan'],
            ['persian_name' => 'آلمان', 'english_name' => 'Germany'],
            ['persian_name' => 'کره جنوبی', 'english_name' => 'South Korea'],
            ['persian_name' => 'چین', 'english_name' => 'China'],
            ['persian_name' => 'فرانسه', 'english_name' => 'France'],
            ['persian_name' => 'ایتالیا', 'english_name' => 'Italy'],
            ['persian_name' => 'انگلستان', 'english_name' => 'United Kingdom'],
            ['persian_name' => 'آمریکا', 'english_name' => 'United States'],
            ['persian_name' => 'سوئد', 'english_name' => 'Sweden'],
            ['persian_name' => 'جمهوری چک', 'english_name' => 'Czech Republic'],
            ['persian_name' => 'روسیه', 'english_name' => 'Russia'],
        ];

        foreach ($countries as $country) {
            Country::firstOrCreate(
                ['english_name' => $country['english_name']],
                $country
            );
        }
    }
}
