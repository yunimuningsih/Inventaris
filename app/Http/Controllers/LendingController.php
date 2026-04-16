<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Lending;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LendingsExport;

class LendingController extends Controller
{
    public function index()
    {
        $lendings = Lending::with(['item', 'user'])
            ->latest()
            ->get();

        return view('lending.index', compact('lendings'));
    }

    public function create()
    {
        $available_items = Item::where('total', '>', 0)->get();
        return view('lending.create', compact('available_items'));
    }

    public function store(Request $request)
    {
        // 1. Validasi input dari form
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'name'    => 'required|string',
            'total'   => 'required|integer|min:1', 
            'date'    => 'required|date',
            'notes'   => 'nullable|string'
        ]);

        // 2. Cari data Item yang mau dipinjam
        $item = Item::findOrFail($request->item_id);

        // 3. Cek apakah stok barang cukup?
        if ($item->total < $request->total) {
            return back()->with('error', 'Stok barang tidak mencukupi! Sisa stok: ' . $item->total);
        }

        // 4. Simpan data ke tabel lendings
        Lending::create([
            'item_id'    => $request->item_id,
            'user_id'    => auth()->user()->id, 
            'name'       => $request->name,
            'total'      => $request->total,    
            'date'       => $request->date,
            'notes'      => $request->notes,
        ]);

        // 5. Kurangi stok di tabel items
        $item->total = $item->total - $request->total;
        $item->save();

        return redirect()->route('lending.index')->with('success', 'Berhasil meminjam barang!');
    }

    // Nama fungsi diubah menjadi markAsReturned agar tidak konflik dengan keyword bawaan PHP
    public function markAsReturned($id)
    {
         $lending = Lending::with('item')->findOrFail($id);

        // Cegah double return
        if ($lending->returned_at) {
            return back()->with('error', 'Barang sudah dikembalikan sebelumnya');
        }

        $item = $lending->item;

        $item->increment('total', $lending->total);
        $item->decrement('lending', $lending->total);

        $lending->update([
            'returned_at' => now()
        ]);

        return back()->with('success', 'Barang berhasil dikembalikan');
    }

    public function delete($id)
    {
        $lending = Lending::findOrFail($id);
        $lending->delete();

        return redirect()->route('lending.index')
            ->with('success', 'Data berhasil dihapus!');
    }

    public function export()
    {
        return Excel::download(new LendingsExport, 'lendings.xlsx');
    }

    public function byItem($id)
    {
        // 1. Cari data Item berdasarkan ID
        $item = Item::findOrFail($id);

        // 2. Cari data Lending (Peminjaman) yang hanya milik item tersebut
        $lendings = Lending::where('item_id', $id)->get();

        // 3. Tampilkan ke view. 
        return view('lending.index', compact('item', 'lendings'));
    }
}