<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class ItemSizesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // データを一度クリアする
        DB::table('item_sizes')->truncate();

        // データを登録する
        DB::table('item_sizes')->insert([
            ['id' => '1','name' => 'S','is_valid' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => '2','name' => 'M','is_valid' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => '3','name' => 'L','is_valid' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => '4','name' => 'XL','is_valid' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => '5','name' => 'Free','is_valid' => true, 'created_at' => now(), 'updated_at' => now()]
        ]);
    }
}
