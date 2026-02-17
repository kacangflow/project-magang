@extends('admin.layout')

@section('content')

<div class="card p-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Data Customer</h5>

        <div class="d-flex gap-2">

            {{-- SEARCH --}}
            <input type="text"
                   id="searchCustomer"
                   class="form-control form-control-sm"
                   placeholder="Cari customer..."
                   style="width:200px">

            {{-- PRINT --}}
            <button onclick="window.print()" class="btn btn-secondary btn-sm">
                <i class="bi bi-printer"></i>
            </button>

            {{-- EXPORT --}}
            <button onclick="exportCustomer()" class="btn btn-success btn-sm">
                <i class="bi bi-file-earmark-excel"></i>
            </button>

            {{-- ADD --}}
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
                <i class="bi bi-plus-lg"></i> Tambah
            </button>

        </div>
    </div>



    {{-- SUMMARY --}}
    <div class="row mb-4 g-3">
        <div class="col-md-3">
            <div class="card text-center p-3">
                <small>Total Customer</small>
                <h5 class="fw-bold text-primary">25</h5>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center p-3">
                <small>Pelanggan Aktif</small>
                <h5 class="fw-bold text-success">18</h5>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center p-3">
                <small>Total Transaksi</small>
                <h5 class="fw-bold text-warning">120x</h5>
            </div>
        </div>
    </div>



    {{-- TABLE --}}
    <div class="table-responsive">
        <table class="table table-hover align-middle" id="customerTable">

            <thead class="table-light">
            <tr>
                <th>Nama</th>
                <th>No HP</th>
                <th>Total Service</th>
                <th>Total Belanja</th>
                <th>Status</th>
                <th width="160" class="no-print">Aksi</th>
            </tr>
            </thead>

            <tbody>

            @foreach([
                [
                    'name'=>'Budi',
                    'phone'=>'0823xxxx',
                    'service'=>5,
                    'total'=>1500000,
                    'status'=>'Aktif'
                ],
                [
                    'name'=>'Sari',
                    'phone'=>'0812xxxx',
                    'service'=>2,
                    'total'=>400000,
                    'status'=>'Blacklist'
                ]
            ] as $c)

            <tr>
                <td class="fw-semibold">{{ $c['name'] }}</td>
                <td>{{ $c['phone'] }}</td>
                <td>{{ $c['service'] }}x</td>

                <td class="fw-bold text-primary">
                    Rp {{ number_format($c['total'],0,',','.') }}
                </td>

                <td>
                    @if($c['status']=='Aktif')
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-danger">Blacklist</span>
                    @endif
                </td>

                <td class="d-flex gap-1 no-print">
                    <button class="btn btn-info btn-sm"><i class="bi bi-eye"></i></button>
                    <button class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                </td>
            </tr>

            @endforeach

            </tbody>

        </table>
    </div>

</div>



{{-- ================= MODAL TAMBAH CUSTOMER ================= --}}
<div class="modal fade" id="addCustomerModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <form>
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Customer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>No HP</label>
                        <input type="text" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Status</label>
                        <select class="form-select">
                            <option>Aktif</option>
                            <option>Blacklist</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">Simpan</button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection



@push('scripts')
<script>

// ================= SEARCH =================
document.getElementById('searchCustomer').addEventListener('keyup', function () {
    let val = this.value.toLowerCase();
    let rows = document.querySelectorAll("#customerTable tbody tr");

    rows.forEach(r => {
        r.style.display = r.innerText.toLowerCase().includes(val) ? '' : 'none';
    });
});


// ================= EXPORT CSV =================
function exportCustomer() {
    let csv = [];
    let rows = document.querySelectorAll("#customerTable tr");

    rows.forEach(row => {
        let cols = row.querySelectorAll("td, th");
        let data = Array.from(cols)
            .filter(c => !c.classList.contains('no-print'))
            .map(c => '"' + c.innerText + '"');

        csv.push(data.join(","));
    });

    let blob = new Blob([csv.join("\n")], { type: 'text/csv' });
    let link = document.createElement("a");

    link.href = URL.createObjectURL(blob);
    link.download = "customer-report.csv";
    link.click();
}

</script>
@endpush
