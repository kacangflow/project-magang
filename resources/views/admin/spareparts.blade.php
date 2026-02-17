@extends('admin.layout')

@section('content')

<div class="card p-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Manajemen Sparepart</h5>

        <div class="d-flex gap-2">

            {{-- SEARCH --}}
            <input type="text" id="searchPart"
                   class="form-control form-control-sm"
                   placeholder="Cari sparepart..."
                   style="width:200px">

            {{-- PRINT --}}
            <button onclick="window.print()" class="btn btn-secondary btn-sm">
                <i class="bi bi-printer"></i>
            </button>

            {{-- EXPORT --}}
            <button onclick="exportPart()" class="btn btn-success btn-sm">
                <i class="bi bi-file-earmark-excel"></i>
            </button>

            <button class="btn btn-success btn-sm">
                <i class="bi bi-box-arrow-in-down"></i> Masuk
            </button>

            <button class="btn btn-warning btn-sm">
                <i class="bi bi-box-arrow-up"></i> Keluar
            </button>

            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addPartModal">
                <i class="bi bi-plus-lg"></i> Tambah
            </button>

        </div>
    </div>


    {{-- SUMMARY --}}
    <div class="row mb-4 g-3">

        <div class="col-md-3">
            <div class="card p-3 text-center">
                <small>Total Item</small>
                <h5 class="fw-bold text-primary">15</h5>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 text-center">
                <small>Total Stok</small>
                <h5 class="fw-bold text-success">120 pcs</h5>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 text-center">
                <small>Nilai Gudang</small>
                <h5 class="fw-bold text-danger">Rp 12.500.000</h5>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 text-center">
                <small>Stok Menipis</small>
                <h5 class="fw-bold text-warning">2 Item</h5>
            </div>
        </div>

    </div>



    {{-- TABLE SPAREPART --}}
    <div class="table-responsive">

        <table class="table table-hover align-middle" id="partTable">

            <thead class="table-light">
            <tr>
                <th>Nama</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Total Nilai</th>
                <th width="180" class="no-print">Aksi</th>
            </tr>
            </thead>

            <tbody>

            @foreach([
                ['name'=>'LCD iPhone 11','stok'=>12,'harga'=>450000],
                ['name'=>'Baterai iPhone X','stok'=>2,'harga'=>250000] {{-- stok kritis --}}
            ] as $s)

            <tr>

                <td class="fw-semibold">{{ $s['name'] }}</td>

                <td>
                    @if($s['stok'] <= 3)
                        <span class="badge bg-danger">
                            {{ $s['stok'] }} pcs ⚠
                        </span>
                    @else
                        <span class="badge bg-success">
                            {{ $s['stok'] }} pcs
                        </span>
                    @endif
                </td>

                <td>Rp {{ number_format($s['harga'],0,',','.') }}</td>

                <td class="fw-bold text-primary">
                    Rp {{ number_format($s['stok']*$s['harga'],0,',','.') }}
                </td>

                <td class="d-flex gap-1 no-print">
                    <button class="btn btn-success btn-sm">+</button>
                    <button class="btn btn-warning btn-sm">-</button>
                    <button class="btn btn-danger btn-sm">Retur</button>
                </td>

            </tr>

            @endforeach

            </tbody>

        </table>

    </div>

</div>



{{-- ================= MODAL TAMBAH SPAREPART ================= --}}
<div class="modal fade" id="addPartModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <form>
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Sparepart</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-2">
                        <label>Nama</label>
                        <input type="text" class="form-control" required>
                    </div>

                    <div class="mb-2">
                        <label>Harga</label>
                        <input type="number" class="form-control" required>
                    </div>

                    <div class="mb-2">
                        <label>Stok Awal</label>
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
document.getElementById('searchPart').addEventListener('keyup', function(){
    let val = this.value.toLowerCase();
    let rows = document.querySelectorAll("#partTable tbody tr");

    rows.forEach(r=>{
        r.style.display = r.innerText.toLowerCase().includes(val) ? '' : 'none';
    });
});


// EXPORT CSV
function exportPart(){
    let csv = [];
    let rows = document.querySelectorAll("#partTable tr");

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
    link.download = "sparepart-report.csv";
    link.click();
}

</script>
@endpush
