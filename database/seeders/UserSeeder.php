<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            // Superadmin / Pengurus RW 13 (Memantau semua RT)
            [
                'username' => 'superadmin',
                'fullname' => 'Ketua RW 13 (Superadmin)',
                'email' => 'rw13@blokc.web.id',
                'password' => bcrypt('password'),
                'role_id' => 1,
                'rt' => null,
            ],
            // Bendahara RW 13 (Memantau seluruh keuangan RT di RW 13)
            [
                'username' => 'bendahara',
                'fullname' => 'Bendahara RW 13',
                'email' => 'bendahara@blokc.web.id',
                'password' => bcrypt('password'),
                'role_id' => 2,
                'rt' => null,
            ],
            // Bendahara RT 01
            [
                'username' => 'bendahara01',
                'fullname' => 'Bendahara RT 01',
                'email' => 'bendahara01@blokc.web.id',
                'password' => bcrypt('password'),
                'role_id' => 5,
                'rt' => 'RT 01',
            ],
            // Bendahara RT 02
            [
                'username' => 'bendahara02',
                'fullname' => 'Bendahara RT 02',
                'email' => 'bendahara02@blokc.web.id',
                'password' => bcrypt('password'),
                'role_id' => 5,
                'rt' => 'RT 02',
            ],
            // Bendahara RT 03
            [
                'username' => 'bendahara03',
                'fullname' => 'Bendahara RT 03',
                'email' => 'bendahara03@blokc.web.id',
                'password' => bcrypt('password'),
                'role_id' => 5,
                'rt' => 'RT 03',
            ],
            // Bendahara RT 04
            [
                'username' => 'bendahara04',
                'fullname' => 'Bendahara RT 04',
                'email' => 'bendahara04@blokc.web.id',
                'password' => bcrypt('password'),
                'role_id' => 5,
                'rt' => 'RT 04',
            ],
            // Admin Ketua RT 01
            [
                'username' => 'admin',
                'fullname' => 'Ketua RT 01 / RW 13',
                'email' => 'rt01@blokc.web.id',
                'password' => bcrypt('password'),
                'role_id' => 3,
                'rt' => 'RT 01',
            ],
            // Admin Ketua RT 02
            [
                'username' => 'rt02',
                'fullname' => 'Ketua RT 02 / RW 13',
                'email' => 'rt02@blokc.web.id',
                'password' => bcrypt('password'),
                'role_id' => 3,
                'rt' => 'RT 02',
            ],
            // Admin Ketua RT 03
            [
                'username' => 'rt03',
                'fullname' => 'Ketua RT 03 / RW 13',
                'email' => 'rt03@blokc.web.id',
                'password' => bcrypt('password'),
                'role_id' => 3,
                'rt' => 'RT 03',
            ],
            // Admin Ketua RT 04
            [
                'username' => 'rt04',
                'fullname' => 'Ketua RT 04 / RW 13',
                'email' => 'rt04@blokc.web.id',
                'password' => bcrypt('password'),
                'role_id' => 3,
                'rt' => 'RT 04',
            ],
        ];

        foreach ($users as $userData) {
            $rtTarget = $userData['rt'];

            $user = \App\Models\User::updateOrCreate(
                ['username' => $userData['username']],
                $userData
            );

            if ($user->role_id == 4) { // Warga
                \App\Models\WargaDetail::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'no_kk' => '320101' . rand(10000000, 99999999),
                        //    'blok_rumah' => 'Blok ' . chr(rand(65, 68)) . rand(1, 20),
                        'status_warga' => 'aktif',
                        'rw' => 'RW 13',
                        'rt' => $rtTarget ?? 'RT 01',
                    ]
                );
            }
        }
    }
}
