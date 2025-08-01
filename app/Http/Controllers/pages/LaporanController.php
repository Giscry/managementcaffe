<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PesananModel;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('filter', 'harian');

        // Harian
        if ($filter === 'harian') {
            $data = PesananModel::select(
                    DB::raw("DATE(created_at) as label"),
                    DB::raw('COUNT(*) as jumlah_pesanan'),
                    DB::raw('SUM(total_harga) as total_penghasilan')
                )
                ->groupBy('label')
                ->orderBy('label', 'desc')
                ->get();
        }

        // Mingguan 
        elseif ($filter === 'mingguan') {
            $data = PesananModel::select(
                    DB::raw("strftime('%Y-W%W', created_at) as label"),
                    DB::raw('COUNT(*) as jumlah_pesanan'),
                    DB::raw('SUM(total_harga) as total_penghasilan')
                )
                ->groupBy('label')
                ->orderBy('label', 'desc')
                ->get();
        }

        // Bulanan 
        else {
            $data = PesananModel::select(
                    DB::raw("strftime('%Y-%m', created_at) as label"),
                    DB::raw('COUNT(*) as jumlah_pesanan'),
                    DB::raw('SUM(total_harga) as total_penghasilan')
                )
                ->groupBy('label')
                ->orderBy('label', 'desc')
                ->get();
        }

        return view('pages.laporan', compact('data', 'filter'));
    }
}
