@extends('admin.layout')
@section('content')

{{-- ================= HEADER ================= --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Manajemen Keuangan / Kas</h5>

    <div class="d-flex gap-2">

        <input type="text" id="searchKas"
               class="form-control form-control-sm"
               placeholder="Cari transaksi..."
               style="width:180px">

        <button onclick="window.print()" class="btn btn-secondary btn-sm">
            <i class="bi bi-printer"></i>
        </button>

        <button onclick="exportKas()" class="btn btn-success btn-sm">
            <i class="bi bi-file-earmark-excel"></i>
        </button>

        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addKasModal">
            <i class="bi bi-plus-lg"></i> Tambah
        </button>

    </div>
</div>



{{-- ================= SUMMARY ================= --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card p-3 text-center">
            <small>Kas Masuk</small>
            <h5 class="text-success fw-bold">Rp 5.000.000</h5>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 text-center">
            <small>Kas Keluar</small>
            <h5 class="text-danger fw-bold">Rp 2.000.000</h5>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 text-center">
            <small>Saldo</small>
            <h5 class="text-primary fw-bold">Rp 3.000.000</h5>
        </div>
    </div>

</div>



{{-- ================= TABLE TRANSAKSI ================= --}}
<div class="card p-3">

    <div class="table-responsive">

        <table class="table table-hover align-middle" id="kasTable">

            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Keterangan</th>
                    <th>Tipe</th>
                    <th>Jumlah</th>
                    <th class="no-print" width="120">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @foreach([
                    ['date'=>'11 Feb','cat'=>'Service','note'=>'Service Budi','type'=>'masuk','amount'=>350000],
                    ['date'=>'11 Feb','cat'=>'Beli Sparepart','note'=>'LCD Supplier','type'=>'keluar','amount'=>200000],
                ] as $k)

                <tr>
                    <td>{{ $k['date'] }}</td>
                    <td>{{ $k['cat'] }}</td>
                    <td>{{ $k['note'] }}</td>

                    <td>
                        @if($k['type']=='masuk')
                            <span class="badge bg-success">Masuk</span>
                        @else
                            <span class="badge bg-danger">Keluar</span>
                        @endif
                    </td>

                    <td class="fw-bold {{ $k['type']=='masuk' ? 'text-success' : 'text-danger' }}">
                        Rp {{ number_format($k['amount'],0,',','.') }}
                    </td>

                    <td class="no-print">
                        <button class="btn btn-sm btn-danger">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>



{{-- ================= MODAL TAMBAH KAS ================= --}}
<div class="modal fade" id="addKasModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <form>

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Transaksi Kas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-2">
                        <label>Kategori</label>
                        <input type="text" class="form-control">
                    </div>

                    <div class="mb-2">
                        <label>Keterangan</label>
                        <input type="text" class="form-control">
                    </div>

                    <div class="mb-2">
                        <label>Tipe</label>
                        <select class="form-select">
                            <option value="masuk">Kas Masuk</option>
                            <option value="keluar">Kas Keluar</option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label>Jumlah</label>
                        <input type="number" class="form-control">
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

// SEARCH
document.getElementById('searchKas').addEventListener('keyup', function(){
    let val = this.value.toLowerCase();
    let rows = document.querySelectorAll("#kasTable tbody tr");

    rows.forEach(r=>{
        r.style.display = r.innerText.toLowerCase().includes(val) ? '' : 'none';
    });
});


// EXPORT CSV
function exportKas(){
    let csv = [];
    let rows = document.querySelectorAll("#kasTable tr");

    rows.forEach(row=>{
        let cols = row.querySelectorAll("td, th");
        let data = Array.from(cols)
            .filter(c => !c.classList.contains('no-print'))
            .map(c => '"' + c.innerText + '"');

        csv.push(data.join(","));
    });

    let blob = new Blob([csv.join("\n")], {type:'text/csv'});
    let link = document.createElement("a");

    link.href = URL.createObjectURL(blob);
    link.download = "laporan-kas.csv";
    link.click();
}

</script>
@endpush
