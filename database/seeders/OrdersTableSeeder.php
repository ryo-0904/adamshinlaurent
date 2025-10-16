<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class OrdersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // データを一度クリアする
        DB::table('orders')->truncate();

        // データを登録する
        DB::table('orders')->insert([
            [
                'id' => 1,
                'before_tax_purchase_price' => 30000,
                'purchase_price' => 33000,
                'post_code' => '100-0001',
                'order_address' => '東京都千代田区千代田1-1',
                'family_name' => '山田',
                'first_name' => '太郎',
                'memo' => null,
                'user_id' => 1,
                'order_status_id' => 1,
                'created_at' => now(), 
                'updated_at' => now()
            ],
            [
                'id' => 2,
                'before_tax_purchase_price' => 10000,
                'purchase_price' => 11000,
                'post_code' => '100-0001',
                'order_address' => '東京都千代田区千代田1-1',
                'family_name' => '山田',
                'first_name' => '太郎',
                'memo' => null,
                'user_id' => 1,
                'order_status_id' => 3,
                'created_at' => now(), 
                'updated_at' => now()
            ],
            
        ]);
    }
}
