<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockCard;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\LowStockNotification;


class ItemController extends Controller
{
   public function index()
    {
    $items = Item::all();
    return inertia('Admin/Index', ['items' => $items]);
    }

    public function add()
    {
        return inertia('Admin/Create');
    }

    public function addProcess(Request $request)
{
    // validasi input
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'qty' => 'required|digits_between:1,6',
        'unit' => 'required|string|max:100',
    ]);

    // simpan data ke database
    $item = Item::create($validated);

    // Kirim notifikasi jika stok kurang dari 5
    // $user = Auth::user();
    // if ($item->stock < 5 && $user) {
    //     $user->notify(new LowStockNotification($item));
    // }

    // redirect ke halaman daftar barang dengan pesan sukses
    return redirect()->route('items.index')->with('success', 'Item created successfully.');
    }

    public function edit($id)
    {
        $item = Item::findOrFail($id);
        return inertia('Admin/Edit', ['item' => $item]);
    }

    public function update(Request $request, $id)
    {
        // validasi input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:100',
        ]);

        // update data di database (contoh menggunakan model Item)
        $item = Item::findOrFail($id);
        $item->update($validated);

        // redirect ke halaman daftar barang dengan pesan sukses
        return redirect()->route('items.index')->with('success', 'Item updated successfully.');
    }
    
    // menampilkan kartu stok item
    public function stockCard($id)
    {
        $item = Item::with('stockCards')->findOrFail($id);
        return inertia('Admin/StockCard', ['item' => $item]);
    }
    
    // menampilkan kartu stok item
     public function editStock($id)
    {
        $item = Item::findOrFail($id);
        return inertia('Admin/EditStock', ['item' => $item]);
    }

     // memperbarui stok item 
    public function updateStock(Request $request, $id)
    {
    // validasi input
    $validated = $request->validate([
        'qty' => 'required|digits_between:1,6',
        'type' => 'required|string|max:100',
        'description' => 'nullable|string|max:255',
    ]);

    // Ambil item berdasarkan ID
    $item = Item::findOrFail($id);

    // Cek jika type = out dan stok tidak mencukupi
    if ($validated['type'] === 'out' && $item->qty < $validated['qty']) {
        return back()->withErrors(['qty' => 'Jumlah stok tidak mencukupi untuk pengeluaran ini.'])->withInput();
    }

    // Buat catatan kartu stok
    StockCard::create([
        'item_id' => $id,
        'type' => $validated['type'],
        'qty' => $validated['qty'],
        'description' => $validated['description'] ?? '',
    ]);

    // Update stok berdasarkan jenis transaksi
    if ($validated['type'] === 'in') {
        $item->qty += $validated['qty'];
    } elseif ($validated['type'] === 'out') {
        $item->qty -= $validated['qty'];
    }

    $item->save();

    // redirect ke halaman daftar barang dengan pesan sukses
    return redirect()->route('items.index')->with('success', 'Item stock updated successfully.');
    }


    public function delete($id)
    {
        $item = Item::findOrFail($id);
        $item->delete();

        return redirect()->route('items.index')->with('success', 'Item deleted successfully.');
    }
}