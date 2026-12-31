{{-- CRUD layanan admin: tambah, daftar, edit, dan hapus --}}
@extends('layouts.bengkel')
@section('title', 'Kelola Layanan - Admin')

@section('content')
    <header class="page-head">
        <span class="section-kicker">MASTER DATA</span>
        <h1>Kelola Layanan Cat</h1>
        <p>Atur daftar paket pengecatan, tarif, dan estimasi lama pengerjaan.</p>
    </header>

    <div class="panel mb-4">
        <div class="panel-head">
            <h2>Tambah Layanan Baru</h2>
        </div>

        <form method="POST" action="{{ route('admin.layanan.store') }}" class="row g-3">
            @csrf
            <div class="col-md-5">
                <label class="form-label" for="nama">Nama layanan</label>
                <input class="form-control" id="nama" name="nama" placeholder="Contoh: Cat Velg (4 Roda)" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="harga">Harga (Rp)</label>
                <input class="form-control" id="harga" type="number" name="harga" placeholder="750000" min="1000"
                    required>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="lama_hari">Estimasi (hari)</label>
                <input class="form-control" id="lama_hari" type="number" name="lama_hari" placeholder="2" min="1"
                    max="60" required>
            </div>
            <div class="col-md-9">
                <label class="form-label" for="deskripsi">Deskripsi singkat (opsional)</label>
                <input class="form-control" id="deskripsi" name="deskripsi" placeholder="Keterangan cakupan pengerjaan">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button class="btn btn-primary w-100">Tambah Layanan</button>
            </div>
        </form>
    </div>

    <div class="panel">
        <div class="panel-head">
            <h2>Daftar Layanan Tersedia</h2>
            <span class="text-muted small">{{ count($layanan) }} paket aktif</span>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Layanan</th>
                        <th>Tarif</th>
                        <th>Durasi</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($layanan as $l)
                        <tr>
                            <td class="text-muted">#{{ $l->id }}</td>
                            <td class="fw-bold">{{ $l->nama }}</td>
                            <td class="fw-semibold">Rp {{ number_format($l->harga, 0, ',', '.') }}</td>
                            <td>{{ $l->lama_hari }} hari</td>
                            <td class="text-muted">{{ $l->deskripsi ?? '-' }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.layanan.edit', $l->id) }}" class="btn btn-sand btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.layanan.destroy', $l->id) }}"
                                        class="form-hapus" data-nama="{{ $l->nama }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada data layanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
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
                    confirmButtonColor: '#F54F1B'
                });
                if (hasil.isConfirmed) form.submit();
            });
        });
    </script>
@endpush
