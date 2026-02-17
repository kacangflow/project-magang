@extends('admin.layout')

@section('content')

{{-- ===== HEADER + ACTION ===== --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Dashboard Overview</h5>

    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-secondary btn-sm">
            <i class="bi bi-printer"></i> Print
        </button>

        <button class="btn btn-success btn-sm" onclick="exportCSV()">
            <i class="bi bi-file-earmark-excel"></i> Export
        </button>
    </div>
</div>



{{-- ================= SUMMARY CARDS ================= --}}
<div class="row g-4">

    @foreach([
        ['Service Hari Ini','12','primary','tools'],
        ['Omset Hari Ini','Rp 2.150.000','success','cash-stack'],
        ['Komisi Teknisi','Rp 430.000','warning','percent'],
        ['Hutang Supplier','Rp 3.200.000','danger','journal-text']
    ] as $card)

    <div class="col-md-3">
        <div class="card p-4 text-center">
            <i class="bi bi-{{ $card[3] }} fs-2 text-{{ $card[2] }}"></i>
            <h5 class="mt-2 fw-bold">{{ $card[1] }}</h5>
            <small class="text-muted">{{ $card[0] }}</small>
        </div>
    </div>

    @endforeach

</div>



{{-- ================= GRAFIK ================= --}}
<div class="card p-4 mt-4">
    <div class="d-flex justify-content-between mb-3">
        <h6 class="fw-bold">Grafik Omset Bulanan</h6>

        <select class="form-select form-select-sm" style="width:150px">
            <option>2026</option>
            <option>2025</option>
        </select>
    </div>

    <canvas id="salesChart" height="90"></canvas>
</div>



{{-- ================= SERVICE TERBARU ================= --}}
<div class="card p-4 mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h6 class="fw-bold">Service Terbaru</h6>
        <a href="{{ route('admin.services') }}" class="btn btn-primary btn-sm">
            Lihat Semua
        </a>
    </div>

    <div class="table-responsive">

        <table class="table table-sm align-middle" id="recentTable">

            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>User</th>
                    <th>Teknisi</th>
                    <th>Harga</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @foreach([
                    ['SRV-101','Budi','Andi',350000,'Proses'],
                    ['SRV-102','Sari','Rizky',200000,'Selesai'],
                    ['SRV-103','Doni','Andi',500000,'Proses'],
                ] as $s)

                <tr>
                    <td>{{ $s[0] }}</td>
                    <td>{{ $s[1] }}</td>
                    <td>{{ $s[2] }}</td>
                    <td>Rp {{ number_format($s[3],0,',','.') }}</td>
                    <td>
                        <span class="badge bg-{{ $s[4]=='Selesai' ? 'success' : 'warning text-dark' }}">
                            {{ $s[4] }}
                        </span>
                    </td>
                </tr>

                @endforeach

            </tbody>

        </table>

    </div>
</div>

@endsection



@push('scripts')
<script>

// ================= CHART =================
const ctx = document.getElementById('salesChart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Jan','Feb','Mar','Apr','Mei','Jun'],
        datasets: [{
            label: 'Omset (Juta)',
            data: [5, 9, 7, 12, 10, 15],
            borderWidth: 3,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true }
        }
    }
});


// ================= EXPORT CSV =================
function exportCSV() {
    let csv = [];
    let rows = document.querySelectorAll("#recentTable tr");

    rows.forEach(row => {
        let cols = row.querySelectorAll("td, th");
        let data = Array.from(cols).map(c => '"' + c.innerText + '"');
        csv.push(data.join(","));
    });

    let blob = new Blob([csv.join("\n")], { type: 'text/csv' });
    let link = document.createElement("a");

    link.href = URL.createObjectURL(blob);
    link.download = "dashboard-report.csv";
    link.click();
}

</script>
@endpush
