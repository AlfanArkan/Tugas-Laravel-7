<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        // Menampilkan semua transaksi + relasi user
        $transaksis = Transaksi::with('user')->get();
        return response()->json($transaksis);
    }

    public function show($id)
    {
        $transaksi = Transaksi::with('user')->find($id);
        if (!$transaksi) {
            return response()->json(['message' => 'Data not found'], 404);
        }

        return response()->json($transaksi);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'produk' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'total_harga' => 'required|numeric|min:0',
        ]);

        $transaksi = Transaksi::create($validated);
        return response()->json($transaksi, 201);
    }

    public function update(Request $request, $id)
    {
        $transaksi = Transaksi::find($id);
        if (!$transaksi) {
            return response()->json(['message' => 'Data not found'], 404);
        }

        $transaksi->update($request->all());
        return response()->json($transaksi);
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::find($id);
        if (!$transaksi) {
            return response()->json(['message' => 'Data not found'], 404);
        }

        $transaksi->delete();
        return response()->json(['message' => 'Data deleted successfully']);
    }
}
