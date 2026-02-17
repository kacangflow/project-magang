@extends('admin.layout')

@section('content')

<div class="card p-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-3">

        <h5 class="fw-bold mb-0">Manajemen Service</h5>

        <div class="d-flex gap-2">

            <input type="text"
                   id="searchInput"
                   class="form-control form-control-sm"
                   placeholder="Cari user..."
                   style="width:180px">

            <button onclick="window.print()" class="btn btn-secondary btn-sm">
                <i class="bi bi-printer"></i>
            </button>

            <button onclick="exportTable()" class="btn btn-success btn-sm">
                <i class="bi bi-file-earmark-excel"></i>
            </button>

            <button class="btn btn-primary btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#addServiceModal">
                <i class="bi bi-plus-lg"></i> Tambah Service
            </button>

        </div>
    </div>


    {{-- ================= SUMMARY ================= --}}
    <div class="row mb-4 g-3">

        <div class="col-md-3">
            <div class="card p-3 text-center">
                <small>Total Service</small>
                <h5 class="fw-bold text-primary">
                    {{ $totalService ?? 0 }}
                </h5>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 text-center">
                <small>Omzet Hari Ini</small>
                <h5 class="fw-bold text-success">
                    Rp {{ number_format($todayOmzet ?? 0,0,',','.') }}
                </h5>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 text-center">
                <small>Masih Proses</small>
                <h5 class="fw-bold text-warning">
                    {{ $proses ?? 0 }}
                </h5>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 text-center">
                <small>Selesai</small>
                <h5 class="fw-bold text-success">
                    {{ $selesai ?? 0 }}
                </h5>
            </div>
        </div>

    </div>


    {{-- ================= TABLE ================= --}}
    <div class="table-responsive">

        <table class="table table-hover align-middle" id="serviceTable">

            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>User</th>
                    <th>No HP</th>
                    <th>Teknisi</th>
                    <th>Kerusakan</th>
                    <th>Harga</th>
                    <th>Garansi</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Komplain</th>
                    <th>Pembayaran</th>
                    <th>Komisi</th>
                    <th width="180" class="no-print">Aksi</th>
                </tr>
            </thead>

            <tbody>

            @forelse($services ?? [] as $s)
            <tr>
                <td class="fw-semibold">{{ $s->code }}</td>
                <td>{{ $s->user }}</td>
                <td>{{ $s->phone }}</td>
                <td>{{ $s->tech }}</td>
                <td>{{ $s->problem }}</td>
                <td>Rp {{ number_format($s->price,0,',','.') }}</td>
                <td>{{ $s->garansi }}</td>
                <td>{{ $s->date }}</td>
                <td>{{ $s->status }}</td>
                <td>{{ $s->complain ? 'Komplain' : 'Aman' }}</td>

                <td>
                    @if($s->payment == 'cash')
                        <span class="badge bg-info">Cash</span>
                    @elseif($s->payment == 'transfer')
                        <span class="badge bg-primary">Transfer</span>
                    @else
                        <span class="badge bg-warning">Split</span>
                    @endif
                </td>

                <td class="text-success fw-bold">
                    Rp {{ number_format($s->price * 0.2,0,',','.') }}
                </td>

                <td class="d-flex gap-1 no-print">
                    <button class="btn btn-info btn-sm"><i class="bi bi-eye"></i></button>
                    <button class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                </td>
            </tr>

            @empty
            <tr>
                <td colspan="13" class="text-center text-muted">Belum ada data</td>
            </tr>
            @endforelse

            </tbody>
        </table>

    </div>

</div>



{{-- ================= SCRIPTS ================= --}}
@push('scripts')
<script>
document.getElementById('searchInput').addEventListener('keyup', function () {
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll("#serviceTable tbody tr");

    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';
    });
});
</script>
@endpush

@endsection
