<x-main-layout title="Kos Saya">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">Kos Saya</h1>
        <a href="{{ route('owner.kosts.create') }}" class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">+ Tambah Kos</a>
    </div>

    <div class="bg-white border rounded-xl overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr><th class="p-3">Foto</th><th class="p-3">Nama</th><th class="p-3">Kota</th><th class="p-3">Tipe</th><th class="p-3">Harga</th><th class="p-3">Kamar</th><th class="p-3">Status</th><th class="p-3">Aksi</th></tr>
            </thead>
            <tbody class="divide-y">
            @forelse($kosts as $k)
                <tr>
                    <td class="p-3">
                        @if($k->image_url)<img src="{{ $k->image_url }}" class="w-14 h-14 object-cover rounded">
                        @else<div class="w-14 h-14 rounded bg-indigo-100 flex items-center justify-center">🏠</div>@endif
                    </td>
                    <td class="p-3 font-medium">{{ $k->name }}</td>
                    <td class="p-3">{{ $k->city }}</td>
                    <td class="p-3"><x-type-badge :type="$k->type" /></td>
                    <td class="p-3">Rp {{ number_format($k->price_per_month, 0, ',', '.') }}</td>
                    <td class="p-3">{{ $k->available_rooms }}/{{ $k->total_rooms }}</td>
                    <td class="p-3"><x-status-badge :status="$k->status" /></td>
                    <td class="p-3 whitespace-nowrap">
                        <a href="{{ route('owner.kosts.edit', $k) }}" class="text-indigo-600 hover:underline">Edit</a>
                        <form method="POST" action="{{ route('owner.kosts.destroy', $k) }}" class="inline" onsubmit="return confirm('Hapus kos ini beserta fotonya?')">
                            @csrf @method('DELETE')
                            <button class="ml-2 text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="p-6 text-center text-gray-500">Belum ada kos. Tambahkan kos pertama Anda.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $kosts->links() }}</div>
</x-main-layout>
