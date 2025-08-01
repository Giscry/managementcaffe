<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPesanan extends Model
{
    protected $table = 'detail_pesanans'; // ← dari migrasi kamu

    protected $fillable = [
        'pesanan_id',
        'menu_id',
        'jumlah',
        'total_harga'
    ];

    public function menu()
    {
        return $this->belongsTo(MenuModel::class, 'menu_id');
    }

    public function pesanan()
    {
        return $this->belongsTo(PesananModel::class, 'pesanan_id');
    }
}
