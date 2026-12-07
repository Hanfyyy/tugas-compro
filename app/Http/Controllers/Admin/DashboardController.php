<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Kost;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'pelanggan' => User::where('role', 'pelanggan')->count(),
            'pemilik' => User::where('role', 'pemilik')->count(),
            'kos' => Kost::count(),
            'kos_pending' => Kost::where('status', 'pending')->count(),
            'transaksi' => Booking::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
