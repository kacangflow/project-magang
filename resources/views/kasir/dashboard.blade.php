@extends('admin.layout')

@section('content')

{{-- ===== HEADER ===== --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">💳 Kasir Transaksi</h5>

    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-secondary btn-sm">
            <i class="bi bi-printer"></i> Print
        </button>
    </div>
</div>



<div class="row g-4">

{{-- ================= INPUT TRANSAKSI ================= --}}
<div class="col-md-5">

    <div class="card p-4">

        <h6 class="fw-bold mb-3">Data Pelanggan</h6>

        <input id="custName" class="form-control mb-3" placeholder="Nama Pelanggan">

        <select id="service" class="form-select mb-3">
            <option value="">-- Pilih Layanan --</option>
            <option value="50000">Servis Smartphone - 50K</option>
            <option value="100000">Servis Laptop - 100K</option>
            <option value="150000">Ganti LCD - 150K</option>
            <option value="75000">Instal Ulang - 75K</option>
            <option value="20000">Sparepart - 20K</option>
        </select>

        <input id="qty" type="number" class="form-control mb-3" value="1" min="1">

        <hr>

        <h5 class="fw-bold">
            Total :
            <span class="text-primary">Rp <span id="total">0</span></span>
        </h5>

        <button id="payBtn" class="btn btn-success w-100 mt-3">
            <i class="bi bi-whatsapp"></i> Bayar & Kirim Struk
        </button>

    </div>

</div>



{{-- ================= PREVIEW STRUK ================= --}}
<div class="col-md-7">

    <div class="card p-4">

        <h6 class="fw-bold">Preview Struk</h6>

        <pre id="receipt" class="bg-light p-3 rounded mt-3 small"></pre>

    </div>

</div>

</div>



{{-- ================= RIWAYAT HARI INI ================= --}}
<div class="card p-4 mt-4">

    <h6 class="fw-bold mb-3">Transaksi Hari Ini</h6>

    <div class="table-responsive">
        <table class="table table-sm align-middle" id="historyTable">
            <thead class="table-light">
                <tr>
                    <th>Nama</th>
                    <th>Layanan</th>
                    <th>Qty</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

</div>

@endsection



@push('scripts')
<script>

const service = document.getElementById("service");
const qty = document.getElementById("qty");
const total = document.getElementById("total");
const receipt = document.getElementById("receipt");
const payBtn = document.getElementById("payBtn");
const history = document.querySelector("#historyTable tbody");

function rupiah(n){
    return new Intl.NumberFormat("id-ID").format(n);
}

function updateTotal(){
    let price = parseInt(service.value || 0);
    let q = parseInt(qty.value || 1);
    let t = price * q;

    total.innerText = rupiah(t);

    receipt.innerText =
`===== DOKTERAPPLEID =====
Nama     : ${custName.value}
Layanan  : ${service.options[service.selectedIndex]?.text}
Qty      : ${q}
Total    : Rp ${rupiah(t)}

Terima kasih 🙏`;
}

service.onchange = updateTotal;
qty.oninput = updateTotal;
custName.oninput = updateTotal;

updateTotal();



payBtn.onclick = function(){

    let text = receipt.innerText;

    // kirim WA
    window.open(
        "https://wa.me/6282327702474?text=" + encodeURIComponent(text),
        "_blank"
    );

    // tambah ke tabel riwayat
    let row = `
        <tr>
            <td>${custName.value}</td>
            <td>${service.options[service.selectedIndex]?.text}</td>
            <td>${qty.value}</td>
            <td>Rp ${rupiah(parseInt(service.value)*qty.value)}</td>
        </tr>
    `;

    history.insertAdjacentHTML('beforeend', row);

    custName.value = "";
    qty.value = 1;
    updateTotal();
}

</script>
@endpush
