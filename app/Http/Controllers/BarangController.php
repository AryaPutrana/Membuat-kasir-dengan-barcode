<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller; 
use Illuminate\Http\Request;
use App\Models\Barang;
class BarangController extends Controller
{
    public function index() {
        $data = Barang::all();
        return view('barang.index', compact('data'));
    }

    public function create() {
        return view('barang.create');
    }

    public function store(Request $request) {
        Barang::create($request->all());
        return redirect('/barang');
    }

    public function edit($id) {
        $barang = Barang::find($id);
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, $id) {
        Barang::find($id)->update($request->all());
        return redirect('/barang');
    }

    public function destroy($id) {
        Barang::destroy($id);
        return redirect('/barang');
    }
}