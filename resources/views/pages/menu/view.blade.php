@extends('layouts.appCafe')

@section('main')
    <h2 class="text-4xl font-bold mb-8 text-gray-800">View Menu Kafe</h2>
    <section>
        <h2 class="text-2xl font-semibold mb-4 text-gray-700">view Menu</h2>
        <div class="overflow-x-auto bg-white rounded-xl shadow-md">
            <form method="post" class="m-4" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label for="tambahNamaMenu" class="block text-gray-600 mb-1">Nama Menu</label>
                    <input type="text" value="{{ $data->nama_menu }}" disabled name="nama_menu" id="tambahNamaMenu"
                        class="w-full border px-3 py-2 rounded" required />
                </div>
                <div class="mb-4">
                    <label for="tambahHarga" class="block text-gray-600 mb-1">Harga</label>
                    <input type="number" value="{{ $data->harga }}" disabled name="harga" id="tambahHarga" class="w-full border px-3 py-2 rounded"
                        required />
                </div>
                <div class="mb-4">
                    <label for="tambahStok" class="block text-gray-600 mb-1">Stok</label>
                    <input type="number" name="stok" value="{{ $data->stok }}" disabled id="tambahStok" class="w-full border px-3 py-2 rounded"
                        required />
                </div>
                <div class="mb-4">
                    <label for="tambahRating" class="block text-gray-600 mb-1">Gambar</label>
                    <img src="{{ asset('images/' . $data->gambar) }}" alt="{{ $data->nama_menu }}" class="w-48 h-48 object-cover">
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" id="cancelTambahBtn" class="bg-gray-300 px-4 py-2 rounded"
                        onclick="history.back()">Kembali</button>
                </div>
            </form>
        </div>
    </section>
@endsection
