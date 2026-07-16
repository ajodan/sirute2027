<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'username' => 'superadmin',
                'fullname' => 'Super Admin',
                'email' => 'superadmin@manage-rt.test',
                'password' => bcrypt('password'),
                'role_id' => 1,
            ],
            [
                'username' => 'bendahara',
                'fullname' => 'Bendahara RT',
                'email' => 'bendahara@manage-rt.test',
                'password' => bcrypt('password'),
                'role_id' => 2,
            ],
            [
                'username' => 'admin',
                'fullname' => 'Ketua RT',
                'email' => 'rt@manage-rt.test',
                'password' => bcrypt('password'),
                'role_id' => 3,
            ],
            [
                'username' => 'warga1',
                'fullname' => 'Warga Pertama',
                'email' => 'warga1@manage-rt.test',
                'password' => bcrypt('password'),
                'role_id' => 4,
            ]
        ];

        foreach ($users as $user) {
            \App\Models\User::create($user);
        }
    }
}
