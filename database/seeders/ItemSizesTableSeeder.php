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
            ['name' => 'S','is_valid' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'M','is_valid' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'L','is_valid' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'XL','is_valid' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Free','is_valid' => true, 'created_at' => now(), 'updated_at' => now()]
        ]);
    }
}
