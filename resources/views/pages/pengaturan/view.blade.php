@extends('layouts.appCafe')

@section('main')
<h2 class="text-4xl font-bold mb-8 text-gray-800">Pengaturan Aplikasi</h2>

<form action="{{ route('pengaturan.update') }}" method="POST">
    @csrf
    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700">Nama Aplikasi</label>
        <input type="text" name="nama_aplikasi" value="{{ old('nama_aplikasi', $pengaturan->nama_aplikasi ?? '') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700">Email Kontak</label>
        <input type="email" name="email_kontak" value="{{ old('email_kontak', $pengaturan->email_kontak ?? '') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700">No Telephone</label>
        <input type="text" name="no_telephone" value="{{ old('no_telephone', $pengaturan->no_telephone ?? '') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
    </div>

    <div class="flex gap-4">
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-md">Simpan</button>
        <a href="{{ route('dashboard') }}" class="bg-gray-300 px-4 py-2 rounded-md">Batal</a>
    </div>
</form>
@endsection
