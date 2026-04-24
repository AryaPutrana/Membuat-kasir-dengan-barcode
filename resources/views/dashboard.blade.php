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
        <div class="card-header bg-white d-flex justify-content-between">
            <strong>Stok Barang</strong>

            <button onclick="downloadExcel()" class="btn btn-success btn-sm">
                ⬇  Excel
            </button>
        </div>

        <div class="card-body p-0">
            <table id="tabelData" class="table table-striped mb-0">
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
                        <td>Rp {{ number_format($b->harga, 0, ',', '.') }}</td>
                        <td>{{ $b->stok ?? 0 }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- GRAFIK PENJUALAN -->
    <div class="card mt-4 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <strong>Grafik Penjualan</strong>

            <div class="d-flex gap-2">
                <select id="modeChart" class="form-select">
                    <option value="harian">Harian</option>
                    <option value="bulanan">Bulanan</option>
                </select>

                <button onclick="downloadPenjualanExcel()" class="btn btn-success btn-sm">
                    ⬇ Excel
                </button>
            </div>
        </div>

        <div class="card-body">
            <canvas id="penjualanChart" height="100"></canvas>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // =====================
    // EXPORT STOK
    // =====================
    function downloadExcel() {
        let table = document.getElementById("tabelData").outerHTML;
        let data = `<html><body>${table}</body></html>`;
        let blob = new Blob([data], { type: "application/vnd.ms-excel" });
        let a = document.createElement("a");
        a.href = URL.createObjectURL(blob);
        a.download = "stok-barang.xls";
        a.click();
    }

    // =====================
    // DATA PENJUALAN
    // =====================
    const harianLabels = [
        @foreach(\App\Models\Transaksi::selectRaw('DATE(created_at) as tgl')->groupBy('tgl')->get() as $t)
            "{{ $t->tgl }}",
        @endforeach
    ];

    const harianTotal = [
        @foreach(\App\Models\Transaksi::selectRaw('DATE(created_at) as tgl, SUM(total) as total')->groupBy('tgl')->get() as $t)
            {{ $t->total }},
        @endforeach
    ];

    const harianCount = [
        @foreach(\App\Models\Transaksi::selectRaw('DATE(created_at) as tgl, COUNT(*) as jumlah')->groupBy('tgl')->get() as $t)
            {{ $t->jumlah }},
        @endforeach
    ];

    const bulananLabels = [
        @foreach(\App\Models\Transaksi::selectRaw('DATE_FORMAT(created_at,"%Y-%m") as bulan')->groupBy('bulan')->get() as $t)
            "{{ $t->bulan }}",
        @endforeach
    ];

    const bulananTotal = [
        @foreach(\App\Models\Transaksi::selectRaw('DATE_FORMAT(created_at,"%Y-%m") as bulan, SUM(total) as total')->groupBy('bulan')->get() as $t)
            {{ $t->total }},
        @endforeach
    ];

    const bulananCount = [
        @foreach(\App\Models\Transaksi::selectRaw('DATE_FORMAT(created_at,"%Y-%m") as bulan, COUNT(*) as jumlah')->groupBy('bulan')->get() as $t)
            {{ $t->jumlah }},
        @endforeach
    ];

    let chart;
    let currentMode = 'harian';

    function renderChart(labels, total, count) {
        if (chart) chart.destroy();

        chart = new Chart(document.getElementById('penjualanChart'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Total Penjualan',
                        data: total,
                        tension: 0.4
                    },
                    {
                        label: 'Jumlah Transaksi',
                        data: count,
                        tension: 0.4
                    }
                ]
            }
        });
    }

    renderChart(harianLabels, harianTotal, harianCount);

    document.getElementById('modeChart').addEventListener('change', function () {
        currentMode = this.value;

        if (this.value === 'harian') {
            renderChart(harianLabels, harianTotal, harianCount);
        } else {
            renderChart(bulananLabels, bulananTotal, bulananCount);
        }
    });

    // =====================
    // EXPORT EXCEL PENJUALAN
    // =====================
    function downloadPenjualanExcel() {
        let labels = currentMode === 'harian' ? harianLabels : bulananLabels;
        let total = currentMode === 'harian' ? harianTotal : bulananTotal;
        let count = currentMode === 'harian' ? harianCount : bulananCount;

        let table = `
            <table border="1">
                <tr>
                    <th>Tanggal/Bulan</th>
                    <th>Total Penjualan</th>
                    <th>Jumlah Transaksi</th>
                </tr>
        `;

        for (let i = 0; i < labels.length; i++) {
            table += `
                <tr>
                    <td>${labels[i]}</td>
                    <td>${total[i]}</td>
                    <td>${count[i]}</td>
                </tr>
            `;
        }

        table += `</table>`;

        let blob = new Blob([`<html><body>${table}</body></html>`], {
            type: "application/vnd.ms-excel"
        });

        let a = document.createElement("a");
        a.href = URL.createObjectURL(blob);
        a.download = "penjualan-" + currentMode + ".xls";
        a.click();
    }
</script>

@endsection