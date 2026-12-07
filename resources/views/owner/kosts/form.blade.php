@php $editing = (bool) $kost; @endphp
<x-main-layout :title="$editing ? 'Edit Kos' : 'Tambah Kos'">
    <h1 class="text-2xl font-bold mb-4">{{ $editing ? 'Edit Kos' : 'Tambah Kos Baru' }}</h1>

    <form method="POST" enctype="multipart/form-data"
          action="{{ $editing ? route('owner.kosts.update', $kost) : route('owner.kosts.store') }}"
          class="bg-white border rounded-xl p-6 grid md:grid-cols-2 gap-4 max-w-4xl">
        @csrf
        @if($editing) @method('PUT') @endif

        <div class="md:col-span-2">
            <label class="text-sm font-medium">Nama Kos</label>
            <input type="text" name="name" value="{{ old('name', $kost->name ?? '') }}" required class="w-full rounded-lg border-gray-300">
        </div>
        <div class="md:col-span-2">
            <label class="text-sm font-medium">Alamat Lengkap</label>
            <textarea name="address" rows="2" required class="w-full rounded-lg border-gray-300">{{ old('address', $kost->address ?? '') }}</textarea>
        </div>
        <div>
            <label class="text-sm font-medium">Kota / Kabupaten</label>
            <input type="text" name="city" value="{{ old('city', $kost->city ?? '') }}" required class="w-full rounded-lg border-gray-300">
        </div>
        <div>
            <label class="text-sm font-medium">Tipe</label>
            <select name="type" class="w-full rounded-lg border-gray-300" required>
                @foreach(['putra' => 'Putra', 'putri' => 'Putri', 'campur' => 'Campur'] as $v => $l)
                    <option value="{{ $v }}" @selected(old('type', $kost->type ?? '') === $v)>{{ $l }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-sm font-medium">Harga per Bulan (Rp)</label>
            <input type="number" name="price_per_month" min="0" value="{{ old('price_per_month', isset($kost) ? (int) $kost->price_per_month : '') }}" required class="w-full rounded-lg border-gray-300">
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="text-sm font-medium">Total Kamar</label>
                <input type="number" name="total_rooms" min="1" value="{{ old('total_rooms', $kost->total_rooms ?? '') }}" required class="w-full rounded-lg border-gray-300">
            </div>
            <div>
                <label class="text-sm font-medium">Kamar Tersedia</label>
                <input type="number" name="available_rooms" min="0" value="{{ old('available_rooms', $kost->available_rooms ?? '') }}" required class="w-full rounded-lg border-gray-300">
            </div>
        </div>

        <div class="md:col-span-2">
            <label class="text-sm font-medium">Fasilitas</label>
            <div class="flex flex-wrap gap-3 mt-1">
                @foreach(\App\Models\Kost::FACILITIES as $f)
                    <label class="inline-flex items-center gap-1.5 text-sm">
                        <input type="checkbox" name="facilities[]" value="{{ $f }}" class="rounded border-gray-300"
                               @checked(in_array($f, old('facilities', $kost->facilities ?? [])))> {{ $f }}
                    </label>
                @endforeach
            </div>
        </div>

        <div class="md:col-span-2">
            <label class="text-sm font-medium">Deskripsi & Aturan</label>
            <textarea name="description" rows="4" class="w-full rounded-lg border-gray-300">{{ old('description', $kost->description ?? '') }}</textarea>
        </div>

        <div class="md:col-span-2">
            <label class="text-sm font-medium">Foto Kos (JPG/PNG/WEBP, maks 2 MB)</label>
            @if($editing && $kost->image_url)
                <img src="{{ $kost->image_url }}" class="w-40 h-28 object-cover rounded mb-2">
            @endif
            <input type="file" name="image" accept="image/*" class="block w-full text-sm">
        </div>

        <div class="md:col-span-2 flex gap-2">
            <button class="px-5 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">{{ $editing ? 'Simpan Perubahan' : 'Simpan & Ajukan Verifikasi' }}</button>
            <a href="{{ route('owner.kosts.index') }}" class="px-5 py-2 rounded-lg border hover:bg-gray-50">Batal</a>
        </div>
    </form>
</x-main-layout>
