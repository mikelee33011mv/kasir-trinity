<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categories;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoriesController extends Controller
{
    public function view(Request $request) {
        $filter = $request->get('status', 'active');
        $query = Categories::query();

        if ($filter == 'active') {
            $query->where('status', 1);
        } elseif ($filter == 'inactive') {
            $query->where('status', 0);
        }
        $categories = $query->orderBy('nama')->get();
        return view('admin.kategori', compact('categories', 'filter'));
    }

    public function create(Request $request) {
        $id = Categories::all();
        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories')->ignore($id)
            ]
        ], [
            'nama.unique' => 'Nama sudah ada'
        ]);
        $validated['nama'] = ucwords(Str::lower($validated['nama']));
        Categories::create($validated);
        return redirect()->back()->with('success', 'Kategori berhasil ditambahkan');
    }

    public function update(Request $request, $id) {
        $validated = $request->validate([
            'nama' => [
                'string',
                'max:50',
                'required',
                Rule::unique('categories')->ignore($id)
            ]
        ], [
            'nama.unique' => 'Nama sudah ada'
        ]);
            
        $validated['nama'] = ucwords(Str::lower($validated['nama']));
        Categories::findOrFail($id)->update($validated);
        
        return redirect()->back()->with('success', 'Kategori berhasil diperbaharui'); 
    }

    // toggle 
    public function toggle($id) {
        $kategori = Categories::findOrFail($id);
        $kategori->status = !$kategori->status;
        $kategori->save();
        return redirect()->back()->with('success', 'status berhasil diperbaharui');
    }

    public function delete($id) {
        $kategori = Categories::findOrFail($id);
        $kategori->delete();
        return redirect()->back()->with('success', 'data berhasil dihapus');
    }
}
