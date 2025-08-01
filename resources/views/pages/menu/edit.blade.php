{{-- file edit.blade.php --}}

@extends('layouts.appCafe')

@section('main')
    <h2 class="text-4xl font-bold mb-8 text-gray-800">Edit Menu Kafe</h2>

    <section>
        <h2 class="text-2xl font-semibold mb-4 text-gray-700">Edit Menu</h2>
        <div class="overflow-x-auto bg-white rounded-xl shadow-md">
            <form method="POST" class="m-4" action="{{ route('menu.update', $data->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Nama Menu --}}
                <div class="mb-4">
                    <label for="tambahNamaMenu" class="block text-gray-600 mb-1">Nama Menu</label>
                    <input 
                        type="text" 
                        id="tambahNamaMenu" 
                        name="nama_menu" 
                        value="{{ $data->nama_menu }}" 
                        class="w-full border px-3 py-2 rounded" 
                        required
                    />
                </div>

                {{-- Harga --}}
                <div class="mb-4">
                    <label for="tambahHarga" class="block text-gray-600 mb-1">Harga</label>
                    <input 
                        type="number" 
                        id="tambahHarga" 
                        name="harga" 
                        value="{{ $data->harga }}" 
                        class="w-full border px-3 py-2 rounded" 
                        required
                    />
                </div>

                {{-- Stok --}}
                <div class="mb-4">
                    <label for="tambahStok" class="block text-gray-600 mb-1">Stok</label>
                    <input 
                        type="number" 
                        id="tambahStok" 
                        name="stok" 
                        value="{{ $data->stok }}" 
                        class="w-full border px-3 py-2 rounded" 
                        required
                    />
                </div>

                {{-- Gambar --}}
                <div class="mb-4">
                    <label for="tambahRating" class="block text-gray-600 mb-1">Gambar</label>
                    <input 
                        type="file" 
                        name="gambar" 
                        id="tambahRating" 
                        step="0.1" 
                        min="0" 
                        max="5" 
                        class="w-full border px-3 py-2 rounded"
                    />
                    <img 
                        src="{{ asset('images/' . $data->gambar) }}" 
                        alt="{{ $data->nama_menu }}" 
                        class="w-48 h-48 object-cover mt-2"
                    />
                </div>

                {{-- Tombol Aksi --}}
                <div class="flex justify-end gap-2">
                    <button 
                        type="button" 
                        id="cancelTambahBtn" 
                        class="bg-gray-300 px-4 py-2 rounded" 
                        onclick="history.back()"
                    >
                        Kembali
                    </button>

                    <button 
                        type="submit" 
                        class="bg-blue-600 text-white px-4 py-2 rounded"
                    >
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection
