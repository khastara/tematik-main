<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name', 'value' => ''],
            ['key' => 'description', 'value' => ''],
            ['key' => 'logo', 'value' => ''],
            ['key' => 'email', 'value' => ''],
            ['key' => 'phone', 'value' => ''],
            ['key' => 'address', 'value' => ''],
            ['key' => 'koordinat', 'value' => ''],
            ['key' => 'instagram', 'value' => ''],
            ['key' => 'youtube', 'value' => ''],
            ['key' => 'twitter', 'value' => ''],
            ['key' => 'facebook', 'value' => ''],
        ];
 
        \App\Models\Setting::upsert($settings,['key'],['value']);

        // $fileContentsProvince = file(database_path('seeders/indonesia/provinsi.csv'));
        // $fileContentsRegion = file(database_path('seeders/indonesia/kabupaten_kota.csv'));

        // foreach ($fileContentsProvince as $line) {
        //     $data = str_getcsv($line);
        //     \App\Models\Province::create([
        //         'id' => $data[0],
        //         'name' => $data[1]
        //     ]);
        // }

        // foreach ($fileContentsRegion as $line) {
        //     $data = str_getcsv($line);
        //     $ids = explode(".",$data[0]);
        //     \App\Models\Region::create([
        //         'province_id' => $ids[0],
        //         'name' => $data[1]
        //     ]);
        // }
    }
}
