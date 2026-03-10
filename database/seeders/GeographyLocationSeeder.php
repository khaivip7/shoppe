<?php

namespace Database\Seeders;

use App\Models\Ward;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Province;
use Illuminate\Support\Facades\Schema;

class GeographyLocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            Schema::disableForeignKeyConstraints();
            DB::table('wards')->truncate();
            DB::table('provinces')->truncate();
            Schema::enableForeignKeyConstraints();
            DB::transaction(function () {
            $json = file_get_contents(database_path('data/address/address.json'));
            $data = json_decode($json, true);
            $wards = [];
            foreach ($data as $provinceData) {
                $province = Province::create(
                    [
                        'province_name' => $provinceData['name'],
                    ]
                );
                foreach ($provinceData['wards'] as $ward) {
                    $wards[] = [
                        'province_id' => $province->id,
                        'ward_name' => $ward['name'],
                    ];
                }
            }
            DB::table('wards')->insert($wards);
        });
    }
}
