<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posts = [
            // Admin Permissions
            [
                'name' => 'Manage Users',
                'slug' => 'manage_users',
            ],
            [
                'name' => 'Manage Folder',
                'slug' => 'manage_folder',
            ],
            [
                'name' => 'Manage Photo',
                'slug' => 'manage_photo',
            ],
            [
                'name' => 'Manage URL',
                'slug' => 'manage_url',
            ],
            [
                'name' => 'Manage Gallery',
                'slug' => 'manage_gallery',
            ],

            // Client Permissions
            [
                'name' => 'Create Folder',
                'slug' => 'create_folder',
            ],
            [
                'name' => 'Upload Photo',
                'slug' => 'upload_photo',
            ],
            [
                'name' => 'Manage QR Code',
                'slug' => 'manage_qr_code',
            ],


            // Role Management Permissions
            [
                'name' => 'Manage Roles',
                'slug' => 'manage_roles',
            ],
        ];

        DB::table('role_permission')->insert($posts);
    }
}
