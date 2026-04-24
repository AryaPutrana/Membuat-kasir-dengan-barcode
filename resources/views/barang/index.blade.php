@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Data Barang</h4>
    <a href="/barang/create" class="btn btn-primary">+ Tambah Barang</a>
</div>

<div class="card p-3">

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Nama</th>
                <th>Harga</th>
                <th>Stok</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>

        <tbody>
        @foreach($data as $b)
            <tr>
                <td>{{ $b->nama }}</td>
                <td>Rp {{ number_format($b->harga, 0, ',', '.') }}</td>
                <td>{{ $b->stok }}</td>
                <td>
                    <a href="/barang/{{ $b->id }}/edit" class="btn btn-sm btn-warning">Edit</a>

                    <form action="/barang/{{ $b->id }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>

    </table>

</div>

@endsection