<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = ['kode_transaksi', 'id_user', 'total', 'metode_bayar', 'tanggal',  'status_pembayaran', 'midtrans_order_id', 'paid_at'];

    public function detailTransaksi() {
        return $this->hasMany(DetailTransaksi::class, 'id_transaksi');
    }

    public function user() {
        return $this->belongsTo(User::class, 'id_user');
    }
}
