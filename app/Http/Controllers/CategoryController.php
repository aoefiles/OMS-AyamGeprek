<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        
        Category::create([
            'name' => $request->name,
            'is_active' => $request->has('is_active')
        ]);

        return redirect()->route('menus.index', ['tab' => 'kategori'])->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function update(Request $request, Category $category)
    {
        $request->validate(['name' => 'required|string|max:255']);
        
        $category->update([
            'name' => $request->name,
            'is_active' => $request->has('is_active')
        ]);

        return redirect()->route('menus.index', ['tab' => 'kategori'])->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy(Category $category)
    {
        $category->delete(); // Menu yang terhubung akan otomatis terhapus karena relasi cascadeOnDelete di database
        return redirect()->route('menus.index', ['tab' => 'kategori'])->with('success', 'Kategori berhasil dihapus!');
    }
}