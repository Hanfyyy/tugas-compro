<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $bookings = Booking::whereHas('kost', fn ($q) => $q->where('user_id', $user->id));

        $stats = [
            'total_kos' => $user->kosts()->count(),
            'kamar_tersedia' => (int) $user->kosts()->sum('available_rooms'),
            'pending' => (clone $bookings)->where('status', 'pending')->count(),
            'pendapatan' => (float) (clone $bookings)->where('status', 'approved')->sum('total_price'),
        ];

        return view('owner.dashboard', compact('stats'));
    }
}
