<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Categories;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function view(Request $request) {
        $categories = Categories::where('status', 1)->get();
        $filter = $request->get('status', 'active');
        $query = Menu::query();

        if ($filter == 'active') {
            $query->where('status', 1);
        } elseif ($filter == 'inactive') {
            $query->where('status', 0);
        }
        $menus = $query->orderBy('nama')->get();
        return view('admin.menu', compact('menus', 'filter', 'categories'));
    }
    public function store(Request $request) {
        $validated = Validator::make($request->all(),[
            'nama' => 'required|max:150|unique:menus,nama',
            'id_kategori' => 'required|exists:categories,id',
            'harga' => 'required|numeric|min:1',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'nama.required' => 'Nama menu wajib diisi.',
            'nama.unique' => 'Nama menu sudah digunakan.',
            'nama.max' => 'Nama menu maksimal 150 karakter.',

            'id_kategori.required' => 'Kategori wajib dipilih.',
            'id_kategori.exists' => 'Kategori tidak valid.',

            'harga.required' => 'Harga wajib diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',
            'harga.min' => 'Harga minimal Rp1.',

            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, atau PNG.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ])->validateWithBag('storeMenu');

        $validated['nama'] = ucwords(Str::lower($validated['nama']));
        $validated['harga'] = (int) str_replace('.', '', $request->harga);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time().'.'.$file->getClientOriginalExtension();

            $file->storeAs('menu', $filename, 'public');

            $validated['gambar'] = 'menu/'.$filename;
        }

        Menu::create($validated);

        return back()->with('success', 'Menu berhasil disimpan.');
    }


    public function toggle($id) {
        $menu = Menu::findOrFail($id);
        $menu->status = !$menu->status;
        $menu->save();
        return redirect()->back()->with('success', 'Status berhasil diperbaharui'); 
    }

    // edit menu
    public function update(Request $request, $id) {
        // dd($request);
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|unique:menus,nama,' . $id,
            'id_kategori' => 'required|exists:categories,id',
            'harga' => 'required|numeric|min:1',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:1024',
        ], [
            'harga.min' => 'Harga minimal Rp1.',
            'nama.unique' => 'Nama menu sudah digunakan.',
        ]);
        if ($validator->fails()) {
            return redirect()->route('menu')
                ->withErrors($validator, 'updateMenu')
                ->withInput()
                ->with('edit_menu', $id);
        }
        $validated = $validator->validated();
        $validated['nama'] = ucwords(Str::lower($validated['nama']));
        $menu = Menu::findOrFail($id);
        
        // Jika ada gambar baru
        if ($request->hasFile('gambar')) {
            if ($menu->gambar && Storage::disk('public')->exists($menu->gambar)) {
                Storage::disk('public')->delete($menu->gambar);
            }
            $file = $request->file('gambar');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('menu', $filename, 'public');

            $validated['gambar'] = 'menu/' . $filename;
            } else {
                unset($validated['gambar']);
            }

        $menu->update($validated);
        return redirect()->back()->with('success', 'Data berhasil diperbaharui');
}

    public function delete($id) {
        $menu = Menu::findOrFail($id);
        $menu->delete();
        return redirect()->back()->with('success', 'Data berhasil dihapus');
    }
}