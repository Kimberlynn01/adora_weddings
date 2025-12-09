<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posts =[
            [
                'name_engaged' => NULL,
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'phone' => '6289523060189',
                'password' => Hash::make('admin'),
                'role_group_id' => 1,

            ],
            [
                'name_engaged' => 'Danudiraja & Alexandria',
                'name' => 'Client',
                'email' => 'client@gmail.com',
                'phone' => '6289523060189',
                'password' => Hash::make('client'),
                'role_group_id' => 2,

            ],
            [
                'name_engaged' => 'Alexandria & Danudiraja',
                'name' => 'Client2',
                'email' => 'client2@gmail.com',
                'phone' => '6289523060189',
                'password' => Hash::make('client2'),
                'role_group_id' => 2,

            ],
        ];
        User::insert($posts);
    }
}
