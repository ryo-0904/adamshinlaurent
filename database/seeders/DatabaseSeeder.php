<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(ItemsTableSeeder::class);
        $this->call(ItemCategoriesTableSeeder::class);
        $this->call(ItemImagesTableSeeder::class);
        $this->call(ItemOptionsTableSeeder::class);
        $this->call(ItemSizesTableSeeder::class);
        $this->call(ItemColorsTableSeeder::class);
        $this->call(OrderDetailsTableSeeder::class);
        $this->call(OrdersTableSeeder::class);
        $this->call(OrderStatusesTableSeeder::class);
        $this->call(UsersTableSeeder::class);
        $this->call(CartsTableSeeder::class);
    }
}
