<?php

namespace App\Http\Controllers\pages;

use App\Http\Controllers\Controller;
use App\Models\PesananModel;
use App\Models\MenuModel;
use App\Models\DetailPesanan;

class DashboardController extends Controller
{
    public function index()
    {
        // Total penjualan dari pesanan yang selesai
        $totalPenjualan = PesananModel::where('status', 'selesai')->sum('total_harga');

        // Jumlah pelanggan unik (dibersihkan dari spasi dan huruf besar)
        $jumlahPelanggan = collect(
            PesananModel::whereNotNull('nama')->pluck('nama')
        )
        ->map(fn($nama) => strtolower(trim($nama)))
        ->unique()
        ->count();

        // Cari menu terpopuler berdasarkan jumlah dipesan
        $menuTerpopulerId = DetailPesanan::select('menu_id')
            ->selectRaw('SUM(jumlah) as total_pesan')
            ->groupBy('menu_id')
            ->orderByDesc('total_pesan')
            ->limit(1)
            ->pluck('menu_id')
            ->first();

        $menuTerpopuler = $menuTerpopulerId
            ? MenuModel::find($menuTerpopulerId)
            : null;

        // Ambil 5 menu populer berdasarkan stok tertinggi
        $menuPopuler = MenuModel::orderBy('stok', 'desc')->take(5)->get();

        return view('pages.dashboard', compact(
            'totalPenjualan',
            'jumlahPelanggan',
            'menuTerpopuler',
            'menuPopuler'
        ));
    }
}
