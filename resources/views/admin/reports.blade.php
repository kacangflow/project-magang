@extends('admin.layout')

@section('content')

<div class="card p-4">

{{-- HEADER --}}
<div class="d-flex justify-content-between align-items-center mb-4">

    <h5 class="fw-bold mb-0">Laporan Service</h5>

    <div class="d-flex gap-2">
        <select class="form-select form-select-sm" style="width:160px">
            <option>Harian</option>
            <option selected>Bulanan</option>
            <option>Tahunan</option>
        </select>

        <button onclick="window.print()" class="btn btn-secondary btn-sm">
            <i class="bi bi-printer"></i> Print
        </button>
    </div>

</div>




    {{-- SUMMARY CARDS --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card text-center p-3">
                <small>Total Service</small>
                <h4 class="fw-bold text-primary">120</h4>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center p-3">
                <small>Total Pendapatan</small>
                <h4 class="fw-bold text-success">Rp 45.000.000</h4>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center p-3">
                <small>Teknisi Terbaik</small>
                <h4 class="fw-bold text-warning">Andi</h4>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center p-3">
                <small>Rata-rata / Hari</small>
                <h4 class="fw-bold text-danger">Rp 1.500.000</h4>
            </div>
        </div>

    </div>



    {{-- TABLE DETAIL TRANSAKSI --}}
    <h6 class="fw-bold mb-3">Detail Transaksi</h6>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Kode</th>
                    <th>User</th>
                    <th>Teknisi</th>
                    <th>Kerusakan</th>
                    <th>Harga</th>
                </tr>
            </thead>

            <tbody>

                @foreach([
                    [
                        'date'=>'11 Feb',
                        'code'=>'SRV-001',
                        'user'=>'Budi',
                        'tech'=>'Andi',
                        'problem'=>'LCD',
                        'price'=>350000
                    ],
                    [
                        'date'=>'11 Feb',
                        'code'=>'SRV-002',
                        'user'=>'Sari',
                        'tech'=>'Rizky',
                        'problem'=>'Baterai',
                        'price'=>200000
                    ]
                ] as $r)

                <tr>
                    <td>{{ $r['date'] }}</td>
                    <td class="fw-semibold">{{ $r['code'] }}</td>
                    <td>{{ $r['user'] }}</td>
                    <td>
                        <span class="badge bg-info">
                            {{ $r['tech'] }}
                        </span>
                    </td>
                    <td>{{ $r['problem'] }}</td>
                    <td class="text-danger fw-bold">
                        Rp {{ number_format($r['price'],0,',','.') }}
                    </td>
                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection
