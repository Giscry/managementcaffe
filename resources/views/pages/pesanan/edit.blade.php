@extends('layouts.appCafe')

@section('main')
<h2 class="text-3xl font-bold mb-4">Edit Pesanan</h2>

{{-- Notifikasi Error --}}
@if(session('error'))
  <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-2 rounded-lg mb-4 shadow-sm">
    {{ session('error') }}
  </div>
@endif

<form action="/pesanan/update/{{ $pesanan->id }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
  @csrf
  @method('PUT')

  <div>
    <label class="block font-semibold">Nama:</label>
    <input type="text" name="nama" value="{{ $pesanan->nama }}" class="w-full border rounded p-2" required>
  </div>

  <div>
    <label class="block font-semibold">No Meja:</label>
    <input type="text" name="no_meja" value="{{ $pesanan->no_meja }}" class="w-full border rounded p-2" required>
  </div>

  <div id="menu-list">
    <label class="block font-semibold">Menu & Jumlah:</label>

    @foreach($pesanan->details as $detail)
      <div class="grid grid-cols-12 gap-2 items-center mb-2">
        <div class="col-span-6">
          <select name="menu_id[]" class="w-full border rounded p-2" required>
            @foreach($menu as $item)
              <option value="{{ $item->id }}" {{ $item->id == $detail->menu_id ? 'selected' : '' }}>
                {{ $item->nama_menu }} - Rp {{ number_format($item->harga) }} (Stok: {{ $item->stok }})
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-span-3">
          <input type="number" name="jumlah[]" value="{{ $detail->jumlah }}" min="1" class="w-full border rounded p-2" required>
        </div>
        <div class="col-span-3">
          <button type="button" onclick="this.closest('.grid').remove()" class="bg-red-600 hover:bg-red-700 text-white w-full py-2 rounded">−</button>
        </div>
      </div>
    @endforeach
  </div>

  <button type="button" onclick="tambahMenu()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">+ Tambah Menu</button>

  <div class="pt-4 border-t">
    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded">Simpan Perubahan</button>
    <a href="/pesanan" class="ml-4 bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded">Batal</a>
  </div>
</form>

{{-- Script Tambah Menu Dinamis --}}
<script>
function tambahMenu() {
  const menuList = document.getElementById('menu-list');
  const div = document.createElement('div');
  div.className = 'grid grid-cols-12 gap-2 items-center mb-2';
  div.innerHTML = `
    <div class="col-span-6">
      <select name="menu_id[]" class="w-full border rounded p-2" required>
        @foreach($menu as $item)
          <option value="{{ $item->id }}">{{ $item->nama_menu }} - Rp {{ number_format($item->harga) }} (Stok: {{ $item->stok }})</option>
        @endforeach
      </select>
    </div>
    <div class="col-span-3">
      <input type="number" name="jumlah[]" placeholder="Jumlah" min="1" class="w-full border rounded p-2" required>
    </div>
    <div class="col-span-3">
      <button type="button" onclick="this.closest('.grid').remove()" class="bg-red-600 hover:bg-red-700 text-white w-full py-2 rounded">−</button>
    </div>
  `;
  menuList.appendChild(div);
}
</script>
@endsection
