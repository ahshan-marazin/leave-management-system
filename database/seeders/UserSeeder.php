<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
         DB::table('users')->insert([
            [
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('123456'),
                'role' => 'Admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Employee',
                'email' => 'ahshan@gmail.com',
                'password' => Hash::make('123456'),
                'role' => 'Employee',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
