<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $faker = fake('id_ID');

        User::create(['name' => 'Admin Kos', 'email' => 'admin@kos.test', 'phone' => '081200000000', 'password' => 'password', 'role' => 'admin']);

        foreach (range(1, 3) as $i) {
            User::create(['name' => $faker->name(), 'email' => "pemilik{$i}@kos.test", 'phone' => '0812'.$faker->numerify('########'), 'password' => 'password', 'role' => 'pemilik']);
        }

        foreach (range(1, 5) as $i) {
            User::create(['name' => $faker->name(), 'email' => "pelanggan{$i}@kos.test", 'phone' => '0857'.$faker->numerify('########'), 'password' => 'password', 'role' => 'pelanggan']);
        }
    }
}
