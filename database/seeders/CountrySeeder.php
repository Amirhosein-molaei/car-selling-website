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
            ['persian_name' => 'هند', 'english_name' => 'India'],
            ['persian_name' => 'اسپانیا', 'english_name' => 'Spain'],
            ['persian_name' => 'ترکیه', 'english_name' => 'Turkey'],
            ['persian_name' => 'اتریش', 'english_name' => 'Austria'],
            ['persian_name' => 'استرالیا', 'english_name' => 'Australia'],
            ['persian_name' => 'هلند', 'english_name' => 'Netherlands'],
            ['persian_name' => 'رومانی', 'english_name' => 'Romania'],
            ['persian_name' => 'مالزی', 'english_name' => 'Malaysia'],
        ];

        foreach ($countries as $country) {
            Country::updateOrCreate(
                ['english_name' => $country['english_name']],
                $country
            );
        }
    }
}
