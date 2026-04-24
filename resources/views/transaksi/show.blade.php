@extends('layouts.app')

@section('content')

<div class="card p-4 col-md-5 mx-auto" id="strukArea">

    <h5 class="text-center">Struk Pembelian</h5>
    <hr>

    <p>No: {{ $transaksi->id }}</p>
    <p>Tanggal: {{ $transaksi->created_at }}</p>

    <hr>

    @foreach($details as $d)
        <p>
            {{ $d->nama_barang }} <br>
            {{ $d->qty }} x {{ number_format($d->harga,0,',','.') }} 
            = {{ number_format($d->qty * $d->harga,0,',','.') }}
        </p>
    @endforeach

    <hr>

    <h5>Total: Rp {{ number_format($transaksi->total,0,',','.') }}</h5>

    <!-- QR DI TENGAH -->
    <div style="text-align:center; margin-top:20px;">
        {!! QrCode::size(120)->generate($transaksi->cipher_qr) !!}
    </div>

</div>

<!-- TOMBOL (TIDAK IKUT KE PRINT) -->
<div class="col-md-5 mx-auto">
    <a href="/transaksi" class="btn btn-secondary mt-3 w-100 no-print">Kembali</a>

    <button onclick="downloadStruk()" class="btn btn-success mt-2 w-100 no-print">
        Download Struk (PDF)
    </button>
</div>

<style>
/* SEMBUNYIKAN SAAT PRINT */
@media print {
    .no-print {
        display: none !important;
    }
}
</style>

<script>
function downloadStruk() {
    const content = document.getElementById('strukArea').innerHTML;

    const win = window.open('', '', 'width=800,height=600');
    win.document.write(`
        <html>
        <head>
            <title>Struk</title>
            <style>
                body { font-family: sans-serif; padding:20px; }
                h5 { text-align:center; }
                p { margin:5px 0; }
            </style>
        </head>
        <body>
            ${content}
        </body>
        </html>
    `);

    win.document.close();
    win.focus();
    win.print();
    win.close();
}
</script>

@endsection