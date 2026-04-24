@extends('layouts.app')

@section('content')

<div class="card p-4 col-md-6 mx-auto">
    <h4 class="mb-3">Edit Barang</h4>

    <form method="POST" action="/barang/{{ $barang->id }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" name="nama" class="form-control" value="{{ $barang->nama }}" required>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" value="{{ $barang->harga }}" required>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" value="{{ $barang->stok }}" required>
        </div>

        <div class="d-flex justify-content-between">
            <a href="/barang" class="btn btn-secondary">Kembali</a>
            <button class="btn btn-primary">Update</button>
        </div>
    </form>
</div>

@endsection