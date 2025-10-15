<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class ItemOptionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // データを一度クリアする
        DB::table('item_options')->truncate();

        // データを登録する
        DB::table('item_options')->insert([
            [
                'id' => '1',
                'item_quantity' => 100,
                'is_displayable' => true,
                'display_order' => 1,
                'color_id' => '1',
                'size_id' => '1',
                'item_id' => '1',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => '2',
                'item_quantity' => 100,
                'is_displayable' => true,
                'display_order' => 1,
                'color_id' => '1',
                'size_id' => '2',
                'item_id' => '1',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => '3',
                'item_quantity' => 100,
                'is_displayable' => true,
                'display_order' => 1,
                'color_id' => '1',
                'size_id' => '3',
                'item_id' => '1',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => '4',
                'item_quantity' => 100,
                'is_displayable' => true,
                'display_order' => 1,
                'color_id' => '1',
                'size_id' => '1',
                'item_id' => '2',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => '5',
                'item_quantity' => 100,
                'is_displayable' => true,
                'display_order' => 1,
                'color_id' => '1',
                'size_id' => '2',
                'item_id' => '2',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => '6',
                'item_quantity' => 100,
                'is_displayable' => true,
                'display_order' => 1,
                'color_id' => '1',
                'size_id' => '3',
                'item_id' => '2',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => '7',
                'item_quantity' => 100,
                'is_displayable' => true,
                'display_order' => 1,
                'color_id' => '2',
                'size_id' => '1',
                'item_id' => '2',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => '8',
                'item_quantity' => 100,
                'is_displayable' => true,
                'display_order' => 1,
                'color_id' => '2',
                'size_id' => '2',
                'item_id' => '2',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => '9',
                'item_quantity' => 100,
                'is_displayable' => true,
                'display_order' => 1,
                'color_id' => '2',
                'size_id' => '3',
                'item_id' => '2',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => '10',
                'item_quantity' => 100,
                'is_displayable' => true,
                'display_order' => 1,
                'color_id' => '2',
                'size_id' => '1',
                'item_id' => '2',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => '11',
                'item_quantity' => 100,
                'is_displayable' => true,
                'display_order' => 1,
                'color_id' => '1',
                'size_id' => '5',
                'item_id' => '3',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => '12',
                'item_quantity' => 100,
                'is_displayable' => true,
                'display_order' => 1,
                'color_id' => '2',
                'size_id' => '5',
                'item_id' => '3',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => '13',
                'item_quantity' => 100,
                'is_displayable' => true,
                'display_order' => 1,
                'color_id' => '3',
                'size_id' => '5',
                'item_id' => '3',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => '14',
                'item_quantity' => 100,
                'is_displayable' => true,
                'display_order' => 1,
                'color_id' => '4',
                'size_id' => '5',
                'item_id' => '3',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
