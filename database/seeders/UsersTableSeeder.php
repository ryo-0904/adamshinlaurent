<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // データを一度クリアする
        DB::table('users')->truncate();

        // データを登録する
        DB::table('users')->insert([
            [
                'id' => '1',
                'family_name' => '山田',
                'first_name' => '太郎',
                'email' => 'y.taro@sample.com',
                'password' => Hash::make('password'),
                'sex' => '男性',
                'date_of_birth' => '1995-05-05',
                'country' => '日本',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => '2',
                'family_name' => '鈴木',
                'first_name' => '二郎',
                'email' => 'j.suzuki@sample.com',
                'password' => Hash::make('password'),
                'sex' => '無回答',
                'date_of_birth' => '1990-01-16',
                'country' => '日本',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
        ]);
    }
}
