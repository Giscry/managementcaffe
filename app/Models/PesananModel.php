<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class PesananModel extends Model
{
    protected $table = 'pesanan';

    protected $fillable = [
        'nama', 'no_meja', 'total_harga', 'status', 'dibayar'
    ];

    // Relasi ke detail pesanan
    public function details()
    {
        return $this->hasMany(DetailPesanan::class, 'pesanan_id');
    }

    // Fungsi untuk hitung total_harga berdasarkan detail
    public function hitungTotal()
    {
        $total = $this->details()->sum(DB::raw('jumlah * harga'));
        $this->total_harga = $total;
        $this->save();
    }
}
