<?php

namespace App\Http\Controllers\pages;

use App\Http\Controllers\Controller;
use App\Models\PesananModel;
use App\Models\DetailPesanan;
use App\Models\menuModel;
use Illuminate\Http\Request;
use App\Models\PengaturanModel;

class PesananController extends Controller
{
    public function index()
    {
        $pesanan = PesananModel::with('details.menu')->get();
        $menu = menuModel::all();

        $totalPesanan = $pesanan->count();
        $totalPenghasilan = $pesanan->where('dibayar', true)->sum(fn($p) => $p->details->sum('total_harga'));
        $pesananSelesai = $pesanan->where('status', 'selesai')->count();
        $pesananProses = $pesanan->where('status', 'proses')->count();
        $pesananBelumDibayar = $pesanan->where('dibayar', false)->count();

        return view('pages.pesanan.pesanan', compact(
            'pesanan', 'menu',
            'totalPesanan', 'totalPenghasilan',
            'pesananSelesai', 'pesananProses', 'pesananBelumDibayar'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'no_meja' => 'required|string',
            'menu_id' => 'required|array',
            'jumlah' => 'required|array',
            'menu_id.*' => 'exists:menu_models,id',
            'jumlah.*' => 'numeric|min:1',
        ]);

        $mejaDigunakan = PesananModel::where('no_meja', $request->no_meja)
            ->where('status', '!=', 'selesai')
            ->first();

        if ($mejaDigunakan) {
            return redirect()->back()->with('error', 'Nomor meja sudah digunakan. Pilih meja lain.');
        }

        foreach ($request->menu_id as $index => $menuId) {
            $menu = menuModel::findOrFail($menuId);
            $jumlah = $request->jumlah[$index];
            if ($jumlah > $menu->stok) {
                return redirect()->back()->with('error', "Stok menu '{$menu->nama_menu}' tidak mencukupi.");
            }
        }

        $pesanan = PesananModel::create([
            'nama' => $request->nama,
            'no_meja' => $request->no_meja,
            'status' => 'proses',
            'dibayar' => false,
            'total_harga' => 0,
        ]);

        $totalHarga = 0;

        foreach ($request->menu_id as $index => $menuId) {
            $menu = menuModel::findOrFail($menuId);
            $jumlah = $request->jumlah[$index];
            $subtotal = $menu->harga * $jumlah;

            $pesanan->details()->create([
                'menu_id' => $menuId,
                'jumlah' => $jumlah,
                'total_harga' => $subtotal,
            ]);

            $menu->stok -= $jumlah;
            $menu->save();

            $totalHarga += $subtotal;
        }

        $pesanan->update(['total_harga' => $totalHarga]);

        return redirect()->back()->with('success', 'Pesanan berhasil ditambahkan');
    }

    public function updateStatus($id)
    {
        $pesanan = PesananModel::findOrFail($id);
        $pesanan->update([
            'status' => 'selesai',
            'dibayar' => true
        ]);

        return redirect()->back()->with('success', 'Status pesanan diperbarui menjadi selesai & dibayar');
    }

    public function cetak($id)
    {
        $pesanan = PesananModel::with('details.menu')->findOrFail($id);
        $pengaturan = PengaturanModel::first();
        return view('pages.pesanan.struk', compact('pesanan', 'pengaturan'));
    }

    public function show($id)
    {
        $pesanan = PesananModel::with('details.menu')->findOrFail($id);
        return view('pages.pesanan.view', compact('pesanan'));
    }

    public function edit($id)
    {
        $pesanan = PesananModel::with('details')->findOrFail($id);
        $menu = menuModel::all();
        return view('pages.pesanan.edit', compact('pesanan', 'menu'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string',
            'no_meja' => 'required|string',
            'menu_id' => 'required|array',
            'jumlah' => 'required|array',
            'menu_id.*' => 'exists:menu_models,id',
            'jumlah.*' => 'numeric|min:1',
        ]);

        $pesanan = PesananModel::with('details')->findOrFail($id);

        foreach ($pesanan->details as $detail) {
            $menu = menuModel::find($detail->menu_id);
            if ($menu) {
                $menu->stok += $detail->jumlah;
                $menu->save();
            }
        }

        $mejaDigunakan = PesananModel::where('no_meja', $request->no_meja)
            ->where('status', '!=', 'selesai')
            ->where('id', '!=', $id)
            ->first();

        if ($mejaDigunakan) {
            return redirect()->back()->with('error', 'Nomor meja digunakan oleh pesanan lain.');
        }

        foreach ($request->menu_id as $index => $menuId) {
            $menu = menuModel::findOrFail($menuId);
            $jumlah = $request->jumlah[$index];
            if ($jumlah > $menu->stok) {
                return redirect()->back()->with('error', "Stok menu '{$menu->nama_menu}' tidak mencukupi.");
            }
        }

        $pesanan->update([
            'nama' => $request->nama,
            'no_meja' => $request->no_meja,
            'status' => 'proses',
            'dibayar' => false,
            'total_harga' => 0
        ]);

        $pesanan->details()->delete();
        $totalHarga = 0;

        foreach ($request->menu_id as $index => $menuId) {
            $menu = menuModel::findOrFail($menuId);
            $jumlah = $request->jumlah[$index];
            $subtotal = $menu->harga * $jumlah;

            $pesanan->details()->create([
                'menu_id' => $menuId,
                'jumlah' => $jumlah,
                'total_harga' => $subtotal,
            ]);

            $menu->stok -= $jumlah;
            $menu->save();

            $totalHarga += $subtotal;
        }

        $pesanan->update(['total_harga' => $totalHarga]);

        return redirect('/pesanan')->with('success', 'Pesanan berhasil diperbarui');
    }

    public function destroy($id)
    {
        $pesanan = PesananModel::with('details')->findOrFail($id);

        foreach ($pesanan->details as $detail) {
            $menu = menuModel::find($detail->menu_id);
            if ($menu) {
                $menu->stok += $detail->jumlah;
                $menu->save();
            }
        }

        $pesanan->details()->delete();
        $pesanan->delete();

        return redirect()->back()->with('success', 'Pesanan berhasil dihapus.');
    }
}
