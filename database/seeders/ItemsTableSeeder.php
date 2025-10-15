<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class ItemsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // データを一度クリアする
        DB::table('items')->truncate();

        // データを登録する
        DB::table('items')->insert([
            [
                'id' => '1',
                'name' => 'ヘビィウェイトヴィンテージスウェット',
                'sales_price' => 11000,
                'before_tax_price' => 10000,
                'published_date' => '2025-10-01',
                'display_end_date' => '2025-11-30',
                'is_displayable' => true, 
                'description' => '厚みのある生地がヴィンテージ加工された高級感のあるスウェットです。',
                'memo' => '',
                'item_sex' => 'メンズ',
                'category_id' => '1',
                'created_at' => now(), 
                'updated_at' => now()
            ],
            [
                'id' => '2',
                'name' => 'ヴィンテージフェードワイドバギーデニムパンツ',
                'sales_price' => 16500,
                'before_tax_price' => 15000,
                'published_date' => '2025-10-01',
                'display_end_date' => null,
                'is_displayable' => true, 
                'description' => '厚みのある生地がヴィンテージ加工された高級感のあるパンツです。',
                'memo' => '',
                'item_sex' => 'メンズ',
                'category_id' => '2',
                'created_at' => now(), 
                'updated_at' => now()
            ],
            [
                'id' => '3',
                'name' => '2wayスクエアトート',
                'sales_price' => 22000,
                'before_tax_price' => 20000,
                'published_date' => '2025-10-01',
                'display_end_date' => '2025-11-30',
                'is_displayable' => false, 
                'description' => 'バッグの紹介文が入ります。',
                'memo' => 'ここはメモ欄です。',
                'item_sex' => 'ウィメンズ',
                'category_id' => '5',
                'created_at' => now(), 
                'updated_at' => now()
            ],
        ]);
    }
}
