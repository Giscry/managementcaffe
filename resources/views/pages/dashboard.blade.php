@extends('layouts.appCafe')

@section('main')

<h2 class="text-4xl font-bold mb-8 text-gray-800">Dashboard</h2>

<!-- Statistik -->
<section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
    <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
        <h3 class="text-lg text-gray-500 mb-2">Total Penjualan</h3>
        <p class="text-3xl font-bold text-green-600">
            Rp {{ number_format($totalPenjualan, 0, ',', '.') }}
        </p>
    </div>
    <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
        <h3 class="text-lg text-gray-500 mb-2">Jumlah Pelanggan</h3>
        <p class="text-3xl font-bold text-blue-600">{{ $jumlahPelanggan }}</p>
    </div>
    <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
        <h3 class="text-lg text-gray-500 mb-2">Menu Terpopuler</h3>
        @if ($menuTerpopuler)
            <p class="text-gray-800 mt-2 font-bold text-lg">
                {{ $menuTerpopuler->nama_menu }}
            </p>
        @else
            <p class="text-gray-400 italic">Belum ada pesanan</p>
        @endif
    </div>
</section>

<!-- Tabel Menu Populer -->
<section>
    <h2 class="text-2xl font-semibold mb-4 text-gray-700">Daftar Menu Populer</h2>
    <div class="overflow-x-auto bg-white rounded-xl shadow-md">
        <table class="min-w-full">
            <thead class="bg-gray-200">
                <tr>
                    <th class="py-3 px-4 text-left">Nama Menu</th>
                    <th class="py-3 px-4 text-left">Harga</th>
                    <th class="py-3 px-4 text-left">Stok</th>
                    <th class="py-3 px-4 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($menuPopuler as $menu)
                <tr>
                    <td class="py-3 px-4">{{ $menu->nama_menu }}</td>
                    <td class="py-3 px-4">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                    <td class="py-3 px-4">{{ $menu->stok }}</td>
                    <td class="py-3 px-4">
                        <a href="{{ route('menu.edit', $menu->id) }}" class="text-blue-500 font-semibold">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

@endsection
