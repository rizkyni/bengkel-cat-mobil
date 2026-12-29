{{-- CRUD layanan admin: daftar, edit, dan hapus --}}

@extends('layouts.bengkel')
@section('title', 'CRUD Layanan - Admin')

@section('content')
<h2 class="h4 mb-3">Kelola Data Layanan Cat</h2>

<div class="card mb-4">
    <div class="card-header bg-white fw-bold">Tambah Layanan Baru</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.layanan.store') }}" class="row g-2">
            @csrf
            <div class="col-md-4">
                <input class="form-control" name="nama" placeholder="Nama layanan (misal: Cat Velg)" required>
            </div>
            <div class="col-md-3">
                <input class="form-control" type="number" name="harga" placeholder="Harga (Rp)" min="1000" required>
            </div>
            <div class="col-md-2">
                <input class="form-control" type="number" name="lama_hari" placeholder="Lama (hari)" min="1" required>
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary w-100">+ Tambah Layanan</button>
            </div>
            <div class="col-12">
                <input class="form-control" name="deskripsi" placeholder="Deskripsi singkat layanan (opsional)">
            </div>
        </form>
    </div>
</div>

<div class="table-responsive bg-white rounded border p-3">
    <table class="table table-bordered align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Nama Layanan</th>
                <th>Harga</th>
                <th>Lama Hari</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($layanan as $l)
                <tr>
                    <td>{{ $l->id }}</td>
                    <td class="fw-semibold">{{ $l->nama }}</td>
                    <td>Rp {{ number_format($l->harga, 0, ',', '.') }}</td>
                    <td>{{ $l->lama_hari }} hari</td>
                    <td>{{ $l->deskripsi ?? '-' }}</td>
                    <td class="d-flex gap-1">
                        <a href="{{ route('admin.layanan.edit', $l->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.layanan.destroy', $l->id) }}" class="form-hapus" data-nama="{{ $l->nama }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Belum ada data layanan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
    // konfirmasi hapus memakai SweetAlert2
    document.querySelectorAll('.form-hapus').forEach(form => {
        form.addEventListener('submit', async e => {
            e.preventDefault();
            const hasil = await Swal.fire({
                title: 'Hapus layanan ini?',
                text: form.dataset.nama,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Tidak',
                confirmButtonColor: '#dc3545'
            });
            if (hasil.isConfirmed) form.submit();
        });
    });
</script>
@endpush