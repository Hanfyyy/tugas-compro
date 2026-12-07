<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Kost;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $faker = fake('id_ID');
        $customers = User::where('role', 'pelanggan')->get();
        $kosts = Kost::where('status', 'approved')->get();

        // Hanya status pending / rejected agar stok kamar tidak berubah (approve dilakukan saat demo)
        foreach (range(1, 6) as $i) {
            $kost = $kosts->random();
            $dur = $faker->numberBetween(1, 12);
            Booking::create([
                'user_id' => $customers->random()->id,
                'kost_id' => $kost->id,
                'start_date' => now()->addDays($faker->numberBetween(3, 30))->toDateString(),
                'duration_months' => $dur,
                'total_price' => $kost->price_per_month * $dur,
                'notes' => $faker->boolean() ? 'Mohon info jam check-in.' : null,
                'status' => $i <= 4 ? 'pending' : 'rejected',
            ]);
        }
    }
}
