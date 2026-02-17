@extends('admin.layout')
@section('content')

<div class="card p-4">

    {{-- ================= HEADER ================= --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Invoice / Pembayaran</h5>

        <button class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Buat Invoice
        </button>
    </div>



    {{-- ================= SUMMARY ================= --}}
    <div class="row mb-4 g-3">

        <div class="col-md-3">
            <div class="card p-3 text-center">
                <small>Total Hari Ini</small>
                <h5 class="fw-bold text-primary">Rp 1.200.000</h5>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 text-center">
                <small>Belum Bayar</small>
                <h5 class="fw-bold text-danger">Rp 350.000</h5>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 text-center">
                <small>Lunas</small>
                <h5 class="fw-bold text-success">Rp 850.000</h5>
            </div>
        </div>

    </div>



    {{-- ================= FILTER ================= --}}
    <div class="d-flex gap-2 mb-3">

        <input type="text" id="searchInvoice"
               class="form-control form-control-sm"
               placeholder="Cari customer / invoice..." style="width:220px">

        <select class="form-select form-select-sm" style="width:150px">
            <option>Semua</option>
            <option>Lunas</option>
            <option>Belum Bayar</option>
        </select>

    </div>



    {{-- ================= TABLE ================= --}}
    <div class="table-responsive">

        <table class="table table-hover align-middle" id="invoiceTable">

            <thead class="table-light">
                <tr>
                    <th>No Invoice</th>
                    <th>Tanggal</th>
                    <th>Customer</th>
                    <th>Metode</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th width="220">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @foreach([
                    [
                        'no'=>'INV-001',
                        'date'=>'11 Feb',
                        'customer'=>'Budi',
                        'method'=>'Cash',
                        'total'=>350000,
                        'status'=>'Lunas'
                    ],
                    [
                        'no'=>'INV-002',
                        'date'=>'11 Feb',
                        'customer'=>'Sari',
                        'method'=>'Transfer',
                        'total'=>500000,
                        'status'=>'Belum'
                    ]
                ] as $inv)

                <tr>

                    <td class="fw-semibold">{{ $inv['no'] }}</td>
                    <td>{{ $inv['date'] }}</td>
                    <td>{{ $inv['customer'] }}</td>
                    <td>{{ $inv['method'] }}</td>

                    <td class="fw-bold text-primary">
                        Rp {{ number_format($inv['total'],0,',','.') }}
                    </td>

                    <td>
                        @if($inv['status']=='Lunas')
                            <span class="badge bg-success">Lunas</span>
                        @else
                            <span class="badge bg-danger">Belum Bayar</span>
                        @endif
                    </td>

                    <td class="d-flex gap-2">

                        {{-- DETAIL --}}
                        <button class="btn btn-info btn-sm">
                            <i class="bi bi-eye"></i>
                        </button>

                        {{-- PRINT --}}
                        <button class="btn btn-secondary btn-sm" onclick="window.print()">
                            <i class="bi bi-printer"></i>
                        </button>

                        {{-- BAYAR --}}
                        @if($inv['status']=='Belum')
                        <button class="btn btn-success btn-sm">
                            <i class="bi bi-cash"></i>
                        </button>
                        @endif

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>



{{-- ================= SEARCH SCRIPT ================= --}}
@push('scripts')
<script>
document.getElementById('searchInvoice').addEventListener('keyup', function () {
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll("#invoiceTable tbody tr");

    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';
    });
});
</script>
@endpush

@endsection
