<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\MediaSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
      $this->call([
          RoleSeeder::class,
          UserSeeder::class,
          // MediaSeeder::class
      ]);
        // \App\Models\User::factory(30)->create();
    }
}
