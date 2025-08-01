@extends('layouts.appCafe')

@section('main')
<h2 class="text-3xl font-bold mb-4">Detail Pesanan</h2>

<div class="bg-white p-6 rounded shadow-md">
  <p><strong>Nama:</strong> {{ $pesanan->nama }}</p>
  <p><strong>No Meja:</strong> {{ $pesanan->no_meja }}</p>
  <p><strong>Menu:</strong> {{ $pesanan->menu->nama }}</p>
  <p><strong>Jumlah:</strong> {{ $pesanan->jumlah }}</p>
  <p><strong>Total Harga:</strong> Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</p>
  <p><strong>Status:</strong> {{ $pesanan->status }}</p>
  <p><strong>Dibayar:</strong> {{ $pesanan->dibayar ? 'Ya' : 'Belum' }}</p>
</div>

<a href="/pesanan" class="mt-4 inline-block bg-gray-600 text-white px-4 py-2 rounded">Kembali</a>
@endsection
