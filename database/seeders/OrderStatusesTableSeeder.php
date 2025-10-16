<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class OrderStatusesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // データを一度クリアする
        DB::table('orders_statuses')->truncate();
        
        // データを登録する
        DB::table('orders_statuses')->insert([
            ['id' => '1','name' => '注文中','is_valid' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => '2','name' => '発送準備中','is_valid' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => '3','name' => '発送中','is_valid' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => '4','name' => '発送完了','is_valid' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => '5','name' => 'キャンセル','is_valid' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
