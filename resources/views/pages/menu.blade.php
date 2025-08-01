@extends('layouts.appCafe')

@section('main')
<h2 class="text-4xl font-bold mb-8 text-gray-800">Menu Kafe</h2>

{{-- Flash Message --}}
@if (session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        {{ session('error') }}
    </div>
@endif

{{-- Validasi Error --}}
@if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        <ul class="list-disc list-inside text-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Tombol Tambah Menu --}}
<section class="mb-6">
    <button id="tambahMenuBtn" class="bg-blue-600 text-white px-6 py-2 rounded-md">Tambah Menu</button>
</section>

{{-- Tabel Menu --}}
<section>
    <h2 class="text-2xl font-semibold mb-4 text-gray-700">Daftar Menu</h2>
    <div class="overflow-x-auto bg-white rounded-xl shadow-md">
        <table class="min-w-full">
            <thead class="bg-gray-200">
                <tr>
                    <th class="py-3 px-4 text-left">Nama Menu</th>
                    <th class="py-3 px-4 text-left">Harga</th>
                    <th class="py-3 px-4 text-left">Stok</th>
                    <th class="py-3 px-4 text-left">Gambar</th>
                    <th class="py-3 px-4 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $dat)
                <tr>
                    <td class="py-3 px-4">{{ $dat->nama_menu }}</td>
                    <td class="py-3 px-4">Rp {{ number_format($dat->harga, 0, ',', '.') }}</td>
                    <td class="py-3 px-4">{{ $dat->stok }}</td>
                    <td class="py-3 px-4">
                        <img src="{{ asset('images/' . $dat->gambar) }}" width="100" alt="Gambar Menu">
                    </td>
                    <td class="py-3 px-4 space-x-2">
                        <form action="{{ route('menu.destroy', $dat->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                            @csrf
                            @method('DELETE')
                            <a href="{{ route('menu.show', $dat->id) }}" class="bg-gray-600 text-white px-4 py-2 rounded-md">View</a>
                            <a href="{{ route('menu.edit', $dat->id) }}" class="bg-blue-600 text-white px-4 py-2 rounded-md">Edit</a>
                            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

{{-- Modal Tambah Menu --}}
<div id="modalTambah" class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center z-50">
    <div class="bg-white p-6 rounded-xl w-96 shadow-xl">
        <h2 class="text-xl font-bold mb-4 text-gray-700">Tambah Menu Baru</h2>
        <form method="POST" action="{{ route('menu.store') }}" enctype="multipart/form-data" id="tambahForm">
            @csrf
            <div class="mb-4">
                <label for="tambahNamaMenu" class="block text-gray-600 mb-1">Nama Menu</label>
                <input type="text" name="nama_menu" id="tambahNamaMenu" class="w-full border px-3 py-2 rounded" required>
            </div>
            <div class="mb-4">
                <label for="tambahHarga" class="block text-gray-600 mb-1">Harga</label>
                <input type="number" name="harga" id="tambahHarga" class="w-full border px-3 py-2 rounded" required>
            </div>
            <div class="mb-4">
                <label for="tambahStok" class="block text-gray-600 mb-1">Stok</label>
                <input type="number" name="stok" id="tambahStok" class="w-full border px-3 py-2 rounded" required>
            </div>
            <div class="mb-4">
                <label for="tambahGambar" class="block text-gray-600 mb-1">Gambar</label>
                <input type="file" name="gambar" id="tambahGambar" class="w-full border px-3 py-2 rounded" accept="image/*" required>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" id="cancelTambahBtn" class="bg-gray-300 px-4 py-2 rounded">Batal</button>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Script Modal --}}
<script>
    const modalTambah = document.getElementById('modalTambah');
    const tambahMenuBtn = document.getElementById('tambahMenuBtn');
    const cancelTambahBtn = document.getElementById('cancelTambahBtn');

    tambahMenuBtn.addEventListener('click', () => {
        modalTambah.classList.remove('hidden');
        modalTambah.classList.add('flex');
    });

    cancelTambahBtn.addEventListener('click', () => {
        modalTambah.classList.add('hidden');
        modalTambah.classList.remove('flex');
    });
</script>
@endsection
