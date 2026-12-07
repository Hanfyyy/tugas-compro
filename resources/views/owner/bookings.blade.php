<x-main-layout title="Pengajuan Masuk">
    <h1 class="text-2xl font-bold mb-4">Pengajuan Sewa Masuk</h1>

    <div class="bg-white border rounded-xl overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr><th class="p-3">Penyewa</th><th class="p-3">Kos</th><th class="p-3">Mulai</th><th class="p-3">Durasi</th><th class="p-3">Total</th><th class="p-3">Catatan</th><th class="p-3">Status</th><th class="p-3">Aksi</th></tr>
            </thead>
            <tbody class="divide-y">
            @forelse($bookings as $b)
                <tr>
                    <td class="p-3">{{ $b->user->name }}<div class="text-xs text-gray-500">{{ $b->user->phone }}</div></td>
                    <td class="p-3">{{ $b->kost->name }}</td>
                    <td class="p-3">{{ $b->start_date->format('d M Y') }}</td>
                    <td class="p-3">{{ $b->duration_months }} bln</td>
                    <td class="p-3">Rp {{ number_format($b->total_price, 0, ',', '.') }}</td>
                    <td class="p-3 max-w-[10rem] truncate" title="{{ $b->notes }}">{{ $b->notes ?: '-' }}</td>
                    <td class="p-3"><x-status-badge :status="$b->status" /></td>
                    <td class="p-3 whitespace-nowrap">
                        @if($b->status === 'pending')
                            <form method="POST" action="{{ route('owner.bookings.approve', $b) }}" class="inline">@csrf @method('PATCH')
                                <button class="px-3 py-1 rounded-lg bg-green-600 text-white text-xs hover:bg-green-700">Setujui</button></form>
                            <form method="POST" action="{{ route('owner.bookings.reject', $b) }}" class="inline" onsubmit="return confirm('Tolak pengajuan ini?')">@csrf @method('PATCH')
                                <button class="px-3 py-1 rounded-lg bg-red-600 text-white text-xs hover:bg-red-700">Tolak</button></form>
                        @else <span class="text-gray-400">-</span> @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="p-6 text-center text-gray-500">Belum ada pengajuan masuk.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $bookings->links() }}</div>
</x-main-layout>
