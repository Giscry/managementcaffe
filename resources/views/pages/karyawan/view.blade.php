@extends('layouts.appCafe')

@section('main')
    <h2 class="text-4xl font-bold mb-8 text-gray-800">View Karyawan Kafe</h2>
    <section>
        <h3 class="text-2xl font-semibold mb-4 text-gray-700">Detail Karyawan</h3>
        <div class="overflow-x-auto bg-white rounded-xl shadow-md p-6">
            <form>
                <div class="mb-4">
                    <label class="block text-gray-600 mb-1">Foto</label>
                    <img src="{{ asset('images/' . $data->foto) }}" alt="Foto Karyawan" class="w-32 h-32 object-cover rounded">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-600 mb-1">Nama</label>
                    <input type="text" value="{{ $data->nama }}" disabled class="w-full border px-3 py-2 rounded bg-gray-100" />
                </div>

                <div class="mb-4">
                    <label class="block text-gray-600 mb-1">Jenis Kelamin</label>
                    <input type="text" value="{{ $data->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}" disabled class="w-full border px-3 py-2 rounded bg-gray-100" />
                </div>

                <div class="mb-4">
                    <label class="block text-gray-600 mb-1">Alamat</label>
                    <textarea disabled class="w-full border px-3 py-2 rounded bg-gray-100">{{ $data->alamat }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-600 mb-1">No HP</label>
                    <input type="text" value="{{ $data->no_hp }}" disabled class="w-full border px-3 py-2 rounded bg-gray-100" />
                </div>

                <div class="mb-4">
                    <label class="block text-gray-600 mb-1">Jabatan</label>
                    <input type="text" value="{{ $data->jabatan }}" disabled class="w-full border px-3 py-2 rounded bg-gray-100" />
                </div>

                <div class="mb-4">
                    <label class="block text-gray-600 mb-1">Gaji</label>
                    <input type="text" value="Rp {{ number_format($data->gaji, 0, ',', '.') }}" disabled class="w-full border px-3 py-2 rounded bg-gray-100" />
                </div>

                <div class="flex justify-end">
                    <button type="button" onclick="history.back()" class="bg-gray-300 px-4 py-2 rounded">Kembali</button>
                </div>
            </form>
        </div>
    </section>
@endsection