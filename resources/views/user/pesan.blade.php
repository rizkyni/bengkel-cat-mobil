@extends('layouts.bengkel')
@section('title', 'Form Pemesanan Cat')

@section('content')
    <header class="user-head">
        <div>
            <span class="section-kicker">RESERVASI ONLINE</span>
            <h1>Jadwalkan pengecatan</h1>
            <p>Isi data kendaraan di bawah, estimasi biaya dan tanggal selesai langsung dihitung.</p>
        </div>
        <div class="head-meta">Jam antar: 08.00 – 15.00 WIB</div>
    </header>

    <form method="POST" action="{{ route('user.pesan.konfirmasi') }}" class="order-layout">
        @csrf
        <div class="panel row g-3 m-0">
            <div class="col-12">
                <div class="form-section-title">1. Paket Layanan &amp; Jadwal</div>
            </div>

            <div class="col-md-8">
                <label class="form-label" for="layanan_id">Layanan</label>
                <select class="form-select" name="layanan_id" id="layanan_id" required>
                    @foreach ($layanan as $l)
                        <option value="{{ $l->id }}" data-harga="{{ $l->harga }}" data-hari="{{ $l->lama_hari }}"
                            data-nama="{{ $l->nama }}"
                            data-panel="{{ stripos($l->nama, 'panel') !== false ? '1' : '0' }}"
                            @selected(old('layanan_id', $selectedLayanan) == $l->id)>
                            {{ $l->nama }} ({{ $l->lama_hari }} hari)
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label" for="jumlah">Jumlah panel</label>
                <input class="form-control" type="number" name="jumlah" id="jumlah" min="1" max="20"
                    value="{{ old('jumlah', 1) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label" for="tgl_masuk">Tanggal masuk bengkel</label>
                <input class="form-control" type="date" id="tgl_masuk" name="tgl_masuk" min="{{ date('Y-m-d') }}"
                    value="{{ old('tgl_masuk') }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label" for="jam_masuk">Jam antar mobil</label>
                <select class="form-select" id="jam_masuk" name="jam_masuk" required>
                    <option value="" disabled @selected(!old('jam_masuk'))>Pilih jam antar</option>
                    @foreach (\App\Bengkel\BengkelService::JAM as $jam)
                        <option value="{{ $jam }}" @selected(old('jam_masuk') === $jam)>{{ $jam }} WIB</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 mt-4">
                <div class="form-section-title">2. Identitas Pemesan &amp; Kendaraan</div>
            </div>

            <div class="col-md-6">
                <label class="form-label" for="nama">Nama pemesan</label>
                <input class="form-control" id="nama" name="nama" value="{{ old('nama', auth()->user()->name) }}"
                    required>
            </div>

            <div class="col-md-6">
                <label class="form-label" for="no_hp">No HP / WhatsApp</label>
                <input class="form-control" id="no_hp" name="no_hp" type="tel" placeholder="08xxxxxxxxxx"
                    value="{{ old('no_hp') }}" required>
            </div>

            <div class="col-md-5">
                <label class="form-label" for="plat_nomor">Plat nomor</label>
                <input class="form-control text-uppercase" id="plat_nomor" name="plat_nomor" placeholder="H 1234 AB"
                    value="{{ old('plat_nomor') }}" required>
            </div>

            <div class="col-md-7">
                <label class="form-label" for="warna">Warna cat</label>
                <input class="form-control mb-2" id="warna" name="warna" placeholder="Ketik atau pilih warna di bawah"
                    value="{{ old('warna') }}" required>
                <div class="d-flex flex-wrap gap-2">
                    @foreach (['Hitam Metalik' => '#1f2328', 'Putih Mutiara' => '#f5f5f0', 'Silver' => '#b8bfc4', 'Merah' => '#c62828', 'Biru' => '#1e5fae'] as $warna => $hex)
                        <button type="button" class="swatch" data-warna="{{ $warna }}"><i
                                style="background:{{ $hex }}"></i>{{ $warna }}</button>
                    @endforeach
                </div>
            </div>
        </div>

        <aside class="summary-card">
            <span class="summary-kicker">ESTIMASI ORDER</span>
            <h2>Ringkasan Pesanan</h2>
            <dl>
                <dt>Layanan</dt>
                <dd id="r-layanan">-</dd>
            </dl>
            <dl>
                <dt>Jumlah</dt>
                <dd id="r-jumlah">1x</dd>
            </dl>
            <dl>
                <dt>Perkiraan selesai</dt>
                <dd id="r-selesai">Pilih tanggal</dd>
            </dl>
            <div class="summary-total">
                <span>Total biaya</span>
                <strong id="r-total">-</strong>
            </div>
            <button class="btn btn-primary w-100 mt-4">Cek Slot &amp; Lanjutkan</button>
            <a class="btn-back" href="{{ route('user.layanan') }}">&larr; Kembali ke daftar layanan</a>
        </aside>
    </form>
@endsection

@push('scripts')
    <script>
        const pilih = document.getElementById('layanan_id');
        const jumlah = document.getElementById('jumlah');
        const tanggal = document.getElementById('tgl_masuk');
        const inputWarna = document.getElementById('warna');
        const swatches = document.querySelectorAll('.swatch');
        const isi = (id, teks) => document.getElementById(id).textContent = teks;

        function hitung() {
            const o = pilih.options[pilih.selectedIndex];
            if (!o) return;
            const panel = o.dataset.panel === '1';
            jumlah.readOnly = !panel;
            if (!panel) jumlah.value = 1;

            const qty = Number(jumlah.value) || 1;
            isi('r-layanan', o.dataset.nama);
            isi('r-jumlah', qty + 'x');
            isi('r-total', 'Rp ' + (o.dataset.harga * qty).toLocaleString('id-ID'));

            if (tanggal.value) {
                const selesai = new Date(tanggal.value + 'T00:00:00');
                selesai.setDate(selesai.getDate() + Number(o.dataset.hari));
                isi('r-selesai', selesai.toLocaleDateString('id-ID', {
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                }));
            } else {
                isi('r-selesai', 'Pilih tanggal');
            }
        }

        [pilih, jumlah, tanggal].forEach(el => el.addEventListener('input', hitung));

        swatches.forEach(b => {
            if (inputWarna.value === b.dataset.warna) b.classList.add('active');
            b.addEventListener('click', () => {
                inputWarna.value = b.dataset.warna;
                swatches.forEach(s => s.classList.remove('active'));
                b.classList.add('active');
            });
        });

        hitung();
    </script>
@endpush
