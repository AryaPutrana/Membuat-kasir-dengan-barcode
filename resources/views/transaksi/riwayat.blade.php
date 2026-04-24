@extends('layouts.app')

@section('content')

<h4 class="mb-3">Riwayat Transaksi</h4>

<div class="row">
@foreach($transaksis as $t)
    <div class="col-md-4 mb-3">
        <div class="card p-3">
            
            <h5>Total: Rp {{ number_format($t->total,0,',','.') }}</h5>

            <hr>

            <h6>Detail Pembelian:</h6>
            <ul class="list-group mb-2">
                @foreach($t->details as $d)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $d->nama_barang }} (x{{ $d->qty }})</span>
                        <span>Rp {{ number_format($d->harga,0,',','.') }}</span>
                    </li>
                @endforeach
            </ul>

            <a href="/transaksi/{{ $t->id }}" class="btn btn-sm btn-primary">
                Detail Lengkap
            </a>

        </div>
    </div>
@endforeach
</div>

@endsection