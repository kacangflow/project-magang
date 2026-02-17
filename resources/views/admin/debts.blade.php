@extends('admin.layout')

@section('content')

<div class="card p-4">

    <h5 class="fw-bold mb-3">Tagihan Supplier / Hutang</h5>

    <table class="table table-hover">

        <thead class="table-light">
            <tr>
                <th>Tanggal</th>
                <th>Supplier</th>
                <th>Total</th>
                <th>Jatuh Tempo</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>12 Feb</td>
                <td>PT Sumber Jaya</td>
                <td class="fw-bold text-danger">Rp 2.500.000</td>
                <td>20 Feb</td>
                <td><span class="badge bg-warning text-dark">Belum Bayar</span></td>
                <td>
                    <button class="btn btn-success btn-sm">Bayar</button>
                </td>
            </tr>
        </tbody>

    </table>

</div>

@endsection
