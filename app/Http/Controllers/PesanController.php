<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Categories;

class PesanController extends Controller
{
    public function view() {
        $menus = Menu::where('status', 1)->whereHas('categories', function($query) {
            $query->where('status', 1);
        })->get();
        $categories = Categories::where('status', 1)->get();
        return view('kasir.pesan', compact('menus', 'categories'));
    }
}
