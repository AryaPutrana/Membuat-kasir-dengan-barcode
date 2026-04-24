<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Barang;

class TransaksiController extends Controller
{
    public function dashboard()
    {
        return view('dashboard', [
            'totalTransaksi' => Transaksi::count(),
            'totalPendapatan' => Transaksi::sum('total'),
            'totalBarang' => Barang::count()
        ]);
    }

    public function index()
    {
        $barangs = Barang::all();

        return view('transaksi.index', compact('barangs'));
    }

    public function riwayat()
    {
        $transaksis = Transaksi::latest()->get();

        return view('transaksi.riwayat', compact('transaksis'));
    }

  
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'total' => 'required|numeric'
        ]);

        $items = $request->items;
        $total = $request->total;

        // encrypt
        $response = Http::post('http://127.0.0.1:8001/encrypt', [
            'items' => $items,
            'total' => $total
        ]);

        $cipher = $response['cipher'] ?? null;

        $transaksi = Transaksi::create([
            'total' => $total,
            'cipher_qr' => $cipher
        ]);

    
       foreach ($items as $item) {

    DetailTransaksi::create([
        'transaksi_id' => $transaksi->id,
        'nama_barang' => $item['nama'],
        'qty' => $item['qty'],
        'harga' => $item['harga']
    ]);

    $barang = Barang::where('nama', $item['nama'])->first();

    if ($barang) {
        $barang->stok = $barang->stok - $item['qty'];
        $barang->save();
    }
}

        return redirect('/transaksi/' . $transaksi->id);
    }

    public function show($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $details = DetailTransaksi::where('transaksi_id', $id)->get();

        return view('transaksi.show', compact('transaksi', 'details'));
    }
    // Decrypt
    public function decrypt(Request $request)
    {
        $response = Http::post('http://127.0.0.1:8001/decrypt', [
            'cipher' => $request->cipher
        ]);

        return response()->json($response['data'] ?? []);
    }
}