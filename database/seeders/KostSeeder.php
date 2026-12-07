<?php

namespace Database\Seeders;

use App\Models\Kost;
use App\Models\User;
use Illuminate\Database\Seeder;

class KostSeeder extends Seeder
{
    public function run(): void
    {
        $faker = fake('id_ID');
        $owners = User::where('role', 'pemilik')->get();
        $cities = ['Purwokerto', 'Yogyakarta', 'Semarang', 'Bandung', 'Surabaya'];
        $prefix = ['Kos Melati', 'Kos Mawar', 'Kos Anggrek', 'Kos Harmoni', 'Kos Sejahtera', 'Kos Nusantara', 'Kos Cempaka', 'Kos Bahagia', 'Kos Asri', 'Kos Mandiri'];

        foreach ($prefix as $i => $name) {
            $total = $faker->numberBetween(5, 20);
            Kost::create([
                'user_id' => $owners->random()->id,
                'name' => $name,
                'address' => $faker->streetAddress(),
                'city' => $faker->randomElement($cities),
                'type' => $faker->randomElement(['putra', 'putri', 'campur']),
                'price_per_month' => $faker->randomElement([450000, 600000, 750000, 900000, 1200000, 1500000]),
                'total_rooms' => $total,
                'available_rooms' => $faker->numberBetween(1, $total),
                'facilities' => $faker->randomElements(Kost::FACILITIES, $faker->numberBetween(3, 6)),
                'description' => 'Kos nyaman dan bersih, dekat kampus dan pusat kuliner. Jam malam pukul 22.00, dilarang membawa tamu menginap.',
                'status' => $i < 7 ? 'approved' : ($i === 7 ? 'rejected' : 'pending'),
            ]);
        }
    }
}
