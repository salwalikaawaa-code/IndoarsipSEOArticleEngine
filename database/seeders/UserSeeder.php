<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
            ['email' => 'salwalika04@gmail.com'],
            [
                'name' => 'Salwalika',
                'email' => 'salwalika04@gmail.com',
                'password' => Hash::make('salwalika04'),
            ]
        );
}
}
