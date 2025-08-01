@extends('layouts.appCafe')

@section('main')
    <h2 class="text-4xl font-bold mb-8 text-gray-800">Edit Karyawan Kafe</h2>
    <section>
        <h2 class="text-2xl font-semibold mb-4 text-gray-700">Edit Karyawan</h2>
        <div class="overflow-x-auto bg-white rounded-xl shadow-md">
            <form method="post" class="m-4" action="{{ route('karyawan.update', $data->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label for="tambahFoto" class="block text-gray-600 mb-1">Foto</label>
                    <input type="file" value="{{ $data->foto }}" name="foto" id="tambahfoto" class="w-
full border px-3 py-2 rounded" 
                        required />
                </div>
                <div class="mb-4">
                    <label for="tambahNama" class="block text-gray-600 mb-1">Nama</label>
                    <input type="text" name="nama" value="{{ $data->nama }}" id="tambahnama" class="w-
full border px-3 py-2 rounded" 
                        required />
                </div>
                <div class="mb-4">
                    <label for="tambahJenis_Kelamin" class="block text-gray-600 mb-1">Jenis Kelamin</label>
                    <select name="jenis_kelamin" value="{{ $data->jenis_kelamin }}" id="tambahjenis_kelamin" class="w-full border px-3 py-2 rounded" required>
                        <option value="L" {{ $data->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ $data->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>

                    </select>
                </div>
                <div class="mb-4">
                    <label for="tambahAlamat" class="block text-gray-600 mb-1">Alamat</label>
                    <textarea name="alamat" value="{{ $data->alamat }}" id="tambahalamat" class="w-
full border px-3 py-2 rounded" required>{{ $data->alamat }}</textarea>
            </div>

            <div class="mb-4">
                <label for="tambahNo_Hp" class="block text-gray-600 mb-1">No HP</label>
                <input type="text" name="no_hp" value="{{ $data->no_hp }}" id="tambahno_hp" class="w-full border px-3 py-2 rounded" required />
            </div>

            <div class="mb-4">
                <label for="tambahJabatan" class="block text-gray-600 mb-1">Jabatan</label>
                <input type="text" name="jabatan" value="{{ $data->jabatan }}" id="tambahjabatan" class="w-full border px-3 py-2 rounded" required />
            </div>

            <div class="mb-4">
                <label for="tambahGaji" class="block text-gray-600 mb-1">Gaji</label>
                <input type="number" name="gaji" value="{{ $data->gaji }}" id="tambahgaji" class="w-full border px-3 py-2 rounded" required />
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('karyawan.index') }}" class="bg-gray-300 px-4 py-2 rounded">Kembali</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
            </div>
        </form>
    </div>
</section>
@endsection