<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\Role::factory()
            ->count(3)
            ->sequence(
                ['name' => 'Админ'],
                ['name' => 'Ревизор'],
                ['name' => 'Директор'],
            )
            ->create();

        \App\Models\User::factory()->create([
            'name' => 'Админ',
            'login' => 'admin',
            'role_id' => '1',
            'password' => env('ADMIN_PASSWORD', 'password'),
            'open_password' => NULL,
        ]);

        \App\Models\User::factory()->create([
            'name' => 'Ревизор1',
            'login' => 'revizor1',
            'role_id' => '2',
            'password' => '294815',
            'open_password' => 294815,
        ]);

        \App\Models\StoreProducts::factory()
            ->count(3)
            ->sequence(
                [
                    'name' => 'Иммунитет к ревизору, который выдается на сутки.',
                    'description' => 'Описание. Lorem ipsum dolor, sit amet consectetur adipisicing elit.',
                    'cost' => 10,
                ],
                [
                    'name' => 'Совет от мастера игры.',
                    'description' => 'Описание. Lorem ipsum dolor, sit amet consectetur adipisicing elit.',
                    'cost' => 10,
                ],
                [
                    'name' => 'Выложим пост с вашей активностью в канал и группу КП.',
                    'description' => 'Описание. Lorem ipsum dolor, sit amet consectetur adipisicing elit.',
                    'cost' => 10,
                ],
            )
            ->create();

        \App\Models\CollegeImprovements::factory()
            ->count(2)
            ->sequence(
                [
                    'name' => 'Первичное отделение.',
                    'description' => 'Описание. Lorem ipsum dolor, sit amet consectetur adipisicing elit.',
                    'cost' => 10,
                ],
                [
                    'name' => 'Мастерская.',
                    'description' => 'Описание. Lorem ipsum dolor, sit amet consectetur adipisicing elit.',
                    'points_bonus' => 1.5,
                    'cost' => 10,
                ],
            )
            ->create();
    }
}
