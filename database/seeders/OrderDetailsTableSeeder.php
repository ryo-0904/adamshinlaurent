<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class OrderDetailsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // データを一度クリアする
        DB::table('order_details')->truncate();

        // データを登録する
        DB::table('order_details')->insert([
            [
                'order_quantity' => 1,
                'before_tax_purchase_price' => 20000,
                'purchase_price' => 22000,
                'item_option_id' => 12,
                'order_id' => 1,
                'created_at' => now(), 
                'updated_at' => now()
            ],
            [
                'order_quantity' => 1,
                'before_tax_purchase_price' => 10000,
                'purchase_price' => 11000,
                'item_option_id' => 1,
                'order_id' => 1,
                'created_at' => now(), 
                'updated_at' => now()
            ],
            [
                'order_quantity' => 1,
                'before_tax_purchase_price' => 10000,
                'purchase_price' => 11000,
                'item_option_id' => 2,
                'order_id' => 2,
                'created_at' => now(), 
                'updated_at' => now()
            ],
            
        ]);
    }
}
