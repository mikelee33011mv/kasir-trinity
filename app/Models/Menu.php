<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'nama', 
        'id_kategori',
        'harga',
        'gambar'
    ];
    protected $casts = [
        'status' => 'boolean'
    ];

    public function categories() {
        return $this->belongsTo(Categories::class, 'id_kategori');
    }
}
