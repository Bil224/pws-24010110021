<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $districts = [
            [
                'city_code' => '63.71',
                'code' => '63.71.01',
                'name' => 'Banjarmasin Selatan',
            ],
            [
                'city_code' => '63.71',
                'code' => '63.71.02',
                'name' => 'Banjarmasin Utara',
            ],
            [
                'city_code' => '63.72',
                'code' => '63.72.01',
                'name' => 'Landasan Ulin',
            ],
            [
                'city_code' => '63.72',
                'code' => '63.72.02',
                'name' => 'Cempaka',
            ],
            [
                'city_code' => '63.03',
                'code' => '63.03.01',
                'name' => 'Aluh-Aluh',
            ],
            [
                'city_code' => '63.03',
                'code' => '63.03.02',
                'name' => 'Aranio',
            ],
            [
                'city_code' => '63.04',
                'code' => '63.04.01',
                'name' => 'Tabunganen',
            ],
            [
                'city_code' => '63.04',
                'code' => '63.04.02',
                'name' => 'Tamban',
            ],
        ];

        foreach ($districts as $district) {
            $city = City::where('code', $district['city_code'])->firstOrFail();

            District::updateOrCreate(
                ['code' => $district['code']],
                [
                    'city_id' => $city->id,
                    'name' => $district['name'],
                ]
            );
        }
    }
}
