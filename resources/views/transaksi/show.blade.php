@extends('layouts.app')

@section('content')

<div class="card p-4 col-md-5 mx-auto">

    <h5 class="text-center">Struk Pembelian</h5>
    <hr>

    <p>No: {{ $transaksi->id }}</p>
    <p>Tanggal: {{ $transaksi->created_at }}</p>

    <hr>

    @foreach($details as $d)
        <p>
            {{ $d->nama_barang }} <br>
            {{ $d->qty }} x {{ $d->harga }} = {{ $d->qty * $d->harga }}
        </p>
    @endforeach

    <hr>

    <h5>Total: Rp {{ number_format($transaksi->total,0,',','.') }}</h5>

    <div class="text-center mt-3">
        {!! QrCode::size(120)->generate($transaksi->cipher_qr) !!}
    </div>

    <a href="/transaksi" class="btn btn-secondary mt-3 w-100">Kembali</a>

</div>

@endsection