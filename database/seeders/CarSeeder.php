<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Company;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    /**
     * Seed 50 car models.
     */
    public function run(): void
    {
        $cars = [
            // Toyota
            ['company' => 'Toyota', 'name' => 'تویوتا کمری', 'model' => 'Camry', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 5, 'type' => 0, 'powertrain' => 'هیبریدی', 'engine_displacement' => '2500 سی‌سی', 'drive_axle' => 'دیفرانسیل جلو', 'horse_power' => '218 اسب بخار', 'torque' => '221 نیوتون‌متر', 'acceleration' => '8.3 ثانیه'],
            ['company' => 'Toyota', 'name' => 'تویوتا کرولا', 'model' => 'Corolla', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 0, 'powertrain' => 'بنزینی', 'engine_displacement' => '2000 سی‌سی', 'drive_axle' => 'دیفرانسیل جلو', 'horse_power' => '169 اسب بخار', 'torque' => '205 نیوتون‌متر', 'acceleration' => '9.0 ثانیه'],
            ['company' => 'Toyota', 'name' => 'تویوتا راو۴', 'model' => 'RAV4', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 5, 'type' => 4, 'powertrain' => 'هیبریدی', 'engine_displacement' => '2500 سی‌سی', 'drive_axle' => 'چهار چرخ محرک', 'horse_power' => '222 اسب بخار', 'torque' => '221 نیوتون‌متر', 'acceleration' => '8.1 ثانیه'],
            ['company' => 'Toyota', 'name' => 'تویوتا لندکروزر', 'model' => 'Land Cruiser', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 5, 'type' => 4, 'powertrain' => 'هیبریدی توربوشارژ', 'engine_displacement' => '2400 سی‌سی', 'drive_axle' => 'چهار چرخ محرک', 'horse_power' => '330 اسب بخار', 'torque' => '630 نیوتون‌متر', 'acceleration' => '6.7 ثانیه'],
            ['company' => 'Toyota', 'name' => 'تویوتا هایلوکس', 'model' => 'Hilux', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 2, 'type' => 3, 'powertrain' => 'دیزلی توربوشارژ', 'engine_displacement' => '2800 سی‌سی', 'drive_axle' => 'چهار چرخ محرک', 'horse_power' => '204 اسب بخار', 'torque' => '500 نیوتون‌متر', 'acceleration' => '10.0 ثانیه'],

            // Honda
            ['company' => 'Honda', 'name' => 'هوندا سیویک', 'model' => 'Civic', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 0, 'powertrain' => 'بنزینی توربوشارژ', 'engine_displacement' => '1500 سی‌سی', 'drive_axle' => 'دیفرانسیل جلو', 'horse_power' => '182 اسب بخار', 'torque' => '240 نیوتون‌متر', 'acceleration' => '8.2 ثانیه'],
            ['company' => 'Honda', 'name' => 'هوندا اکورد', 'model' => 'Accord', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 5, 'type' => 0, 'powertrain' => 'هیبریدی', 'engine_displacement' => '2000 سی‌سی', 'drive_axle' => 'دیفرانسیل جلو', 'horse_power' => '204 اسب بخار', 'torque' => '335 نیوتون‌متر', 'acceleration' => '7.9 ثانیه'],
            ['company' => 'Honda', 'name' => 'هوندا CR-V', 'model' => 'CR-V', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 5, 'type' => 2, 'powertrain' => 'هیبریدی', 'engine_displacement' => '2000 سی‌سی', 'drive_axle' => 'چهار چرخ محرک', 'horse_power' => '204 اسب بخار', 'torque' => '335 نیوتون‌متر', 'acceleration' => '8.7 ثانیه'],

            // Nissan
            ['company' => 'Nissan', 'name' => 'نیسان آلتیما', 'model' => 'Altima', 'year' => 2023, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 0, 'powertrain' => 'بنزینی', 'engine_displacement' => '2500 سی‌سی', 'drive_axle' => 'دیفرانسیل جلو', 'horse_power' => '188 اسب بخار', 'torque' => '244 نیوتون‌متر', 'acceleration' => '8.4 ثانیه'],
            ['company' => 'Nissan', 'name' => 'نیسان ایکس‌تریل', 'model' => 'X-Trail', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 5, 'type' => 4, 'powertrain' => 'هیبریدی', 'engine_displacement' => '1500 سی‌سی', 'drive_axle' => 'چهار چرخ محرک', 'horse_power' => '204 اسب بخار', 'torque' => '300 نیوتون‌متر', 'acceleration' => '9.6 ثانیه'],
            ['company' => 'Nissan', 'name' => 'نیسان GT-R', 'model' => 'GT-R', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 1, 'powertrain' => 'بنزینی توئین توربو', 'engine_displacement' => '3800 سی‌سی', 'drive_axle' => 'چهار چرخ محرک', 'horse_power' => '565 اسب بخار', 'torque' => '637 نیوتون‌متر', 'acceleration' => '2.9 ثانیه'],

            // Mazda
            ['company' => 'Mazda', 'name' => 'مزدا ۳', 'model' => 'Mazda3', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 0, 'powertrain' => 'بنزینی', 'engine_displacement' => '2000 سی‌سی', 'drive_axle' => 'دیفرانسیل جلو', 'horse_power' => '155 اسب بخار', 'torque' => '200 نیوتون‌متر', 'acceleration' => '9.1 ثانیه'],
            ['company' => 'Mazda', 'name' => 'مزدا CX-5', 'model' => 'CX-5', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 2, 'powertrain' => 'بنزینی', 'engine_displacement' => '2500 سی‌سی', 'drive_axle' => 'چهار چرخ محرک', 'horse_power' => '187 اسب بخار', 'torque' => '252 نیوتون‌متر', 'acceleration' => '8.8 ثانیه'],
            ['company' => 'Mazda', 'name' => 'مزدا MX-5', 'model' => 'MX-5', 'year' => 2024, 'gearbox' => 'دنده‌ای', 'fuel_type' => 1, 'type' => 1, 'powertrain' => 'بنزینی', 'engine_displacement' => '2000 سی‌سی', 'drive_axle' => 'دیفرانسیل عقب', 'horse_power' => '181 اسب بخار', 'torque' => '205 نیوتون‌متر', 'acceleration' => '6.5 ثانیه'],

            // Subaru
            ['company' => 'Subaru', 'name' => 'سوبارو ایمپرزا', 'model' => 'Impreza', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 0, 'powertrain' => 'بنزینی بوکسر', 'engine_displacement' => '2000 سی‌سی', 'drive_axle' => 'چهار چرخ محرک', 'horse_power' => '154 اسب بخار', 'torque' => '196 نیوتون‌متر', 'acceleration' => '9.2 ثانیه'],
            ['company' => 'Subaru', 'name' => 'سوبارو فارستر', 'model' => 'Forester', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 4, 'powertrain' => 'بنزینی بوکسر', 'engine_displacement' => '2500 سی‌سی', 'drive_axle' => 'چهار چرخ محرک', 'horse_power' => '182 اسب بخار', 'torque' => '241 نیوتون‌متر', 'acceleration' => '8.6 ثانیه'],

            // Suzuki
            ['company' => 'Suzuki', 'name' => 'سوزوکی سوئیفت', 'model' => 'Swift', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 0, 'powertrain' => 'بنزینی', 'engine_displacement' => '1200 سی‌سی', 'drive_axle' => 'دیفرانسیل جلو', 'horse_power' => '82 اسب بخار', 'torque' => '112 نیوتون‌متر', 'acceleration' => '12.5 ثانیه'],
            ['company' => 'Suzuki', 'name' => 'سوزوکی ویتارا', 'model' => 'Vitara', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 5, 'type' => 2, 'powertrain' => 'هیبریدی', 'engine_displacement' => '1400 سی‌سی', 'drive_axle' => 'دیفرانسیل جلو', 'horse_power' => '129 اسب بخار', 'torque' => '235 نیوتون‌متر', 'acceleration' => '9.5 ثانیه'],

            // Volkswagen
            ['company' => 'Volkswagen', 'name' => 'فولکس واگن گلف', 'model' => 'Golf', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 0, 'powertrain' => 'بنزینی توربوشارژ', 'engine_displacement' => '1400 سی‌سی', 'drive_axle' => 'دیفرانسیل جلو', 'horse_power' => '150 اسب بخار', 'torque' => '250 نیوتون‌متر', 'acceleration' => '8.5 ثانیه'],
            ['company' => 'Volkswagen', 'name' => 'فولکس واگن تیگوان', 'model' => 'Tiguan', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 2, 'powertrain' => 'بنزینی توربوشارژ', 'engine_displacement' => '2000 سی‌سی', 'drive_axle' => 'چهار چرخ محرک', 'horse_power' => '204 اسب بخار', 'torque' => '320 نیوتون‌متر', 'acceleration' => '7.6 ثانیه'],
            ['company' => 'Volkswagen', 'name' => 'فولکس واگن ID.4', 'model' => 'ID.4', 'year' => 2023, 'gearbox' => 'اتوماتیک', 'fuel_type' => 4, 'type' => 2, 'powertrain' => 'برقی', 'engine_displacement' => 'باتری 82 کیلووات ساعت', 'drive_axle' => 'دیفرانسیل عقب', 'horse_power' => '204 اسب بخار', 'torque' => '310 نیوتون‌متر', 'acceleration' => '8.5 ثانیه'],
            ['company' => 'Volkswagen', 'name' => 'فولکس واگن پاسات', 'model' => 'Passat', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 0, 'powertrain' => 'بنزینی توربوشارژ', 'engine_displacement' => '2000 سی‌سی', 'drive_axle' => 'دیفرانسیل جلو', 'horse_power' => '190 اسب بخار', 'torque' => '320 نیوتون‌متر', 'acceleration' => '8.0 ثانیه'],

            // BMW
            ['company' => 'BMW', 'name' => 'بی‌ام‌و سری ۳', 'model' => '3 Series', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 0, 'powertrain' => 'بنزینی توربوشارژ', 'engine_displacement' => '2000 سی‌سی', 'drive_axle' => 'دیفرانسیل عقب', 'horse_power' => '184 اسب بخار', 'torque' => '300 نیوتون‌متر', 'acceleration' => '7.4 ثانیه'],
            ['company' => 'BMW', 'name' => 'بی‌ام‌و X5', 'model' => 'X5', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 4, 'powertrain' => 'بنزینی توربوشارژ', 'engine_displacement' => '3000 سی‌سی', 'drive_axle' => 'چهار چرخ محرک', 'horse_power' => '375 اسب بخار', 'torque' => '520 نیوتون‌متر', 'acceleration' => '5.9 ثانیه'],
            ['company' => 'BMW', 'name' => 'بی‌ام‌و i4', 'model' => 'i4', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 4, 'type' => 0, 'powertrain' => 'برقی', 'engine_displacement' => 'باتری 84 کیلووات ساعت', 'drive_axle' => 'دیفرانسیل عقب', 'horse_power' => '286 اسب بخار', 'torque' => '430 نیوتون‌متر', 'acceleration' => '5.7 ثانیه'],

            // Mercedes-Benz
            ['company' => 'Mercedes-Benz', 'name' => 'مرسدس بنز C200', 'model' => 'C200', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 5, 'type' => 0, 'powertrain' => 'هیبریدی خفیف', 'engine_displacement' => '2000 سی‌سی', 'drive_axle' => 'دیفرانسیل عقب', 'horse_power' => '204 اسب بخار', 'torque' => '300 نیوتون‌متر', 'acceleration' => '7.3 ثانیه'],
            ['company' => 'Mercedes-Benz', 'name' => 'مرسدس بنز E300', 'model' => 'E300', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 5, 'type' => 0, 'powertrain' => 'هیبریدی خفیف', 'engine_displacement' => '2000 سی‌سی', 'drive_axle' => 'دیفرانسیل عقب', 'horse_power' => '258 اسب بخار', 'torque' => '400 نیوتون‌متر', 'acceleration' => '6.4 ثانیه'],
            ['company' => 'Mercedes-Benz', 'name' => 'مرسدس بنز G63', 'model' => 'G63', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 4, 'powertrain' => 'بنزینی توئین توربو', 'engine_displacement' => '4000 سی‌سی', 'drive_axle' => 'چهار چرخ محرک', 'horse_power' => '585 اسب بخار', 'torque' => '850 نیوتون‌متر', 'acceleration' => '4.4 ثانیه'],

            // Audi
            ['company' => 'Audi', 'name' => 'آئودی A4', 'model' => 'A4', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 0, 'powertrain' => 'بنزینی توربوشارژ', 'engine_displacement' => '2000 سی‌سی', 'drive_axle' => 'دیفرانسیل جلو', 'horse_power' => '204 اسب بخار', 'torque' => '320 نیوتون‌متر', 'acceleration' => '7.1 ثانیه'],
            ['company' => 'Audi', 'name' => 'آئودی Q7', 'model' => 'Q7', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 4, 'powertrain' => 'بنزینی توربوشارژ', 'engine_displacement' => '3000 سی‌سی', 'drive_axle' => 'چهار چرخ محرک', 'horse_power' => '340 اسب بخار', 'torque' => '500 نیوتون‌متر', 'acceleration' => '6.2 ثانیه'],

            // Porsche
            ['company' => 'Porsche', 'name' => 'پورشه 911', 'model' => '911', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 1, 'powertrain' => 'بنزینی توئین توربو', 'engine_displacement' => '3000 سی‌سی', 'drive_axle' => 'دیفرانسیل عقب', 'horse_power' => '385 اسب بخار', 'torque' => '450 نیوتون‌متر', 'acceleration' => '4.1 ثانیه'],
            ['company' => 'Porsche', 'name' => 'پورشه کاین', 'model' => 'Cayenne', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 4, 'powertrain' => 'بنزینی توربوشارژ', 'engine_displacement' => '3000 سی‌سی', 'drive_axle' => 'چهار چرخ محرک', 'horse_power' => '353 اسب بخار', 'torque' => '500 نیوتون‌متر', 'acceleration' => '5.7 ثانیه'],

            // Ford
            ['company' => 'Ford', 'name' => 'فورد موستانگ', 'model' => 'Mustang', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 1, 'powertrain' => 'بنزینی', 'engine_displacement' => '5000 سی‌سی', 'drive_axle' => 'دیفرانسیل عقب', 'horse_power' => '486 اسب بخار', 'torque' => '567 نیوتون‌متر', 'acceleration' => '4.3 ثانیه'],
            ['company' => 'Ford', 'name' => 'فورد F-150', 'model' => 'F-150', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 3, 'powertrain' => 'بنزینی توربوشارژ', 'engine_displacement' => '3500 سی‌سی', 'drive_axle' => 'چهار چرخ محرک', 'horse_power' => '400 اسب بخار', 'torque' => '678 نیوتون‌متر', 'acceleration' => '6.1 ثانیه'],
            ['company' => 'Ford', 'name' => 'فورد اکسپلورر', 'model' => 'Explorer', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 4, 'powertrain' => 'بنزینی توربوشارژ', 'engine_displacement' => '2300 سی‌سی', 'drive_axle' => 'چهار چرخ محرک', 'horse_power' => '300 اسب بخار', 'torque' => '420 نیوتون‌متر', 'acceleration' => '7.0 ثانیه'],

            // Chevrolet
            ['company' => 'Chevrolet', 'name' => 'شورولت کوروت', 'model' => 'Corvette', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 1, 'powertrain' => 'بنزینی', 'engine_displacement' => '6200 سی‌سی', 'drive_axle' => 'دیفرانسیل عقب', 'horse_power' => '495 اسب بخار', 'torque' => '637 نیوتون‌متر', 'acceleration' => '3.0 ثانیه'],
            ['company' => 'Chevrolet', 'name' => 'شورولت سیلورادو', 'model' => 'Silverado', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 3, 'powertrain' => 'بنزینی', 'engine_displacement' => '5300 سی‌سی', 'drive_axle' => 'چهار چرخ محرک', 'horse_power' => '355 اسب بخار', 'torque' => '519 نیوتون‌متر', 'acceleration' => '7.4 ثانیه'],

            // Tesla
            ['company' => 'Tesla', 'name' => 'تسلا مدل ۳', 'model' => 'Model 3', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 4, 'type' => 0, 'powertrain' => 'برقی', 'engine_displacement' => 'باتری 60 کیلووات ساعت', 'drive_axle' => 'دیفرانسیل عقب', 'horse_power' => '283 اسب بخار', 'torque' => '450 نیوتون‌متر', 'acceleration' => '6.1 ثانیه'],
            ['company' => 'Tesla', 'name' => 'تسلا مدل Y', 'model' => 'Model Y', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 4, 'type' => 2, 'powertrain' => 'برقی', 'engine_displacement' => 'باتری 75 کیلووات ساعت', 'drive_axle' => 'چهار چرخ محرک', 'horse_power' => '384 اسب بخار', 'torque' => '493 نیوتون‌متر', 'acceleration' => '5.0 ثانیه'],

            // Jeep
            ['company' => 'Jeep', 'name' => 'جیپ رانگلر', 'model' => 'Wrangler', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 3, 'powertrain' => 'بنزینی توربوشارژ', 'engine_displacement' => '2000 سی‌سی', 'drive_axle' => 'چهار چرخ محرک', 'horse_power' => '270 اسب بخار', 'torque' => '400 نیوتون‌متر', 'acceleration' => '7.6 ثانیه'],
            ['company' => 'Jeep', 'name' => 'جیپ گرند چروکی', 'model' => 'Grand Cherokee', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 4, 'powertrain' => 'بنزینی', 'engine_displacement' => '3600 سی‌سی', 'drive_axle' => 'چهار چرخ محرک', 'horse_power' => '293 اسب بخار', 'torque' => '353 نیوتون‌متر', 'acceleration' => '7.3 ثانیه'],

            // Hyundai
            ['company' => 'Hyundai', 'name' => 'هیوندای سوناتا', 'model' => 'Sonata', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 0, 'powertrain' => 'بنزینی توربوشارژ', 'engine_displacement' => '2500 سی‌سی', 'drive_axle' => 'دیفرانسیل جلو', 'horse_power' => '191 اسب بخار', 'torque' => '246 نیوتون‌متر', 'acceleration' => '8.0 ثانیه'],
            ['company' => 'Hyundai', 'name' => 'هیوندای توسان', 'model' => 'Tucson', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 5, 'type' => 2, 'powertrain' => 'هیبریدی', 'engine_displacement' => '1600 سی‌سی', 'drive_axle' => 'چهار چرخ محرک', 'horse_power' => '230 اسب بخار', 'torque' => '350 نیوتون‌متر', 'acceleration' => '8.0 ثانیه'],

            // Kia
            ['company' => 'Kia', 'name' => 'کیا اسپورتاژ', 'model' => 'Sportage', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 5, 'type' => 4, 'powertrain' => 'هیبریدی', 'engine_displacement' => '1600 سی‌سی', 'drive_axle' => 'چهار چرخ محرک', 'horse_power' => '230 اسب بخار', 'torque' => '350 نیوتون‌متر', 'acceleration' => '8.2 ثانیه'],
            ['company' => 'Kia', 'name' => 'کیا سراتو', 'model' => 'Cerato', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 0, 'powertrain' => 'بنزینی', 'engine_displacement' => '2000 سی‌سی', 'drive_axle' => 'دیفرانسیل جلو', 'horse_power' => '152 اسب بخار', 'torque' => '192 نیوتون‌متر', 'acceleration' => '9.3 ثانیه'],

            // Renault
            ['company' => 'Renault', 'name' => 'رنو کولئوس', 'model' => 'Koleos', 'year' => 2023, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 2, 'powertrain' => 'بنزینی', 'engine_displacement' => '2500 سی‌سی', 'drive_axle' => 'چهار چرخ محرک', 'horse_power' => '171 اسب بخار', 'torque' => '233 نیوتون‌متر', 'acceleration' => '9.5 ثانیه'],
            ['company' => 'Renault', 'name' => 'رنو مگان', 'model' => 'Megane', 'year' => 2023, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 0, 'powertrain' => 'بنزینی توربوشارژ', 'engine_displacement' => '1300 سی‌سی', 'drive_axle' => 'دیفرانسیل جلو', 'horse_power' => '130 اسب بخار', 'torque' => '240 نیوتون‌متر', 'acceleration' => '10.2 ثانیه'],

            // Peugeot
            ['company' => 'Peugeot', 'name' => 'پژو ۲۰۷', 'model' => '207', 'year' => 2023, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 0, 'powertrain' => 'بنزینی', 'engine_displacement' => '1600 سی‌سی', 'drive_axle' => 'دیفرانسیل جلو', 'horse_power' => '113 اسب بخار', 'torque' => '150 نیوتون‌متر', 'acceleration' => '11.5 ثانیه'],
            ['company' => 'Peugeot', 'name' => 'پژو ۲۰۰۸', 'model' => '2008', 'year' => 2024, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 2, 'powertrain' => 'بنزینی توربوشارژ', 'engine_displacement' => '1200 سی‌سی', 'drive_axle' => 'دیفرانسیل جلو', 'horse_power' => '130 اسب بخار', 'torque' => '230 نیوتون‌متر', 'acceleration' => '9.1 ثانیه'],

            // Citroen
            ['company' => 'Citroen', 'name' => 'سیتروئن C3', 'model' => 'C3', 'year' => 2023, 'gearbox' => 'اتوماتیک', 'fuel_type' => 1, 'type' => 0, 'powertrain' => 'بنزینی', 'engine_displacement' => '1600 سی‌سی', 'drive_axle' => 'دیفرانسیل جلو', 'horse_power' => '115 اسب بخار', 'torque' => '150 نیوتون‌متر', 'acceleration' => '10.9 ثانیه'],
        ];

        $companyIds = Company::pluck('id', 'english_name');

        foreach ($cars as $car) {
            Car::updateOrCreate(
                [
                    'company_id' => $companyIds[$car['company']],
                    'name' => $car['name'],
                    'model' => $car['model'],
                ],
                [
                    'year' => $car['year'],
                    'gearbox' => $car['gearbox'],
                    'fuel_type' => $car['fuel_type'],
                    'type' => $car['type'],
                    'powertrain' => $car['powertrain'],
                    'engine_displacement' => $car['engine_displacement'],
                    'drive_axle' => $car['drive_axle'],
                    'horse_power' => $car['horse_power'],
                    'torque' => $car['torque'],
                    'acceleration' => $car['acceleration'],
                    'status' => 1,
                ]
            );
        }
    }
}
