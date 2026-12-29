<?php

namespace Database\Seeders;

use App\Models\{Area, Category, City, Country, State, Subcategory};
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $india = Country::firstOrCreate(['name' => 'India']);
        $places = [
            'Maharashtra' => ['Mumbai' => ['Andheri', 'Bandra'], 'Pune' => ['Kothrud', 'Baner']],
            'Karnataka' => ['Bengaluru' => ['Indiranagar', 'Whitefield']],
        ];
        foreach ($places as $stateName => $cities) {
            $state = State::firstOrCreate(['country_id' => $india->id, 'name' => $stateName]);
            foreach ($cities as $cityName => $areas) {
                $city = City::firstOrCreate(['slug' => Str::slug($cityName)], ['state_id' => $state->id, 'name' => $cityName]);
                foreach ($areas as $area) {
                    Area::firstOrCreate(['city_id' => $city->id, 'name' => $area]);
                }
            }
        }

        $categories = [
            'Electronics' => ['Mobiles', 'Laptops'],
            'Vehicles' => ['Cars', 'Bikes'],
            'Home Services' => ['Cleaning', 'Plumbing'],
        ];
        foreach ($categories as $name => $subs) {
            $category = Category::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name]);
            foreach ($subs as $sub) {
                Subcategory::firstOrCreate(['category_id' => $category->id, 'name' => $sub]);
            }
        }
    }
}
