<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    protected $fillable = ['nama', 'status'];

    protected $casts = ['status' => 'boolean'];

    public function menus() {
        return $this->hasMany(Menu::class, 'id_kategori');
    }
}
