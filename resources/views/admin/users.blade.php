<x-main-layout title="Kelola Pengguna">
    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
        <h1 class="text-2xl font-bold">Kelola Pengguna</h1>
        <form method="GET">
            <select name="role" onchange="this.form.submit()" class="rounded-lg border-gray-300 text-sm">
                <option value="">Semua Role</option>
                @foreach(['pelanggan', 'pemilik', 'admin'] as $r)
                    <option value="{{ $r }}" @selected(request('role') === $r)>{{ ucfirst($r) }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="bg-white border rounded-xl overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr><th class="p-3">Nama</th><th class="p-3">Email</th><th class="p-3">HP</th><th class="p-3">Role</th><th class="p-3">Terdaftar</th><th class="p-3">Aksi</th></tr>
            </thead>
            <tbody class="divide-y">
            @foreach($users as $u)
                <tr>
                    <td class="p-3 font-medium">{{ $u->name }}</td>
                    <td class="p-3">{{ $u->email }}</td>
                    <td class="p-3">{{ $u->phone ?: '-' }}</td>
                    <td class="p-3"><span class="px-2 py-0.5 rounded-full text-xs bg-gray-100">{{ ucfirst($u->role) }}</span></td>
                    <td class="p-3">{{ $u->created_at?->format('d M Y') }}</td>
                    <td class="p-3">
                        @if($u->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Hapus akun {{ $u->name }}? Semua datanya ikut terhapus.')">@csrf @method('DELETE')
                                <button class="px-3 py-1 rounded-lg bg-red-600 text-white text-xs hover:bg-red-700">Hapus</button></form>
                        @else <span class="text-gray-400 text-xs">(Anda)</span> @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $users->links() }}</div>
</x-main-layout>
