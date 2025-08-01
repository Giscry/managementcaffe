@extends('layouts.appCafe')

@section('main')
<div class="flex-1 p-6">
    <h2 class="text-3xl font-bold mb-6">Pengaturan Aplikasi</h2>
    @if(session('success'))
        <div class="mb-4 bg-green-500 text-white rounded p-3">
            {{ session('success') }}
        </div>
    @endif

    <form id="settingsForm" method="POST" action="{{ route('pengaturan.update') }}">
        @csrf

        <div class="mb-4">
            <label for="appName" class="block text-gray-700">Nama Aplikasi</label>
            <input 
                type="text" 
                id="appName" 
                name="nama_aplikasi" 
                class="border rounded w-full py-2 px-3" 
                required 
                value="{{ old('nama_aplikasi', $pengaturan->nama_aplikasi ?? '') }}"
            >
            @error('nama_aplikasi')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="appEmail" class="block text-gray-700">Email Kontak</label>
            <input 
                type="email" 
                id="appEmail" 
                name="email_kontak" 
                class="border rounded w-full py-2 px-3" 
                required 
                value="{{ old('email_kontak', $pengaturan->email_kontak ?? '') }}"
            >
            @error('email_kontak')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="appPhone" class="block text-gray-700">No Telephone</label>
            <input 
                type="text" 
                id="appPhone" 
                name="no_telephone" 
                class="border rounded w-full py-2 px-3" 
                required 
                value="{{ old('no_telephone', $pengaturan->no_telephone ?? '') }}"
            >
            @error('no_telephone')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex justify-between">
            <button type="button" class="bg-gray-300 text-gray-700 px-4 py-2 rounded" onclick="window.history.back();">Batal</button>
            <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded">Simpan</button>
        </div>
    </form>
</div>
@endsection

