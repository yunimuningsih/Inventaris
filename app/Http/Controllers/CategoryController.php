<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
    {
        // Menghitung jumlah item, DAN menjumlahkan kolom lending & repair dari tabel items
        $semua_kategori = Category::withCount('items')
            ->withSum('items', 'lending')
            ->withSum('items', 'repair')
            ->get();

        return view('admin.category', compact('semua_kategori'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all(); // Pastikan mengambil data kategori

        // Kirim data ke view dengan nama 'categories'
        return view('admin.create', compact('categories'));
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);

        return view('admin.edit', compact('category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $id = null)
    {
        $request->validate([
            'nama_kategori' => 'required',
            'pj_divisi' => 'required',
        ], [
            'nama_kategori' => 'Kolom nama kategori wajib diisi.',
            'pj_divisi' => 'Pilih salah satu divisi.',
        ]);

        Category::create([
            'nama_kategori' => $request->nama_kategori,
            'pj_divisi' => $request->pj_divisi,
        ]);

        return redirect()->route('admin.category')->with('message', 'Data berhasil diperbarui!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $category->update([
            'nama_kategori' => $request->nama_kategori,
            'pj_divisi' => $request->pj_divisi,
        ]);

        return redirect()->route('admin.category')->with('success', 'Berhasil update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Cari data kategori berdasarkan ID
    $kategori = Category::findOrFail($id);
    
    // Hapus data
    $kategori->delete();

    // Redirect (kembalikan) ke halaman kategori dengan pesan sukses
    return redirect()->route('admin.category')->with('pesan', 'Kategori berhasil dihapus!');
    }
}
