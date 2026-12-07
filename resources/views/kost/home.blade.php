<x-main-layout title="Beranda">
    <section class="rounded-2xl bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-14 text-center mb-10">
        <h1 class="text-3xl md:text-4xl font-bold">Temukan Kos Impianmu</h1>
        <p class="mt-2 text-indigo-100">Cari berdasarkan kota, nama kos, atau alamat.</p>
        <form action="{{ route('kosts.index') }}" method="GET" class="mt-6 max-w-xl mx-auto flex gap-2">
            <input type="text" name="q" placeholder="Contoh: Purwokerto" class="flex-1 rounded-lg border-0 text-gray-800 focus:ring-2 focus:ring-yellow-300">
            <button class="px-5 rounded-lg bg-yellow-400 text-gray-900 font-semibold hover:bg-yellow-300">Cari</button>
        </form>
    </section>

    <h2 class="text-xl font-bold mb-4">Kos Unggulan</h2>
    @if($featured->isEmpty())
        <p class="text-gray-500">Belum ada kos yang tersedia.</p>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($featured as $kost)
                <x-kost-card :kost="$kost" />
            @endforeach
        </div>
    @endif
</x-main-layout>
