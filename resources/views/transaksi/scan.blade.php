@extends('layouts.app')

@section('content')

<h4 class="mb-3">Scan QR</h4>

<div class="mb-3">
    <button class="btn btn-dark" onclick="setMode('normal')">Normal</button>
    <button class="btn btn-primary" onclick="setMode('grayscale')">Grayscale</button>
    <button class="btn btn-warning" onclick="setMode('threshold')">Threshold</button>

    <button class="btn btn-success ms-3" onclick="startProcessing()">Start</button>
    <button class="btn btn-danger" onclick="stopProcessing()">Stop</button>

    <span id="status" class="ms-3 text-muted">Processing OFF</span>
</div>

<div class="row">
    <div class="col-md-4">
        <video id="video" width="300" height="300" autoplay playsinline style="display:none;"></video>
        <canvas id="canvas" width="300" height="300" style="border:1px solid #ccc;"></canvas>
    </div>

    <div class="col-md-8">
        <div class="card p-3">
            <h5>Hasil Scan</h5>
            <div id="hasil">Belum ada data</div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jsqr/dist/jsQR.js"></script>

<script>
// =======================
// 🎥 KAMERA
// =======================
const video = document.getElementById("video");

navigator.mediaDevices.getUserMedia({ video: { facingMode: "environment" } })
.then(stream => video.srcObject = stream)
.catch(err => alert("Kamera error: " + err));


// =======================
// 🧠 CANVAS
// =======================
const canvas = document.getElementById("canvas");
const ctx = canvas.getContext("2d");

let processing = false;
let mode = "normal";
let lastResult = null;


// =======================
// 🎯 MODE
// =======================
function setMode(m) {
    mode = m;
}


// =======================
// 🔐 HASIL QR
// =======================
function onScanSuccess(decodedText) {

    if (decodedText === lastResult) return;
    lastResult = decodedText;

    fetch('/decrypt', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ cipher: decodedText })
    })
    .then(res => res.json())
    .then(data => {

        let html = `<h5>Total: Rp ${data.total}</h5><hr>`;

        data.items.forEach(item => {
            html += `<p>${item.nama} - ${item.qty} x ${item.harga}</p>`;
        });

        document.getElementById("hasil").innerHTML = html;
    });
}


// =======================
// 🟩 KOTAK GUIDE
// =======================
function drawGuideBox() {
    const size = 200;
    const x = (canvas.width - size) / 2;
    const y = (canvas.height - size) / 2;

    ctx.strokeStyle = "lime";
    ctx.lineWidth = 3;
    ctx.strokeRect(x, y, size, size);
}


// =======================
// 🔄 PROCESS FRAME FINAL
// =======================
function processFrame() {
    if (!processing) return;

    // 1. Ambil gambar asli
    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

    let imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);

    // 2. Scan QR dari gambar asli
    const code = jsQR(imageData.data, canvas.width, canvas.height);

    let data = imageData.data;

    // 3. FILTER
    for (let i = 0; i < data.length; i += 4) {

        let r = data[i];
        let g = data[i+1];
        let b = data[i+2];

        let gray = 0.299 * r + 0.587 * g + 0.114 * b;

        if (mode === "grayscale") {
            data[i] = data[i+1] = data[i+2] = gray;
        }
        else if (mode === "threshold") {
            let v = gray > 128 ? 255 : 0;
            data[i] = data[i+1] = data[i+2] = v;
        }
    }

    // 4. TAMPILKAN (langsung, tanpa flip bug)
    ctx.putImageData(imageData, 0, 0);

    // 5. GUIDE
    drawGuideBox();

    // 6. HASIL QR
    if (code) {
        onScanSuccess(code.data);
    }

    requestAnimationFrame(processFrame);
}


// =======================
// ▶️ START
// =======================
function startProcessing() {
    if (processing) return;

    processing = true;
    lastResult = null;

    document.getElementById("status").innerText = "Processing ON";

    processFrame();
}


// =======================
// ⛔ STOP
// =======================
function stopProcessing() {
    processing = false;

    document.getElementById("status").innerText = "Processing OFF";

    ctx.clearRect(0, 0, canvas.width, canvas.height);
}
</script>

@endsection