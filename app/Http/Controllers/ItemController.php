<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ItemsExport;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        $semua_item = Item::with(['category'])
            ->withCount('lendings')
            ->get();

        return view('admin.item.index', compact('semua_item'));
    }
    public function create()
    {
        $categories = Category::all();

        return view('admin.item.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori' => 'required',
            'nama' => 'required',
            'total' => 'required|integer',
        ]);

        Item::create([
            'kategori' => $request->kategori,
            'nama' => $request->nama,
            'total' => $request->total,
            'repair' => 0,
            'lending' => 0,
        ]);

        return redirect()->route('admin.item.index')
            ->with('success', 'Item berhasil ditambahkan');
    }

    public function edit($id)
    {
        $item = Item::findOrFail($id);
        $categories = Category::all();

        return view('admin.item.edit', compact('item', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'kategori' => 'required',
            'total' => 'required',
            'new_broke_item' => 'nullable|integer|min:0',
        ]);

        $item = Item::findOrFail($id);

        // update basic data
        $item->update([
            'nama' => $request->nama,
            'kategori' => $request->kategori,
            'total' => $request->total,
        ]);

        // repair tambah (increment)
        if ($request->new_broke_item > 0) {
            $item->increment('repair', $request->new_broke_item);
        }

        return redirect()->route('admin.item.index')
            ->with('success', 'Item berhasil diupdate');
    }

    public function lendings($id)
    {
        $item = Item::findOrFail($id);
        $item->load(['lendings.user']);

        // dd($item->lendings);
        return view('admin.item.lendings', compact('item'));
    }

    public function export()
    {
        return Excel::download(new ItemsExport, 'items.xlsx');
    }

    public function destroy($id)
    {
        $item = Item::findOrFail($id);

        // Validasi keamanan tambahan di sisi server
        if ($item->lending > 0 || $item->repair > 0) {
            return redirect()->route('admin.item.index')
                ->with('error', 'Item gagal dihapus karena masih ada yang dipinjam atau diperbaiki.');
        }

        $item->delete();

        return redirect()->route('admin.item.index')
            ->with('success', 'Item berhasil dihapus!');
    }
}
