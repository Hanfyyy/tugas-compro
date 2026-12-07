<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Kost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    private function own(Booking $booking): void
    {
        abort_unless($booking->kost->user_id === auth()->id(), 403);
    }

    public function index(Request $request)
    {
        $bookings = Booking::with(['user', 'kost'])
            ->whereHas('kost', fn ($q) => $q->where('user_id', $request->user()->id))
            ->latest()->paginate(10);

        return view('owner.bookings', compact('bookings'));
    }

    public function approve(Booking $booking)
    {
        $this->own($booking);

        $error = DB::transaction(function () use ($booking) {
            $b = Booking::whereKey($booking->id)->lockForUpdate()->first();
            if ($b->status !== 'pending') return 'Pengajuan ini sudah diproses.';

            $kost = Kost::whereKey($b->kost_id)->lockForUpdate()->first();
            if ($kost->available_rooms < 1) return 'Stok kamar habis, tidak bisa menyetujui.';

            $b->update(['status' => 'approved']);
            $kost->decrement('available_rooms');

            return null;
        });

        return back()->with($error ? 'error' : 'success', $error ?? 'Pengajuan disetujui, stok kamar berkurang 1.');
    }

    public function reject(Booking $booking)
    {
        $this->own($booking);

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }
        $booking->update(['status' => 'rejected']);

        return back()->with('success', 'Pengajuan ditolak.');
    }
}
