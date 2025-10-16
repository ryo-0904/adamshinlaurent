<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class ItemCategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // データを一度クリアする
        DB::table('item_categories')->truncate();
        
        // データを登録する
        DB::table('item_categories')->insert([
            ['id' => '1','name' => 'トップス','is_valid' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => '2','name' => 'ボトムス','is_valid' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => '3','name' => 'アウター','is_valid' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => '4','name' => 'バッグ','is_valid' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => '5','name' => 'アクセサリー','is_valid' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
