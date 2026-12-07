<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Kost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KostController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string'],
            'city' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:putra,putri,campur'],
            'price_per_month' => ['required', 'numeric', 'min:0'],
            'total_rooms' => ['required', 'integer', 'min:1'],
            'available_rooms' => ['required', 'integer', 'min:0', 'lte:total_rooms'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['in:'.implode(',', Kost::FACILITIES)],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function own(Kost $kost): void
    {
        abort_unless($kost->user_id === auth()->id(), 403);
    }

    public function index(Request $request)
    {
        $kosts = $request->user()->kosts()->latest()->paginate(10);

        return view('owner.kosts.index', compact('kosts'));
    }

    public function create()
    {
        return view('owner.kosts.form', ['kost' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('kosts', 'public');
        }
        $data['user_id'] = $request->user()->id;
        $data['status'] = 'pending';
        $data['facilities'] = $data['facilities'] ?? [];

        Kost::create($data);

        return redirect()->route('owner.kosts.index')->with('success', 'Kos ditambahkan. Menunggu verifikasi admin.');
    }

    public function edit(Kost $kost)
    {
        $this->own($kost);

        return view('owner.kosts.form', compact('kost'));
    }

    public function update(Request $request, Kost $kost)
    {
        $this->own($kost);
        $data = $request->validate($this->rules());

        if ($request->hasFile('image')) {
            if ($kost->image) Storage::disk('public')->delete($kost->image);
            $data['image'] = $request->file('image')->store('kosts', 'public');
        } else {
            unset($data['image']);
        }
        $data['facilities'] = $data['facilities'] ?? [];

        // Kos yang ditolak kembali ke antrean verifikasi setelah diperbaiki
        if ($kost->status === 'rejected') $data['status'] = 'pending';

        $kost->update($data);

        return redirect()->route('owner.kosts.index')->with('success', 'Data kos diperbarui.');
    }

    public function destroy(Kost $kost)
    {
        $this->own($kost);
        if ($kost->image) Storage::disk('public')->delete($kost->image);
        $kost->delete();

        return back()->with('success', 'Kos dihapus.');
    }
}
