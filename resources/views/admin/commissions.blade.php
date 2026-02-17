@extends('admin.layout')

@section('content')

<div class="card p-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Komisi Teknisi</h5>

        <button onclick="window.print()" class="btn btn-secondary btn-sm">
            <i class="bi bi-printer"></i> Print
        </button>
    </div>


    {{-- SUMMARY --}}
    <div class="row mb-4 g-3">

        <div class="col-md-3">
            <div class="card p-3 text-center">
                <small>Total Komisi Bulan Ini</small>
                <h5 class="fw-bold text-success">Rp 2.450.000</h5>
            </div>
        </div>

    </div>


    {{-- TABLE --}}
    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Kode Service</th>
                    <th>Teknisi</th>
                    <th>Harga Service</th>
                    <th>% Komisi</th>
                    <th>Komisi</th>
                </tr>
            </thead>

            <tbody>

                @foreach([
                    ['date'=>'11 Feb','code'=>'SRV-001','tech'=>'Andi','price'=>350000],
                    ['date'=>'11 Feb','code'=>'SRV-002','tech'=>'Rizky','price'=>200000],
                ] as $c)

                @php
                    $percent = 20; // 20%
                    $komisi = $c['price'] * $percent / 100;
                @endphp

                <tr>
                    <td>{{ $c['date'] }}</td>
                    <td>{{ $c['code'] }}</td>
                    <td class="fw-semibold">{{ $c['tech'] }}</td>
                    <td>Rp {{ number_format($c['price'],0,',','.') }}</td>
                    <td>{{ $percent }}%</td>
                    <td class="text-success fw-bold">
                        Rp {{ number_format($komisi,0,',','.') }}
                    </td>
                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection
