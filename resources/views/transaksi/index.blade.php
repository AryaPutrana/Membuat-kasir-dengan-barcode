@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h4>Transaksi Kasir</h4>
    <a href="/transaksi/riwayat" class="btn btn-secondary">📋 Riwayat</a>
</div>

<div class="card p-3">

<form method="POST" action="/transaksi">
    @csrf

    <div id="items">

        <div class="row mb-2 item">
            <div class="col">
                <select class="form-control barang" name="items[0][nama]">
                    <option value="">-- Pilih Barang --</option>
                    @foreach($barangs as $b)
                        <option value="{{ $b->nama }}" data-harga="{{ $b->harga }}">
                            {{ $b->nama }} - {{ $b->harga }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col">
                <input type="number" class="form-control qty" name="items[0][qty]" placeholder="Qty">
            </div>

            <div class="col">
                <input type="number" class="form-control harga" name="items[0][harga]" readonly>
            </div>

            <div class="col">
                <input type="number" class="form-control subtotal" readonly>
            </div>
        </div>

    </div>

    <button type="button" class="btn btn-outline-primary mt-2" onclick="tambahItem()">+ Tambah Barang</button>

    <div class="mt-3">
        <label>Total</label>
        <input type="number" class="form-control" name="total" id="total" readonly>
    </div>

    <button class="btn btn-success mt-3 w-100">Checkout</button>

</form>

</div>

<script>
function hitung() {
    let total = 0;

    document.querySelectorAll(".item").forEach((row) => {
        let harga = row.querySelector(".harga").value || 0;
        let qty = row.querySelector(".qty").value || 0;

        let subtotal = harga * qty;
        row.querySelector(".subtotal").value = subtotal;

        total += subtotal;
    });

    document.getElementById("total").value = total;
}

document.addEventListener("change", function(e) {
    if (e.target.classList.contains("barang")) {
        let harga = e.target.selectedOptions[0].getAttribute("data-harga");
        let row = e.target.closest(".item");
        row.querySelector(".harga").value = harga;
        hitung();
    }
});

document.addEventListener("input", function(e) {
    if (e.target.classList.contains("qty")) {
        hitung();
    }
});

function tambahItem() {
    let container = document.getElementById("items");
    let index = document.querySelectorAll(".item").length;

    let html = `
        <div class="row mb-2 item">
            <div class="col">
                <select class="form-control barang" name="items[${index}][nama]">
                    <option value="">-- Pilih Barang --</option>
                    @foreach($barangs as $b)
                        <option value="{{ $b->nama }}" data-harga="{{ $b->harga }}">
                            {{ $b->nama }} - {{ $b->harga }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col">
                <input type="number" class="form-control qty" name="items[${index}][qty]" placeholder="Qty">
            </div>

            <div class="col">
                <input type="number" class="form-control harga" name="items[${index}][harga]" readonly>
            </div>

            <div class="col">
                <input type="number" class="form-control subtotal" readonly>
            </div>
        </div>
    `;

    container.insertAdjacentHTML('beforeend', html);
}
</script>

@endsection