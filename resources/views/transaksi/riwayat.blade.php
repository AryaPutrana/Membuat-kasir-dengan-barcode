@extends('layouts.app')

@section('content')

<h4 class="mb-3">Riwayat Transaksi</h4>

<div class="row">
@foreach($transaksis as $t)
    <div class="col-md-4 mb-3">
        <div class="card p-3 text-center">
            <h5>Total: Rp {{ number_format($t->total,0,',','.') }}</h5>

            {!! QrCode::size(120)->generate($t->cipher_qr) !!}

            <a href="/transaksi/{{ $t->id }}" class="btn btn-sm btn-primary mt-2">
                Detail
            </a>
        </div>
    </div>
@endforeach
</div>

@endsection