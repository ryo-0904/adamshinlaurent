<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class CartsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // データを一度クリアする
        DB::table('carts')->truncate();

        // データを登録する
        DB::table('carts')->insert([
            [
                'carts_quantity' => 1,
                'item_id' => '1',
                'item_option_id' => '1',
                'user_id' => '1',
                'created_at' => now(),
                'updated_at' => now()
            ],

        ]);
    }
}
