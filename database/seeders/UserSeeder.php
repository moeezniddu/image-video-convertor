<?php

namespace Database\Seeders;

use Faker\Factory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
      $faker = Factory::create();
      $user = User::create(['id' => 1, 'first_name' => $faker->name, 'last_name' => $faker->name, 'email' => 'user@user.com', 'password' => Hash::make('1234567890') ]);
      $user->assignRole(User::USER);

      $user = User::create(['id' => 2, 'first_name' => $faker->name, 'last_name' => $faker->name, 'email' => 'admin@admin.com', 'password' => Hash::make('1234567890') ]);
      $user->assignRole(User::ADMIN);
    }
}
