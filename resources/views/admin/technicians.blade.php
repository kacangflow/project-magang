@extends('admin.layout')
@section('content')

<div class="card p-4">

    {{-- ================= HEADER ================= --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Data Teknisi</h5>

        <button class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Tambah Teknisi
        </button>
    </div>


    {{-- ================= SUMMARY ================= --}}
    <div class="row mb-4 g-3">

        <div class="col-md-3">
            <div class="card p-3 text-center">
                <small>Total Teknisi</small>
                <h5 class="fw-bold text-primary">3</h5>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 text-center">
                <small>Aktif</small>
                <h5 class="fw-bold text-success">2</h5>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 text-center">
                <small>Total Service Bulan Ini</small>
                <h5 class="fw-bold text-warning">25</h5>
            </div>
        </div>

    </div>


    {{-- ================= TABLE ================= --}}
    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>Nama</th>
                    <th>Keahlian</th>
                    <th>No HP</th>
                    <th>Level</th>
                    <th>Komisi</th>
                    <th>Status</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @foreach([
                    [
                        'name'=>'Andi',
                        'skill'=>'iPhone Repair',
                        'phone'=>'0823123456',
                        'level'=>'Senior',
                        'komisi'=>'30%',
                        'status'=>'Aktif'
                    ],
                    [
                        'name'=>'Rizky',
                        'skill'=>'Android Repair',
                        'phone'=>'0823988888',
                        'level'=>'Junior',
                        'komisi'=>'15%',
                        'status'=>'Cuti'
                    ],
                ] as $t)

                <tr>
                    <td class="fw-semibold">{{ $t['name'] }}</td>
                    <td>{{ $t['skill'] }}</td>
                    <td>{{ $t['phone'] }}</td>
                    <td>{{ $t['level'] }}</td>
                    <td><span class="badge bg-info">{{ $t['komisi'] }}</span></td>

                    <td>
                        @if($t['status']=='Aktif')
                            <span class="badge bg-success">Aktif</span>
                        @elseif($t['status']=='Cuti')
                            <span class="badge bg-warning text-dark">Cuti</span>
                        @else
                            <span class="badge bg-secondary">Nonaktif</span>
                        @endif
                    </td>

                    <td class="d-flex gap-2">
                        <button class="btn btn-info btn-sm">
                            <i class="bi bi-eye"></i>
                        </button>

                        <button class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </button>

                        <button class="btn btn-danger btn-sm">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection
