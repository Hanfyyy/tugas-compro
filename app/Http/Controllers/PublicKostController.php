<?php

namespace App\Http\Controllers;

use App\Models\Kost;
use Illuminate\Http\Request;

class PublicKostController extends Controller
{
    public function home()
    {
        $featured = Kost::available()->latest()->take(6)->get();

        return view('kost.home', compact('featured'));
    }

    public function index(Request $request)
    {
        $kosts = Kost::available()
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$v}%")
                ->orWhere('city', 'like', "%{$v}%")
                ->orWhere('address', 'like', "%{$v}%")))
            ->when($request->type, fn ($q, $v) => $q->where('type', $v))
            ->when($request->min_price, fn ($q, $v) => $q->where('price_per_month', '>=', $v))
            ->when($request->max_price, fn ($q, $v) => $q->where('price_per_month', '<=', $v))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('kost.index', compact('kosts'));
    }

    public function show(Kost $kost)
    {
        $user = auth()->user();
        $canSee = $kost->status === 'approved'
            || ($user && ($user->isAdmin() || $user->id === $kost->user_id));
        abort_unless($canSee, 404);

        // Simpan tujuan agar setelah login kembali ke halaman kos ini
        if (! $user) {
            session()->put('url.intended', url()->current());
        }

        $kost->load('owner');

        return view('kost.show', compact('kost'));
    }
}
