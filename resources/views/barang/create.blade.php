@extends('layouts.app')

@section('content')

<div class="card p-4 col-md-6 mx-auto">
    <h4 class="mb-3">Tambah Barang</h4>

    <form method="POST" action="/barang">
        @csrf

        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama barang" required>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" placeholder="Masukkan harga" required>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" placeholder="Masukkan stok" required>
        </div>

        <div class="d-flex justify-content-between">
            <a href="/barang" class="btn btn-secondary">Kembali</a>
            <button class="btn btn-success">Simpan</button>
        </div>
    </form>
</div>

@endsection