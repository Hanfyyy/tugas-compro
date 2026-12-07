<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Kost;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = $request->user();
        $activeCount = $user->bookings()->whereIn('status', ['pending', 'approved'])->count();
        $pendingCount = $user->bookings()->where('status', 'pending')->count();
        $approvedCount = $user->bookings()->where('status', 'approved')->count();

        return view('user.dashboard', compact('user', 'activeCount', 'pendingCount', 'approvedCount'));
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'phone' => ['required', 'string', 'max:20'],
        ]);
        $user->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function index(Request $request)
    {
        $bookings = $request->user()->bookings()->with('kost.owner')->latest()->paginate(10);

        return view('user.bookings', compact('bookings'));
    }

    public function store(Request $request, Kost $kost)
    {
        $data = $request->validate([
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'duration_months' => ['required', 'integer', 'min:1', 'max:36'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        if ($kost->status !== 'approved' || $kost->available_rooms < 1) {
            return back()->with('error', 'Maaf, kos ini sudah tidak tersedia.');
        }

        Booking::create([
            'user_id' => $request->user()->id,
            'kost_id' => $kost->id,
            'start_date' => $data['start_date'],
            'duration_months' => $data['duration_months'],
            'total_price' => $kost->price_per_month * $data['duration_months'], // dihitung ulang di server
            'notes' => $data['notes'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->route('user.bookings')->with('success', 'Pengajuan sewa terkirim. Menunggu persetujuan pemilik.');
    }

    public function destroy(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan berstatus pending yang bisa dibatalkan.');
        }

        $booking->delete();

        return back()->with('success', 'Pengajuan sewa dibatalkan.');
    }
}
