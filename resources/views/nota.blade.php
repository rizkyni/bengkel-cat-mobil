{{-- Template nota PDF (DomPDF) --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Nota Order #{{ str_pad($o->id, 4, '0', STR_PAD_LEFT) }}</title>
    <style>
        {!! file_get_contents(public_path('css/nota.css')) !!}
    </style>
</head>

<body>

    <!-- Kop Bengkel & Nomor Nota -->
    <table class="header-table">
        <tr>
            <td style="width: 60%; vertical-align: top;">
                <p class="brand-title">BengkelCat</p>
                <p class="brand-sub">Layanan Pengecatan &amp; Perbaikan Bodi Kendaraan</p>
                <p class="brand-sub">Buka Setiap Hari &bull; Jadwal Antar: 08:00 - 15:00 WIB</p>
            </td>
            <td style="width: 40%; vertical-align: top; text-align: right;">
                <p class="doc-title">NOTA PEMESANAN</p>
                <p class="doc-meta">No. Order: <strong>#{{ str_pad($o->id, 4, '0', STR_PAD_LEFT) }}</strong></p>
                <p class="doc-meta">Tanggal Cetak: {{ now()->format('d M Y') }}</p>
                <span class="badge badge-{{ $o->status }}">{{ strtoupper($o->status) }}</span>
            </td>
        </tr>
    </table>

    <!-- Informasi Pelanggan & Jadwal -->
    <table class="info-box">
        <tr>
            <td class="col-half">
                <p class="section-label">Data Pelanggan &amp; Kendaraan</p>
                <table class="detail-table">
                    <tr>
                        <td class="detail-label">Nama</td>
                        <td class="detail-val">: {{ $o->nama }}</td>
                    </tr>
                    <tr>
                        <td class="detail-label">No. HP / WA</td>
                        <td class="detail-val">: {{ $o->no_hp }}</td>
                    </tr>
                    <tr>
                        <td class="detail-label">Plat Nomor</td>
                        <td class="detail-val">: {{ strtoupper($o->plat_nomor) }}</td>
                    </tr>
                    <tr>
                        <td class="detail-label">Warna Cat</td>
                        <td class="detail-val">: {{ $o->warna }}</td>
                    </tr>
                </table>
            </td>
            <td style="width: 4%;"></td>
            <td class="col-half">
                <p class="section-label">Jadwal Pengerjaan</p>
                <table class="detail-table">
                    <tr>
                        <td class="detail-label">Tanggal Masuk</td>
                        <td class="detail-val">: {{ \Carbon\Carbon::parse($o->tgl_masuk)->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <td class="detail-label">Jam Antar</td>
                        <td class="detail-val">: {{ $o->jam_masuk ?? '-' }} WIB</td>
                    </tr>
                    <tr>
                        <td class="detail-label">Est. Selesai</td>
                        <td class="detail-val">: {{ \Carbon\Carbon::parse($o->tgl_selesai)->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <td class="detail-label">Durasi</td>
                        <td class="detail-val">: {{ $o->layanan->lama_hari ?? '-' }} Hari Kerja</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Rincian Layanan -->
    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 6%;" class="text-center">No</th>
                <th style="width: 46%;">Deskripsi Layanan</th>
                <th style="width: 12%;" class="text-center">Jumlah</th>
                <th style="width: 18%;" class="text-right">Harga Satuan</th>
                <th style="width: 18%;" class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @php
                $hargaSatuan = $o->layanan->harga ?? $o->total_harga / max($o->jumlah, 1);
            @endphp
            <tr>
                <td class="text-center">1</td>
                <td>
                    <strong>{{ $o->layanan->nama ?? 'Layanan Pengecatan' }}</strong><br>
                    <span style="font-size: 9.5px; color: #6b7280;">
                        Pilihan Warna: {{ $o->warna }} &bull; Plat: {{ strtoupper($o->plat_nomor) }}
                    </span>
                </td>
                <td class="text-center">{{ $o->jumlah }}</td>
                <td class="text-right">Rp {{ number_format($hargaSatuan, 0, ',', '.') }}</td>
                <td class="text-right"><strong>Rp {{ number_format($o->total_harga, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>

    <!-- Ringkasan Total -->
    <table class="total-table">
        <tr>
            <td>
                <table class="total-box">
                    <tr>
                        <td style="color: #6b7280;">Subtotal</td>
                        <td class="text-right">Rp {{ number_format($o->total_harga, 0, ',', '.') }}</td>
                    </tr>
                    <tr class="grand-total">
                        <td>TOTAL BAYAR</td>
                        <td class="text-right">Rp {{ number_format($o->total_harga, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Catatan -->
    <div class="notes">
        <strong>Catatan:</strong><br>
        1. Harap membawa kendaraan ke bengkel sesuai tanggal dan jam antar yang tertera pada nota.<br>
        2. Simpan nota ini sebagai bukti sah transaksi dan pengambilan kendaraan setelah pengecatan selesai.
    </div>

    <!-- Kolom Tanda Tangan -->
    <table class="sign-table">
        <tr>
            <td>
                Pelanggan,
                <div class="sign-space"></div>
                <div class="sign-line">{{ $o->nama }}</div>
            </td>
            <td>
                Petugas BengkelCat,
                <div class="sign-space"></div>
                <div class="sign-line">Admin Bengkel</div>
            </td>
        </tr>
    </table>

    <div class="footer-bar">
        Dokumen ini dicetak secara otomatis oleh sistem BengkelCat &bull; Terima kasih atas kepercayaan Anda.
    </div>

</body>

</html>
