@extends('layouts.app')

@section('content')

<div>

    <h2 class="mb-4">Dashboard Gudang Frozen Food</h2>

    <!-- STAT -->
    <div class="row g-3">

        <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h6>Total Barang</h6>
                <h3>{{ \App\Models\Barang::count() }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h6>Total Transaksi</h6>
                <h3>{{ \App\Models\Transaksi::count() }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h6>Total Pendapatan</h6>
                <h3>
                    Rp {{ number_format(\App\Models\Transaksi::sum('total') ?? 0, 0, ',', '.') }}
                </h3>
            </div>
        </div>

    </div>

    <!-- STOK BARANG -->
    <div class="card mt-4 shadow-sm">
        <div class="card-header bg-white">
            <strong>Stok Barang</strong>
        </div>

        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Nama Barang</th>
                        <th>Harga</th>
                        <th>Stock</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach(\App\Models\Barang::latest()->take(10)->get() as $b)
                    <tr>
                        <td>{{ $b->nama }}</td>

                        <td>
                            Rp {{ number_format($b->harga, 0, ',', '.') }}
                        </td>

                        <!-- STOCK -->
                        <td>
                            @php
                                $stock = $b->stok ?? 0;
                            @endphp

                            @if($stock < 5)
                                <span class="badge bg-danger fs-6 px-3 py-2">
                                    ⚠ {{ $stock }}
                                </span>
                            @else
                                <span class="badge bg-success fs-6 px-3 py-2">
                                    {{ $stock }}
                                </span>
                            @endif
                        </td>

                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>

</div>

@endsection