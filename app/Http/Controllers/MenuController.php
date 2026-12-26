<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class MenuController extends Controller
{
    public function index(Request $request)
    {
        // Membaca posisi Tab saat ini (default: 'menu')
        $tab = $request->query('tab', 'menu');
        // Membaca filter kategori (default: 'semua')
        $filter = $request->query('filter', 'semua');

        // Mengambil data untuk Tab Kategori
        $categories = \App\Models\Category::orderBy('created_at', 'desc')->paginate(10);
        
        // Mengambil Kategori Aktif untuk tombol Filter di Tab Menu
        $activeCategories = \App\Models\Category::where('is_active', true)->get();

        // Mengambil data untuk Tab Menu (beserta filter-nya)
        $menuQuery = \App\Models\Menu::with('category')->orderBy('created_at', 'desc');
        if ($filter !== 'semua') {
            $menuQuery->where('category_id', $filter);
        }
        $menus = $menuQuery->paginate(10);

        return view('menus.index', compact('menus', 'categories', 'activeCategories', 'tab', 'filter'));
    }

    public function create()
    {
        // Mengambil semua kategori aktif untuk dropdown
        $categories = Category::where('is_active', true)->get();
        
        // Mencari ID dari kategori 'Menu Ayam' untuk memicu form dinamis
        $mainDishCategory = Category::where('name', 'Menu Ayam')->first();
        $mainDishId = $mainDishCategory ? $mainDishCategory->id : null;

        return view('menus.create', compact('categories', 'mainDishId'));
    }

    public function store(Request $request)
    {
        // Gabungkan harga jika dari form main dish
        $request->merge(['price' => $request->price ?? $request->price_main]);

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'price_without_rice' => 'nullable|numeric',
            'available_parts' => 'nullable|array',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except(['image', 'available_parts', 'price_main']);

        if ($request->hasFile('image')) {
            $data['image_url'] = $request->file('image')->store('menus', 'public');
        }

        if ($request->has('available_parts')) {
            $data['available_parts'] = json_encode($request->available_parts);
        }

        // Tangkap checkbox 'is_available' (jika tidak dicentang, Laravel tidak mengirim nilai)
        $data['is_available'] = $request->has('is_available');

        Menu::create($data);
        return redirect()->route('menus.index')->with('success', 'Menu baru berhasil ditambahkan!');
    }

    public function edit(Menu $menu)
    {
        $categories = \App\Models\Category::where('is_active', true)->get();
        $mainDishCategory = \App\Models\Category::where('name', 'Menu Ayam')->first();
        $mainDishId = $mainDishCategory ? $mainDishCategory->id : null;

        return view('menus.edit', compact('menu', 'categories', 'mainDishId'));
    }

    public function update(Request $request, Menu $menu)
    {
        // Gabungkan harga jika yang diisi adalah form Main Dish
        $request->merge(['price' => $request->price ?? $request->price_main]);

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required',
            'price' => 'required|numeric',
            'price_without_rice' => 'nullable|numeric',
            'available_parts' => 'nullable|array',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except(['image', 'available_parts', 'price_main']);

        // Jika upload gambar baru, hapus gambar lama
        if ($request->hasFile('image')) {
            if ($menu->image_url) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($menu->image_url);
            }
            $data['image_url'] = $request->file('image')->store('menus', 'public');
        }

        $data['available_parts'] = $request->has('available_parts') ? json_encode($request->available_parts) : null;
        $data['is_available'] = $request->has('is_available');

        $menu->update($data);
        return redirect()->route('menus.index')->with('success', 'Menu berhasil diperbarui!');
    }

    // Fungsi destroy (hapus) untuk melengkapi CRUD
    public function destroy(Menu $menu)
    {
        if ($menu->image_url) {
            Storage::disk('public')->delete($menu->image_url);
        }
        $menu->delete();
        return redirect()->route('menus.index')->with('success', 'Menu berhasil dihapus!');
    }
}