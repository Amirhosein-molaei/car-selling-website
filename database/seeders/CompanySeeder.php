<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Country;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Seed famous car and motorcycle companies.
     */
    public function run(): void
    {
        $companies = [
            // Japan
            ['persian_name' => 'تویوتا', 'english_name' => 'Toyota', 'country' => 'Japan'],
            ['persian_name' => 'هوندا', 'english_name' => 'Honda', 'country' => 'Japan'],
            ['persian_name' => 'نیسان', 'english_name' => 'Nissan', 'country' => 'Japan'],
            ['persian_name' => 'مزدا', 'english_name' => 'Mazda', 'country' => 'Japan'],
            ['persian_name' => 'سوبارو', 'english_name' => 'Subaru', 'country' => 'Japan'],
            ['persian_name' => 'سوزوکی', 'english_name' => 'Suzuki', 'country' => 'Japan'],
            ['persian_name' => 'یاماها', 'english_name' => 'Yamaha', 'country' => 'Japan'],
            ['persian_name' => 'کاوازاکی', 'english_name' => 'Kawasaki', 'country' => 'Japan'],

            // Germany
            ['persian_name' => 'فولکس واگن', 'english_name' => 'Volkswagen', 'country' => 'Germany'],
            ['persian_name' => 'بی ام و', 'english_name' => 'BMW', 'country' => 'Germany'],
            ['persian_name' => 'مرسدس بنز', 'english_name' => 'Mercedes-Benz', 'country' => 'Germany'],
            ['persian_name' => 'آئودی', 'english_name' => 'Audi', 'country' => 'Germany'],
            ['persian_name' => 'پورشه', 'english_name' => 'Porsche', 'country' => 'Germany'],

            // United States
            ['persian_name' => 'فورد', 'english_name' => 'Ford', 'country' => 'United States'],
            ['persian_name' => 'شورولت', 'english_name' => 'Chevrolet', 'country' => 'United States'],
            ['persian_name' => 'تسلا', 'english_name' => 'Tesla', 'country' => 'United States'],
            ['persian_name' => 'جیپ', 'english_name' => 'Jeep', 'country' => 'United States'],
            ['persian_name' => 'هارلی دیویدسون', 'english_name' => 'Harley-Davidson', 'country' => 'United States'],

            // South Korea
            ['persian_name' => 'هیوندای', 'english_name' => 'Hyundai', 'country' => 'South Korea'],
            ['persian_name' => 'کیا', 'english_name' => 'Kia', 'country' => 'South Korea'],

            // France
            ['persian_name' => 'رنو', 'english_name' => 'Renault', 'country' => 'France'],
            ['persian_name' => 'پژو', 'english_name' => 'Peugeot', 'country' => 'France'],
            ['persian_name' => 'سیتروئن', 'english_name' => 'Citroen', 'country' => 'France'],

            // Italy
            ['persian_name' => 'فراری', 'english_name' => 'Ferrari', 'country' => 'Italy'],
            ['persian_name' => 'لامبورگینی', 'english_name' => 'Lamborghini', 'country' => 'Italy'],
            ['persian_name' => 'فیات', 'english_name' => 'Fiat', 'country' => 'Italy'],
            ['persian_name' => 'آلفا رومئو', 'english_name' => 'Alfa Romeo', 'country' => 'Italy'],
            ['persian_name' => 'دوکاتی', 'english_name' => 'Ducati', 'country' => 'Italy'],
            ['persian_name' => 'آپریلیا', 'english_name' => 'Aprilia', 'country' => 'Italy'],

            // United Kingdom
            ['persian_name' => 'لندروور', 'english_name' => 'Land Rover', 'country' => 'United Kingdom'],
            ['persian_name' => 'جگوار', 'english_name' => 'Jaguar', 'country' => 'United Kingdom'],
            ['persian_name' => 'تریومف', 'english_name' => 'Triumph', 'country' => 'United Kingdom'],

            // Sweden
            ['persian_name' => 'ولوو', 'english_name' => 'Volvo', 'country' => 'Sweden'],

            // Czech Republic
            ['persian_name' => 'اشکودا', 'english_name' => 'Skoda', 'country' => 'Czech Republic'],

            // Russia
            ['persian_name' => 'لادا', 'english_name' => 'Lada', 'country' => 'Russia'],

            // India
            ['persian_name' => 'تاتا', 'english_name' => 'Tata', 'country' => 'India'],
            ['persian_name' => 'رویال انفیلد', 'english_name' => 'Royal Enfield', 'country' => 'India'],

            // China
            ['persian_name' => 'بی وای دی', 'english_name' => 'BYD', 'country' => 'China'],
            ['persian_name' => 'جیلی', 'english_name' => 'Geely', 'country' => 'China'],

            // Austria
            ['persian_name' => 'کتی ام', 'english_name' => 'KTM', 'country' => 'Austria'],
        ];

        $countryIds = Country::pluck('id', 'english_name');

        foreach ($companies as $company) {
            Company::updateOrCreate(
                ['english_name' => $company['english_name']],
                [
                    'persian_name' => $company['persian_name'],
                    'country_id' => $countryIds[$company['country']],
                    'status' => 1,
                ]
            );
        }
    }
}
