<x-main-layout title="Monitoring Transaksi">
    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
        <h1 class="text-2xl font-bold">Monitoring Transaksi (Read-Only)</h1>
        <form method="GET">
            <select name="status" onchange="this.form.submit()" class="rounded-lg border-gray-300 text-sm">
                <option value="">Semua Status</option>
                @foreach(['pending', 'approved', 'rejected'] as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="bg-white border rounded-xl overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr><th class="p-3">#</th><th class="p-3">Penyewa</th><th class="p-3">Kos</th><th class="p-3">Pemilik</th><th class="p-3">Mulai</th><th class="p-3">Durasi</th><th class="p-3">Total</th><th class="p-3">Status</th><th class="p-3">Diajukan</th></tr>
            </thead>
            <tbody class="divide-y">
            @forelse($bookings as $b)
                <tr>
                    <td class="p-3">{{ $b->id }}</td>
                    <td class="p-3">{{ $b->user->name }}</td>
                    <td class="p-3">{{ $b->kost->name }}</td>
                    <td class="p-3">{{ $b->kost->owner->name }}</td>
                    <td class="p-3">{{ $b->start_date->format('d M Y') }}</td>
                    <td class="p-3">{{ $b->duration_months }} bln</td>
                    <td class="p-3">Rp {{ number_format($b->total_price, 0, ',', '.') }}</td>
                    <td class="p-3"><x-status-badge :status="$b->status" /></td>
                    <td class="p-3">{{ $b->created_at?->format('d M Y H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="9" class="p-6 text-center text-gray-500">Belum ada transaksi.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $bookings->links() }}</div>
</x-main-layout>
