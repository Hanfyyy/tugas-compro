<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KostController extends Controller
{
    public function index(Request $request)
    {
        $kosts = Kost::with('owner')
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->orderByRaw("FIELD(status,'pending','approved','rejected')")
            ->latest()->paginate(10)->withQueryString();

        return view('admin.kosts', compact('kosts'));
    }

    public function approve(Kost $kost)
    {
        $kost->update(['status' => 'approved']);

        return back()->with('success', "Kos \"{$kost->name}\" disetujui dan tayang di katalog.");
    }

    public function reject(Kost $kost)
    {
        $kost->update(['status' => 'rejected']);

        return back()->with('success', "Kos \"{$kost->name}\" ditolak / dinonaktifkan.");
    }

    public function destroy(Kost $kost)
    {
        if ($kost->image) Storage::disk('public')->delete($kost->image);
        $kost->delete();

        return back()->with('success', 'Kos dihapus permanen.');
    }
}
