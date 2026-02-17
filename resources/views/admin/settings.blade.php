@extends('admin.layout')

@section('content')

<div class="card p-4">

    {{-- ================= HEADER ================= --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Manajemen Staff (Teknisi & Kasir)</h5>

        <div class="d-flex gap-2">
            <input type="text"
                   id="searchStaff"
                   class="form-control form-control-sm"
                   placeholder="Cari nama..."
                   style="width:200px">

            <button type="button"
                    class="btn btn-primary btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#addModal">
                <i class="bi bi-plus-lg"></i> Tambah Staff
            </button>
        </div>
    </div>

    {{-- ================= SUCCESS MESSAGE ================= --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- ================= SUMMARY ================= --}}
    <div class="row mb-4 g-3">

        <div class="col-md-3">
            <div class="card p-3 text-center">
                <small>Total Staff</small>
                <h5 class="fw-bold text-primary">{{ $staff->count() }}</h5>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 text-center">
                <small>Teknisi</small>
                <h5 class="fw-bold text-success">
                    {{ $staff->where('role','teknisi')->count() }}
                </h5>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 text-center">
                <small>Kasir</small>
                <h5 class="fw-bold text-info">
                    {{ $staff->where('role','kasir')->count() }}
                </h5>
            </div>
        </div>

    </div>

    {{-- ================= TABLE ================= --}}
    <div class="table-responsive">
        <table class="table table-hover align-middle" id="staffTable">

            <thead class="table-light">
<tr>
    <th>Nama</th>
    <th>Role</th>
    <th>Email Login</th>
    <th>Level</th>
    <th>Komisi</th>
    <th>Status</th>
    <th width="160">Aksi</th>
</tr>
</thead>

<tbody>
@forelse($staff as $s)

<tr>
    <td class="fw-semibold">{{ $s->name }}</td>

    <td>
        <span class="badge {{ $s->role=='kasir' ? 'bg-primary':'bg-success' }}">
            {{ ucfirst($s->role) }}
        </span>
    </td>

    <td>{{ $s->admin->email ?? '-' }}</td>

    <td>{{ $s->level ?? '-' }}</td>

    <td>
        @if($s->role == 'kasir')
            -
        @elseif($s->commission_type == 'percent')
            {{ $s->commission_value }}%
        @else
            Rp {{ number_format($s->commission_value) }}
        @endif
    </td>

    {{-- STATUS --}}
    <td>
        <form method="POST" action="{{ route('staff.toggle',$s->id) }}">
            @csrf
            @method('PATCH')
            <button class="btn btn-sm {{ $s->status ? 'btn-success':'btn-secondary' }}">
                {{ $s->status ? 'Aktif':'Nonaktif' }}
            </button>
        </form>
    </td>

    {{-- AKSI --}}
    <td class="d-flex gap-1">

        {{-- EDIT --}}
        <button class="btn btn-warning btn-sm"
                data-bs-toggle="modal"
                data-bs-target="#editModal{{ $s->id }}">
            <i class="bi bi-pencil"></i>
        </button>

        {{-- DELETE --}}
        <form method="POST"
              action="{{ route('staff.delete',$s->id) }}"
              onsubmit="return confirm('Yakin hapus staff ini?')">
            @csrf
            @method('DELETE')

            <button class="btn btn-danger btn-sm">
                <i class="bi bi-trash"></i>
            </button>
        </form>
    </td>
</tr>


{{-- ================= MODAL EDIT (PER ROW) ================= --}}
<div class="modal fade" id="editModal{{ $s->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form method="POST" action="{{ route('staff.update',$s->id) }}">
            @csrf
            @method('PATCH')

                <div class="modal-header">
                    <h5 class="modal-title">Edit Staff</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label>Nama</label>
                        <input name="name" class="form-control" value="{{ $s->name }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Email Login</label>
                        <input name="email" class="form-control" value="{{ $s->admin->email ?? '' }}">
                    </div>

                    <div class="mb-3">
                        <label>Password Baru</label>
                        <input name="password" type="password" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Role</label>
                        <select name="role" class="form-select">
                            <option value="teknisi" {{ $s->role=='teknisi'?'selected':'' }}>Teknisi</option>
                            <option value="kasir" {{ $s->role=='kasir'?'selected':'' }}>Kasir</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Level</label>
                        <input name="level" class="form-control" value="{{ $s->level }}">
                    </div>

                    <div class="mb-3">
                        <label>Komisi</label>
                        <input name="commission_value" type="number" class="form-control" value="{{ $s->commission_value }}">
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">Update</button>
                </div>

            </form>

        </div>
    </div>
</div>


@empty
<tr>
    <td colspan="7" class="text-center text-muted">
        Belum ada data staff
    </td>
</tr>
@endforelse
</tbody>



    

        </table>
    </div>

</div>



{{-- ================= MODAL TAMBAH ================= --}}
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form method="POST" action="{{ route('staff.store') }}">
            @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Staff</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

<div class="modal-body">

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- NAMA --}}
    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input name="name"
               type="text"
               class="form-control"
               required>
    </div>

    {{-- 🔥 TAMBAHKAN DI SINI --}}
    <div class="mb-3">
        <label class="form-label">Email Login</label>
        <input name="email"
               type="email"
               class="form-control"
               placeholder="kasir@email.com">
    </div>

    <div class="mb-3">
        <label class="form-label">Password Login</label>
        <input name="password"
               type="password"
               class="form-control"
               placeholder="Minimal 6 karakter">
    </div>

    {{-- ROLE --}}
    <div class="mb-3">
        <label class="form-label">Role</label>
        <select name="role"
                id="roleSelect"
                class="form-select"
                required>
            <option value="teknisi">Teknisi</option>
            <option value="kasir">Kasir</option>
        </select>
    </div>

                    <div id="techFields">

                        <div class="mb-3">
                            <label class="form-label">Level</label>
                            <select name="level" class="form-select">
                                <option value="Baru">Baru</option>
                                <option value="Junior">Junior</option>
                                <option value="Senior">Senior</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tipe Komisi</label>
                            <select name="commission_type" class="form-select">
                                <option value="percent">Persen (%)</option>
                                <option value="flat">Flat (Rp)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nilai Komisi</label>
                            <input name="commission_value"
                                   type="number"
                                   class="form-control">
                        </div>

                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit"
                            class="btn btn-primary">
                        Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>



@push('scripts')
<script>

document.addEventListener('DOMContentLoaded', function () {

    // SEARCH
    const searchInput = document.getElementById('searchStaff');
    if (searchInput) {
        searchInput.addEventListener('keyup', function () {
            let value = this.value.toLowerCase();
            let rows = document.querySelectorAll("#staffTable tbody tr");

            rows.forEach(row => {
                row.style.display =
                    row.innerText.toLowerCase().includes(value)
                    ? ''
                    : 'none';
            });
        });
    }

    // ROLE CHANGE
    const roleSelect = document.getElementById('roleSelect');
    const techFields = document.getElementById('techFields');

    if (roleSelect && techFields) {
        roleSelect.addEventListener('change', function () {
            techFields.style.display =
                this.value === 'kasir' ? 'none' : 'block';
        });
    }

});

</script>
@endpush

@endsection
