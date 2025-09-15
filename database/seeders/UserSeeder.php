<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            //Owner 
            [
                'name' => 'Wenda',
                'email' => 'wenda@gmail.com',
                'email_verified_at' => null,
                'password' => Hash::make('wenda111'),
                'role' => 'owner',
                'verify_key' => Str::random(10)
            ],

            //Admin
            [
                'name' => 'Damar',
                'email' => 'damar@gmail.com',
                'email_verified_at' => null,
                'password' => Hash::make('damar111'),
                'role' => 'admin',
                'verify_key' => Str::random(10)
            ],
            [
                'name' => 'Wendy',
                'email' => 'wendy@gmail.com',
                'email_verified_at' => null,
                'password' => Hash::make('wendy111'),
                'role' => 'admin',
                'verify_key' => Str::random(10)
            ],




            //User
            [
                'name' => 'Kaleb',
                'email' => 'kaleb@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('kaleb111'),
                'role' => 'user',
                'verify_key' => Str::random(10)
            ],
            [
                'name' => 'Cinta',
                'email' => 'cinta@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('cinta111'),
                'role' => 'user',
                'verify_key' => Str::random(10)
            ],
            [
                'name' => 'Wisnu',
                'email' => 'wisnu@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('wisnu111'),
                'role' => 'user',
                'verify_key' => Str::random(10)
            ],


            //
            [
                'name' => 'Pelanggan 1',
                'email' => 'pelanggan1@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('plg111'),
                'role' => 'user',
                'verify_key' => Str::random(10)
            ],
            [
                'name' => 'Pelanggan 2',
                'email' => 'pelanggan2@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('plg111'),
                'role' => 'user',
                'verify_key' => Str::random(10)
            ],
            [
                'name' => 'Pelanggan 3',
                'email' => 'pelanggan3@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('plg111'),
                'role' => 'user',
                'verify_key' => Str::random(10)
            ],









             
        ]);
    }


}