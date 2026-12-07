<x-main-layout title="Katalog Kos">
    <h1 class="text-2xl font-bold mb-4">Katalog Kos</h1>

    <form method="GET" class="bg-white border rounded-xl p-4 grid md:grid-cols-5 gap-3 mb-6">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Nama / kota / alamat" class="md:col-span-2 rounded-lg border-gray-300">
        <select name="type" class="rounded-lg border-gray-300">
            <option value="">Semua Tipe</option>
            @foreach(['putra' => 'Putra', 'putri' => 'Putri', 'campur' => 'Campur'] as $v => $l)
                <option value="{{ $v }}" @selected(request('type') === $v)>{{ $l }}</option>
            @endforeach
        </select>
        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Harga min" class="rounded-lg border-gray-300" min="0">
        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Harga maks" class="rounded-lg border-gray-300" min="0">
        <div class="md:col-span-5 flex gap-2">
            <button class="px-5 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">Terapkan Filter</button>
            <a href="{{ route('kosts.index') }}" class="px-5 py-2 rounded-lg border hover:bg-gray-50">Reset</a>
        </div>
    </form>

    @if($kosts->isEmpty())
        <p class="text-gray-500 text-center py-10">Tidak ada kos yang cocok dengan pencarian.</p>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($kosts as $kost)
                <x-kost-card :kost="$kost" />
            @endforeach
        </div>
        <div class="mt-6">{{ $kosts->links() }}</div>
    @endif
</x-main-layout>
