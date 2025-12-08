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
                'password' => Hash::make('admin'),
                'role_group_id' => 1,

            ],
            [
                'name_engaged' => 'Danudiraja & Alexandria',
                'name' => 'Client',
                'email' => 'client@gmail.com',
                'password' => Hash::make('client'),
                'role_group_id' => 2,

            ],
        ];
        User::insert($posts);
    }
}
