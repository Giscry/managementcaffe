@extends('layouts.appCafe')

@section('main')
@if(session('success'))
  <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-2 rounded-lg mb-6 shadow-sm">
    {{ session('success') }}
  </div>
@endif

<h2 class="text-4xl font-bold mb-6 text-gray-800">Statistik</h2>

<div class="grid grid-cols-3 gap-4 mb-6">
  <div class="bg-white p-6 rounded shadow">
    <p class="mb-1">Total Pesanan</p>
    <h3 class="text-xl text-green-600 font-bold">{{ $totalPesanan }}</h3>
  </div>
  <div class="bg-white p-6 rounded shadow">
    <p class="mb-1">Total Penghasilan</p>
    <h3 class="text-xl text-blue-700 font-bold">Rp {{ number_format($totalPenghasilan, 0, ',', '.') }}</h3>
  </div>
  <div class="bg-white p-6 rounded shadow">
    <p class="mb-1">Pesanan Selesai</p>
    <h3 class="text-xl text-green-700 font-bold">{{ $pesananSelesai }}</h3>
  </div>
  <div class="bg-white p-6 rounded shadow">
    <p class="mb-1">Pesanan Proses</p>
    <h3 class="text-xl text-orange-600 font-bold">{{ $pesananProses }}</h3>
  </div>
  <div class="bg-white p-6 rounded shadow">
    <p class="mb-1">Pesanan Belum Dibayar</p>
    <h3 class="text-xl text-red-600 font-bold">{{ $pesananBelumDibayar }}</h3>
  </div>
</div>

<!-- Tombol Tambah Pesanan -->
<div class="flex justify-start mb-6">
  <button onclick="openModal()" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2 rounded-lg shadow-lg transition flex items-center gap-2">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
    </svg>
    Tambahkan Pesanan
  </button>
</div>

<!-- Modal Pop-Up -->
<div id="pesananModal" class="fixed inset-0 bg-black bg-opacity-40 z-50 hidden flex items-center justify-center">
  <div class="relative w-full max-w-2xl bg-white rounded-2xl shadow-xl p-6 animate-fadeIn mx-2 sm:mx-0">

    <!-- Tombol Close -->
    <button onclick="closeModal()" class="absolute top-3 right-4 text-gray-500 hover:text-red-500 text-2xl font-bold">
      &times;
    </button>

    <h3 class="text-xl font-semibold mb-2 border-b pb-2">Masukkan Pesanan</h3>

    @if(session('error'))
      <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-2 rounded-lg mb-4 shadow-sm">
        {{ session('error') }}
      </div>
    @endif

    <form action="/pesanan/tambah" method="POST" class="space-y-4">
      @csrf
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <input type="text" name="nama" placeholder="Nama" class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500" required>
        <input type="text" name="no_meja" placeholder="No Meja" class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500" required>
      </div>

      <div id="menu-list">
        <div class="grid grid-cols-12 gap-2 items-center mb-2">
          <div class="col-span-6">
            <select name="menu_id[]" class="w-full border border-gray-300 p-2 rounded-lg" required>
              @foreach($menu as $item)
                <option value="{{ $item->id }}">
                  {{ $item->nama_menu }} - Rp {{ number_format($item->harga) }} (Stok: {{ $item->stok }})
                </option>
              @endforeach
            </select>
          </div>
          <div class="col-span-3">
            <input type="number" name="jumlah[]" placeholder="Jumlah" min="1" class="w-full border border-gray-300 p-2 rounded-lg" required>
          </div>
          <div class="col-span-3">
            <button type="button" onclick="tambahMenu()" class="bg-green-600 hover:bg-green-700 text-white font-bold text-xl w-full py-2 rounded-lg transition">+</button>
          </div>
        </div>
      </div>

      <div class="flex justify-end pt-4 border-t">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition">Simpan Pesanan</button>
      </div>
    </form>
  </div>
</div>

<!-- Daftar Pesanan -->
<h3 class="text-2xl font-semibold mb-4">Daftar Pesanan</h3>
<table class="w-full bg-white rounded shadow">
  <thead>
    <tr class="bg-gray-200 text-left">
      <th class="p-3">Nama</th>
      <th class="p-3">No Meja</th>
      <th class="p-3">Menu</th>
      <th class="p-3">Total</th>
      <th class="p-3">Status</th>
      <th class="p-3">Aksi</th>
    </tr>
  </thead>
  <tbody>
    @foreach($pesanan as $p)
    <tr class="border-t hover:bg-gray-50 transition">
      <td class="p-3">{{ $p->nama }}</td>
      <td class="p-3">{{ $p->no_meja }}</td>
      <td class="p-3">
        <ul>
          @foreach($p->details as $d)
            <li>{{ $d->menu->nama_menu }} ({{ $d->jumlah }})</li>
          @endforeach
        </ul>
      </td>
      <td class="p-3">Rp {{ number_format($p->details->sum('total_harga'), 0, ',', '.') }}</td>
      <td class="p-3">
        <span class="{{ $p->status == 'selesai' ? 'text-green-600' : 'text-orange-600' }}">
          {{ ucfirst($p->status) }}
        </span>
      </td>
      <td class="p-3 flex gap-2 flex-wrap">
        @if($p->status == 'proses')
          <a href="/pesanan/selesai/{{ $p->id }}" class="bg-green-500 text-white px-3 py-1 rounded hover:scale-105 transition">Selesai</a>
        @endif
        <a href="{{ route('pesanan.cetak', $p->id) }}" target="_blank" class="bg-gray-700 text-white px-3 py-1 rounded hover:scale-105 transition">Cetak</a>
        <form action="/pesanan/hapus/{{ $p->id }}" method="POST" onsubmit="return confirm('Hapus pesanan ini?')" class="inline">
          @csrf @method('DELETE')
          <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded hover:scale-105 transition">Hapus</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

<!-- Script -->
<script>
function openModal() {
  document.getElementById('pesananModal').classList.remove('hidden');
}
function closeModal() {
  document.getElementById('pesananModal').classList.add('hidden');
}
function tambahMenu() {
  const menuList = document.getElementById('menu-list');
  const div = document.createElement('div');
  div.className = 'grid grid-cols-12 gap-2 items-center mb-2';
  div.innerHTML = `
    <div class="col-span-6">
      <select name="menu_id[]" class="w-full border border-gray-300 p-2 rounded-lg" required>
        @foreach($menu as $item)
          <option value="{{ $item->id }}">{{ $item->nama_menu }} - Rp {{ number_format($item->harga) }} (Stok: {{ $item->stok }})</option>
        @endforeach
      </select>
    </div>
    <div class="col-span-3">
      <input type="number" name="jumlah[]" placeholder="Jumlah" min="1" class="w-full border border-gray-300 p-2 rounded-lg" required>
    </div>
    <div class="col-span-3">
      <button type="button" onclick="this.parentElement.parentElement.remove()" class="bg-red-600 hover:bg-red-700 text-white font-bold text-xl w-full py-2 rounded-lg transition">−</button>
    </div>
  `;
  menuList.appendChild(div);
}
</script>

{{-- Jika terjadi error, buka modal otomatis --}}
@if(session('error'))
<script>
  document.addEventListener('DOMContentLoaded', () => {
    openModal();
  });
</script>
@endif

<style>
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-20px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-fadeIn {
  animation: fadeIn 0.3s ease-out;
}
</style>
@endsection