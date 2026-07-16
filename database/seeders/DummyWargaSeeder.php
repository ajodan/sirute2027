<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DummyWargaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');
        $wargaRole = \App\Models\Role::where('name', 'warga')->first();

        if (!$wargaRole) {
            $this->command->error('Role warga belum ada di database.');
            return;
        }

        $this->command->info('Membuat 99 data warga baru...');

        for ($i = 0; $i < 99; $i++) {
            $user = \App\Models\User::create([
                'fullname' => $faker->name,
                'username' => $faker->unique()->userName,
                'email' => $faker->unique()->safeEmail,
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role_id' => $wargaRole->id,
                'no_hp' => $faker->phoneNumber,
                'alamat' => $faker->address,
                'status_aktif' => 'aktif',
            ]);

            \App\Models\WargaDetail::create([
                'user_id' => $user->id,
                'no_kk' => $faker->numerify('################'),
                'blok_rumah' => $faker->randomElement(['A', 'B', 'C', 'D']) . '-' . $faker->numberBetween(1, 100),
                'status_warga' => $faker->randomElement(['aktif', 'aktif', 'aktif', 'pindah', 'menunggak']), // dominan aktif
            ]);
        }

        $this->command->info('Berhasil menambahkan 99 warga baru!');
    }
}
