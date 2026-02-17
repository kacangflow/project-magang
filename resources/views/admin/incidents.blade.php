@extends('admin.layout')
@section('content')

<div class="card p-4">

<h5 class="fw-bold mb-3">Data Insiden / Kerugian</h5>

<table class="table table-hover">

<thead class="table-light">
<tr>
<th>Tanggal</th>
<th>Service</th>
<th>Teknisi</th>
<th>Total Rugi</th>
<th>Tanggung Teknisi</th>
<th>Tanggung Owner</th>
<th>Status</th>
</tr>
</thead>

<tbody>

<tr>
<td>12 Feb</td>
<td>SRV-001</td>
<td>Andi</td>
<td class="text-danger">Rp 800.000</td>
<td class="text-warning">Rp 240.000</td>
<td class="text-primary">Rp 560.000</td>
<td><span class="badge bg-danger">Belum Bayar</span></td>
</tr>

</tbody>

</table>

</div>

@endsection
