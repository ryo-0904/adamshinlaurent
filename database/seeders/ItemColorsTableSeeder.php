<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class ItemColorsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // データを一度クリアする
        DB::table('item_colors')->truncate();

        // データを登録する
        DB::table('item_colors')->insert([
            ['id' => '1','name' => 'Black','is_valid' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => '2','name' => 'White','is_valid' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => '3','name' => 'Red','is_valid' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => '4','name' => 'Blue','is_valid' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => '5','name' => 'Green','is_valid' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
