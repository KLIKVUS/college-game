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
        \App\Models\User::factory()->create([
            'name' => 'Антон Николаевич',
            'login' => 'Aktuganov',
            'role_id' => '1',
            'password' => '128456',
            'open_password' => 128456,
        ]);

        \App\Models\User::factory()->create([
            'name' => 'Никита',
            'login' => 'Mac_i_tochka',
            'role_id' => '1',
            'password' => '228052',
            'open_password' => 228052,
        ]);

        \App\Models\User::factory()->create([
            'name' => 'Лиля',
            'login' => 'ryabyh',
            'role_id' => '1',
            'password' => '128345',
            'open_password' => 128345,
        ]);

        \App\Models\User::factory()->create([
            'name' => 'Андрей Лебедев',
            'login' => 'Lebedev',
            'role_id' => '1',
            'password' => '160906',
            'open_password' => 160906,
        ]);

        
    }
}
