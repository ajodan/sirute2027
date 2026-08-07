<?php

namespace Database\Seeders;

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

        $this->command->info('Membuat 100 data warga baru terdistribusi di RT 01, RT 02, RT 03, RT 04 (RW 13)...');

        $rts = ['RT 01', 'RT 02', 'RT 03', 'RT 04'];

        for ($i = 0; $i < 100; $i++) {
            $assignedRt = $rts[$i % 4];

            $user = \App\Models\User::create([
                'fullname' => $faker->name,
                'username' => $faker->unique()->userName,
                'email' => $faker->unique()->safeEmail,
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role_id' => $wargaRole->id,
                'no_hp' => $faker->phoneNumber,
                'alamat' => $faker->address,
                'status_aktif' => 'aktif',
                'rt' => $assignedRt,
            ]);

            \App\Models\WargaDetail::create([
                'user_id' => $user->id,
                'no_kk' => $faker->numerify('################'),
                // 'blok_rumah' => $faker->randomElement(['A', 'B', 'C', 'D']) . '-' . $faker->numberBetween(1, 50),
                'status_warga' => $faker->randomElement(['aktif', 'aktif', 'aktif', 'pindah', 'menunggak']),
                'rw' => 'RW 13',
                'rt' => $assignedRt,
            ]);
        }

        $this->command->info('Berhasil menambahkan 100 warga terdistribusi di RW 13 (RT 01, RT 02, RT 03, RT 04)!');
    }
}
