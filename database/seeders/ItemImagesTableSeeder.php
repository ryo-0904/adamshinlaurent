<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class ItemImagesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // データを一度クリアする
        DB::table('item_images')->truncate();

        // データを登録する
        DB::table('item_images')->insert([
            [
                'image' => 'images/SampleImage_01.png',
                'image_alt' => 'sample画像1',
                'display_order'  => '1',
                'item_id' => '1',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'image' => 'images/SampleImage_02.png',
                'image_alt' => 'sample画像2',
                'display_order'  => '2',
                'item_id' => '1',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'image' => 'images/SampleImage_03.png',
                'image_alt' => 'sample画像3',
                'display_order'  => '1',
                'item_id' => '2',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'image' => 'images/SampleImage_04.png',
                'image_alt' => 'sample画像4',
                'display_order'  => '1',
                'item_id' => '3',
                'created_at' => now(),
                'updated_at' => now()
            ],
            
        ]);
    }
}
