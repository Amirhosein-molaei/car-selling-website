<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Motorcycle;
use Illuminate\Database\Seeder;

class MotorcycleSeeder extends Seeder
{
    /**
     * Seed 50 motorcycle models.
     */
    public function run(): void
    {
        $motorcycles = [
            // Honda
            ['company' => 'Honda', 'name' => 'هوندا CBR500R', 'model' => 'CBR500R', 'year' => 2024, 'weight' => '192 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'دو سیلندر بنزینی', 'engine_displacement' => '500 سی‌سی', 'horse_power' => '47 اسب بخار', 'torque' => '43 نیوتون‌متر'],
            ['company' => 'Honda', 'name' => 'هوندا CB650R', 'model' => 'CB650R', 'year' => 2024, 'weight' => '202 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'چهار سیلندر بنزینی', 'engine_displacement' => '650 سی‌سی', 'horse_power' => '95 اسب بخار', 'torque' => '63 نیوتون‌متر'],
            ['company' => 'Honda', 'name' => 'هوندا Africa Twin', 'model' => 'Africa Twin', 'year' => 2024, 'weight' => '226 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'دو سیلندر بنزینی', 'engine_displacement' => '1100 سی‌سی', 'horse_power' => '102 اسب بخار', 'torque' => '112 نیوتون‌متر'],
            ['company' => 'Honda', 'name' => 'هوندا Gold Wing', 'model' => 'Gold Wing', 'year' => 2024, 'weight' => '390 کیلوگرم', 'gearbox' => 2, 'fuel_type' => 1, 'powertrain' => 'شش سیلندر بنزینی', 'engine_displacement' => '1800 سی‌سی', 'horse_power' => '126 اسب بخار', 'torque' => '170 نیوتون‌متر'],
            ['company' => 'Honda', 'name' => 'هوندا PCX160', 'model' => 'PCX160', 'year' => 2024, 'weight' => '132 کیلوگرم', 'gearbox' => 2, 'fuel_type' => 1, 'powertrain' => 'تک سیلندر بنزینی', 'engine_displacement' => '160 سی‌سی', 'horse_power' => '16 اسب بخار', 'torque' => '15 نیوتون‌متر'],

            // Yamaha
            ['company' => 'Yamaha', 'name' => 'یاماها YZF-R1', 'model' => 'YZF-R1', 'year' => 2024, 'weight' => '201 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'چهار سیلندر بنزینی', 'engine_displacement' => '1000 سی‌سی', 'horse_power' => '200 اسب بخار', 'torque' => '113 نیوتون‌متر'],
            ['company' => 'Yamaha', 'name' => 'یاماها MT-09', 'model' => 'MT-09', 'year' => 2024, 'weight' => '193 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'سه سیلندر بنزینی', 'engine_displacement' => '890 سی‌سی', 'horse_power' => '119 اسب بخار', 'torque' => '93 نیوتون‌متر'],
            ['company' => 'Yamaha', 'name' => 'یاماها MT-07', 'model' => 'MT-07', 'year' => 2024, 'weight' => '184 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'دو سیلندر بنزینی', 'engine_displacement' => '700 سی‌سی', 'horse_power' => '73 اسب بخار', 'torque' => '67 نیوتون‌متر'],
            ['company' => 'Yamaha', 'name' => 'یاماها Ténéré 700', 'model' => 'Tenere 700', 'year' => 2024, 'weight' => '204 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'دو سیلندر بنزینی', 'engine_displacement' => '700 سی‌سی', 'horse_power' => '73 اسب بخار', 'torque' => '68 نیوتون‌متر'],
            ['company' => 'Yamaha', 'name' => 'یاماها NMAX 155', 'model' => 'NMAX 155', 'year' => 2024, 'weight' => '131 کیلوگرم', 'gearbox' => 2, 'fuel_type' => 1, 'powertrain' => 'تک سیلندر بنزینی', 'engine_displacement' => '155 سی‌سی', 'horse_power' => '15 اسب بخار', 'torque' => '14 نیوتون‌متر'],

            // Kawasaki
            ['company' => 'Kawasaki', 'name' => 'کاوازاکی نینجا ZX-10R', 'model' => 'Ninja ZX-10R', 'year' => 2024, 'weight' => '207 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'چهار سیلندر بنزینی', 'engine_displacement' => '1000 سی‌سی', 'horse_power' => '203 اسب بخار', 'torque' => '115 نیوتون‌متر'],
            ['company' => 'Kawasaki', 'name' => 'کاوازاکی نینجا 400', 'model' => 'Ninja 400', 'year' => 2024, 'weight' => '168 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'دو سیلندر بنزینی', 'engine_displacement' => '400 سی‌سی', 'horse_power' => '45 اسب بخار', 'torque' => '37 نیوتون‌متر'],
            ['company' => 'Kawasaki', 'name' => 'کاوازاکی Z650', 'model' => 'Z650', 'year' => 2024, 'weight' => '187 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'دو سیلندر بنزینی', 'engine_displacement' => '650 سی‌سی', 'horse_power' => '68 اسب بخار', 'torque' => '64 نیوتون‌متر'],
            ['company' => 'Kawasaki', 'name' => 'کاوازاکی Versys 650', 'model' => 'Versys 650', 'year' => 2024, 'weight' => '219 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'دو سیلندر بنزینی', 'engine_displacement' => '650 سی‌سی', 'horse_power' => '66 اسب بخار', 'torque' => '61 نیوتون‌متر'],
            ['company' => 'Kawasaki', 'name' => 'کاوازاکی KLX300', 'model' => 'KLX300', 'year' => 2024, 'weight' => '137 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'تک سیلندر بنزینی', 'engine_displacement' => '300 سی‌سی', 'horse_power' => '26 اسب بخار', 'torque' => '26 نیوتون‌متر'],

            // Suzuki
            ['company' => 'Suzuki', 'name' => 'سوزوکی GSX-R1000', 'model' => 'GSX-R1000', 'year' => 2024, 'weight' => '202 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'چهار سیلندر بنزینی', 'engine_displacement' => '1000 سی‌سی', 'horse_power' => '199 اسب بخار', 'torque' => '117 نیوتون‌متر'],
            ['company' => 'Suzuki', 'name' => 'سوزوکی V-Strom 650', 'model' => 'V-Strom 650', 'year' => 2024, 'weight' => '216 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'دو سیلندر بنزینی', 'engine_displacement' => '650 سی‌سی', 'horse_power' => '70 اسب بخار', 'torque' => '62 نیوتون‌متر'],
            ['company' => 'Suzuki', 'name' => 'سوزوکی SV650', 'model' => 'SV650', 'year' => 2024, 'weight' => '198 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'دو سیلندر بنزینی', 'engine_displacement' => '650 سی‌سی', 'horse_power' => '75 اسب بخار', 'torque' => '64 نیوتون‌متر'],
            ['company' => 'Suzuki', 'name' => 'سوزوکی Burgman 200', 'model' => 'Burgman 200', 'year' => 2024, 'weight' => '161 کیلوگرم', 'gearbox' => 2, 'fuel_type' => 1, 'powertrain' => 'تک سیلندر بنزینی', 'engine_displacement' => '200 سی‌سی', 'horse_power' => '18 اسب بخار', 'torque' => '18 نیوتون‌متر'],

            // BMW
            ['company' => 'BMW', 'name' => 'بی‌ام‌و R 1250 GS', 'model' => 'R 1250 GS', 'year' => 2024, 'weight' => '249 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'دو سیلندر باکسر بنزینی', 'engine_displacement' => '1254 سی‌سی', 'horse_power' => '136 اسب بخار', 'torque' => '143 نیوتون‌متر'],
            ['company' => 'BMW', 'name' => 'بی‌ام‌و S 1000 RR', 'model' => 'S 1000 RR', 'year' => 2024, 'weight' => '197 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'چهار سیلندر بنزینی', 'engine_displacement' => '1000 سی‌سی', 'horse_power' => '210 اسب بخار', 'torque' => '113 نیوتون‌متر'],
            ['company' => 'BMW', 'name' => 'بی‌ام‌و F 900 XR', 'model' => 'F 900 XR', 'year' => 2024, 'weight' => '211 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'دو سیلندر بنزینی', 'engine_displacement' => '895 سی‌سی', 'horse_power' => '105 اسب بخار', 'torque' => '92 نیوتون‌متر'],
            ['company' => 'BMW', 'name' => 'بی‌ام‌و CE 04', 'model' => 'CE 04', 'year' => 2024, 'weight' => '231 کیلوگرم', 'gearbox' => 2, 'fuel_type' => 4, 'powertrain' => 'برقی', 'engine_displacement' => 'باتری 8.9 کیلووات ساعت', 'horse_power' => '42 اسب بخار', 'torque' => '62 نیوتون‌متر'],

            // Ducati
            ['company' => 'Ducati', 'name' => 'دوکاتی Panigale V4', 'model' => 'Panigale V4', 'year' => 2024, 'weight' => '195 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'چهار سیلندر بنزینی', 'engine_displacement' => '1103 سی‌سی', 'horse_power' => '215 اسب بخار', 'torque' => '124 نیوتون‌متر'],
            ['company' => 'Ducati', 'name' => 'دوکاتی Monster', 'model' => 'Monster', 'year' => 2024, 'weight' => '188 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'دو سیلندر بنزینی', 'engine_displacement' => '937 سی‌سی', 'horse_power' => '111 اسب بخار', 'torque' => '93 نیوتون‌متر'],
            ['company' => 'Ducati', 'name' => 'دوکاتی Multistrada V4', 'model' => 'Multistrada V4', 'year' => 2024, 'weight' => '229 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'چهار سیلندر بنزینی', 'engine_displacement' => '1158 سی‌سی', 'horse_power' => '170 اسب بخار', 'torque' => '125 نیوتون‌متر'],
            ['company' => 'Ducati', 'name' => 'دوکاتی Scrambler Icon', 'model' => 'Scrambler Icon', 'year' => 2024, 'weight' => '185 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'دو سیلندر بنزینی', 'engine_displacement' => '803 سی‌سی', 'horse_power' => '73 اسب بخار', 'torque' => '65 نیوتون‌متر'],
            ['company' => 'Ducati', 'name' => 'دوکاتی Diavel V4', 'model' => 'Diavel V4', 'year' => 2024, 'weight' => '236 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'چهار سیلندر بنزینی', 'engine_displacement' => '1158 سی‌سی', 'horse_power' => '168 اسب بخار', 'torque' => '126 نیوتون‌متر'],

            // Aprilia
            ['company' => 'Aprilia', 'name' => 'آپریلیا RS 660', 'model' => 'RS 660', 'year' => 2024, 'weight' => '183 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'دو سیلندر بنزینی', 'engine_displacement' => '660 سی‌سی', 'horse_power' => '100 اسب بخار', 'torque' => '67 نیوتون‌متر'],
            ['company' => 'Aprilia', 'name' => 'آپریلیا Tuono V4', 'model' => 'Tuono V4', 'year' => 2024, 'weight' => '209 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'چهار سیلندر بنزینی', 'engine_displacement' => '1077 سی‌سی', 'horse_power' => '175 اسب بخار', 'torque' => '121 نیوتون‌متر'],
            ['company' => 'Aprilia', 'name' => 'آپریلیا RSV4', 'model' => 'RSV4', 'year' => 2024, 'weight' => '202 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'چهار سیلندر بنزینی', 'engine_displacement' => '1099 سی‌سی', 'horse_power' => '217 اسب بخار', 'torque' => '125 نیوتون‌متر'],

            // Triumph
            ['company' => 'Triumph', 'name' => 'تریومف Bonneville T120', 'model' => 'Bonneville T120', 'year' => 2024, 'weight' => '236 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'دو سیلندر بنزینی', 'engine_displacement' => '1200 سی‌سی', 'horse_power' => '80 اسب بخار', 'torque' => '105 نیوتون‌متر'],
            ['company' => 'Triumph', 'name' => 'تریومف Street Triple 765', 'model' => 'Street Triple 765', 'year' => 2024, 'weight' => '188 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'سه سیلندر بنزینی', 'engine_displacement' => '765 سی‌سی', 'horse_power' => '130 اسب بخار', 'torque' => '80 نیوتون‌متر'],
            ['company' => 'Triumph', 'name' => 'تریومف Tiger 900', 'model' => 'Tiger 900', 'year' => 2024, 'weight' => '222 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'سه سیلندر بنزینی', 'engine_displacement' => '888 سی‌سی', 'horse_power' => '108 اسب بخار', 'torque' => '90 نیوتون‌متر'],
            ['company' => 'Triumph', 'name' => 'تریومف Speed Triple 1200', 'model' => 'Speed Triple 1200', 'year' => 2024, 'weight' => '198 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'سه سیلندر بنزینی', 'engine_displacement' => '1160 سی‌سی', 'horse_power' => '180 اسب بخار', 'torque' => '125 نیوتون‌متر'],

            // Harley-Davidson
            ['company' => 'Harley-Davidson', 'name' => 'هارلی دیویدسون Sportster S', 'model' => 'Sportster S', 'year' => 2024, 'weight' => '228 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'دو سیلندر بنزینی', 'engine_displacement' => '1252 سی‌سی', 'horse_power' => '121 اسب بخار', 'torque' => '125 نیوتون‌متر'],
            ['company' => 'Harley-Davidson', 'name' => 'هارلی دیویدسون Fat Boy', 'model' => 'Fat Boy', 'year' => 2024, 'weight' => '317 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'دو سیلندر بنزینی', 'engine_displacement' => '1868 سی‌سی', 'horse_power' => '94 اسب بخار', 'torque' => '155 نیوتون‌متر'],
            ['company' => 'Harley-Davidson', 'name' => 'هارلی دیویدسون Street Glide', 'model' => 'Street Glide', 'year' => 2024, 'weight' => '368 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'دو سیلندر بنزینی', 'engine_displacement' => '1923 سی‌سی', 'horse_power' => '107 اسب بخار', 'torque' => '176 نیوتون‌متر'],
            ['company' => 'Harley-Davidson', 'name' => 'هارلی دیویدسون Pan America 1250', 'model' => 'Pan America 1250', 'year' => 2024, 'weight' => '258 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'دو سیلندر بنزینی', 'engine_displacement' => '1252 سی‌سی', 'horse_power' => '152 اسب بخار', 'torque' => '128 نیوتون‌متر'],
            ['company' => 'Harley-Davidson', 'name' => 'هارلی دیویدسون Nightster', 'model' => 'Nightster', 'year' => 2024, 'weight' => '221 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'دو سیلندر بنزینی', 'engine_displacement' => '975 سی‌سی', 'horse_power' => '90 اسب بخار', 'torque' => '95 نیوتون‌متر'],

            // Royal Enfield
            ['company' => 'Royal Enfield', 'name' => 'رویال انفیلد Classic 350', 'model' => 'Classic 350', 'year' => 2024, 'weight' => '195 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'تک سیلندر بنزینی', 'engine_displacement' => '350 سی‌سی', 'horse_power' => '20 اسب بخار', 'torque' => '27 نیوتون‌متر'],
            ['company' => 'Royal Enfield', 'name' => 'رویال انفیلد Interceptor 650', 'model' => 'Interceptor 650', 'year' => 2024, 'weight' => '202 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'دو سیلندر بنزینی', 'engine_displacement' => '650 سی‌سی', 'horse_power' => '47 اسب بخار', 'torque' => '52 نیوتون‌متر'],
            ['company' => 'Royal Enfield', 'name' => 'رویال انفیلد Himalayan 450', 'model' => 'Himalayan 450', 'year' => 2024, 'weight' => '196 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'تک سیلندر بنزینی', 'engine_displacement' => '452 سی‌سی', 'horse_power' => '40 اسب بخار', 'torque' => '40 نیوتون‌متر'],
            ['company' => 'Royal Enfield', 'name' => 'رویال انفیلد Meteor 350', 'model' => 'Meteor 350', 'year' => 2024, 'weight' => '191 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'تک سیلندر بنزینی', 'engine_displacement' => '350 سی‌سی', 'horse_power' => '20 اسب بخار', 'torque' => '27 نیوتون‌متر'],

            // KTM
            ['company' => 'KTM', 'name' => 'کتی ام RC 390', 'model' => 'RC 390', 'year' => 2024, 'weight' => '172 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'تک سیلندر بنزینی', 'engine_displacement' => '373 سی‌سی', 'horse_power' => '44 اسب بخار', 'torque' => '37 نیوتون‌متر'],
            ['company' => 'KTM', 'name' => 'کتی ام Duke 390', 'model' => 'Duke 390', 'year' => 2024, 'weight' => '149 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'تک سیلندر بنزینی', 'engine_displacement' => '399 سی‌سی', 'horse_power' => '45 اسب بخار', 'torque' => '39 نیوتون‌متر'],
            ['company' => 'KTM', 'name' => 'کتی ام Duke 790', 'model' => 'Duke 790', 'year' => 2024, 'weight' => '169 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'دو سیلندر بنزینی', 'engine_displacement' => '799 سی‌سی', 'horse_power' => '105 اسب بخار', 'torque' => '87 نیوتون‌متر'],
            ['company' => 'KTM', 'name' => 'کتی ام 1290 Super Adventure', 'model' => '1290 Super Adventure', 'year' => 2024, 'weight' => '245 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'دو سیلندر بنزینی', 'engine_displacement' => '1301 سی‌سی', 'horse_power' => '160 اسب بخار', 'torque' => '138 نیوتون‌متر'],
            ['company' => 'KTM', 'name' => 'کتی ام 450 EXC', 'model' => '450 EXC', 'year' => 2024, 'weight' => '111 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'تک سیلندر بنزینی', 'engine_displacement' => '449 سی‌سی', 'horse_power' => '57 اسب بخار', 'torque' => '49 نیوتون‌متر'],
            ['company' => 'KTM', 'name' => 'کتی ام 390 Adventure', 'model' => '390 Adventure', 'year' => 2024, 'weight' => '172 کیلوگرم', 'gearbox' => 1, 'fuel_type' => 1, 'powertrain' => 'تک سیلندر بنزینی', 'engine_displacement' => '373 سی‌سی', 'horse_power' => '44 اسب بخار', 'torque' => '37 نیوتون‌متر'],
        ];

        $companyIds = Company::pluck('id', 'english_name');

        foreach ($motorcycles as $motorcycle) {
            Motorcycle::updateOrCreate(
                [
                    'company_id' => $companyIds[$motorcycle['company']],
                    'name' => $motorcycle['name'],
                    'model' => $motorcycle['model'],
                ],
                [
                    'year' => $motorcycle['year'],
                    'weight' => $motorcycle['weight'],
                    'gearbox' => $motorcycle['gearbox'],
                    'fuel_type' => $motorcycle['fuel_type'],
                    'powertrain' => $motorcycle['powertrain'],
                    'engine_displacement' => $motorcycle['engine_displacement'],
                    'horse_power' => $motorcycle['horse_power'],
                    'torque' => $motorcycle['torque'],
                    'status' => 1,
                ]
            );
        }
    }
}
