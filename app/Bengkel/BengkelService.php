<?php

namespace App\Bengkel;

use App\Models\Layanan;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

class BengkelService
{
    // batas maksimal mobil yang bisa dikerjakan per hari
    public const KAPASITAS = 3;

    // pilihan jam antar mobil
    public const JAM = ['08:00', '10:00', '13:00', '15:00'];

    public function __construct(private string $file) {}

    public function getLayanan(): Collection
    {
        return Layanan::orderBy('id')->get();
    }

    // ambil semua order, atau filter per user jika $userId diisi
    public function getOrders(?int $userId = null): Collection
    {
        $query = Order::with('layanan')->orderByDesc('id');

        if ($userId !== null) {
            $query->where('user_id', $userId);
        }

        return $query->get();
    }

    public function cariOrder(int $id): ?Order
    {
        return Order::with('layanan')->find($id);
    }

    // cek ketersediaan slot dari tgl masuk sampai H-1 selesai
    public function cekSlot(string $masuk, string $selesai): bool
    {
        $hari = Carbon::parse($masuk);

        // tgl selesai tidak dihitung karena mobil dianggap sudah diambil
        while ($hari->format('Y-m-d') < $selesai) {
            $tgl = $hari->format('Y-m-d');

            // hitung mobil yang masih aktif di tanggal tersebut
            $terisi = Order::where('status', '!=', 'batal')
                ->where('tgl_masuk', '<=', $tgl)
                ->where('tgl_selesai', '>', $tgl)
                ->count();

            if ($terisi >= self::KAPASITAS) {
                return false;
            }

            $hari->addDay();
        }

        return true;
    }

    // hitung rincian untuk halaman konfirmasi (belum disimpan)
    public function rincian(array $input): array
    {
        $layanan = Layanan::findOrFail((int) $input['layanan_id']);
        $isPerPanel = $layanan->id === 1 || stripos($layanan->nama, 'panel') !== false;
        $jumlah = $isPerPanel ? (int) $input['jumlah'] : 1;

        return [
            'layanan' => $layanan,
            'jumlah' => $jumlah,
            'total' => $layanan->harga * $jumlah,
            'selesai' => Carbon::parse($input['tgl_masuk'])->addDays($layanan->lama_hari)->format('Y-m-d'),
        ];
    }

    // proses simpan order baru ke database + sync ke JSON
    public function buatOrder(array $input, ?int $userId = null): ?Order
    {
        $layanan = Layanan::find((int) $input['layanan_id']);
        if (! $layanan) {
            return null;
        }

        // jumlah > 1 hanya berlaku untuk layanan per panel
        $isPerPanel = $layanan->id === 1 || stripos($layanan->nama, 'panel') !== false;
        $jumlah = $isPerPanel ? (int) ($input['jumlah'] ?? 1) : 1;

        // hitung estimasi tanggal selesai
        $selesai = Carbon::parse($input['tgl_masuk'])
            ->addDays($layanan->lama_hari)
            ->format('Y-m-d');

        if (! $this->cekSlot($input['tgl_masuk'], $selesai)) {
            return null;
        }

        $order = Order::create([
            'user_id' => $userId,
            'layanan_id' => $layanan->id,
            'nama' => $input['nama'],
            'no_hp' => $input['no_hp'],
            'plat_nomor' => strtoupper($input['plat_nomor']),
            'warna' => $input['warna'],
            'jumlah' => $jumlah,
            'total_harga' => $layanan->harga * $jumlah,
            'tgl_masuk' => $input['tgl_masuk'],
            'jam_masuk' => $input['jam_masuk'],
            'tgl_selesai' => $selesai,
            'status' => 'proses',
        ]);

        $this->sinkronJson();

        return $order;
    }

    // batalkan order supaya slot di tanggal itu kosong lagi
    public function batalkanOrder(int $id, ?int $userId = null): bool
    {
        // user hanya boleh membatalkan order yang masih diproses
        $query = Order::where('id', $id)->where('status', 'proses');

        if ($userId !== null) {
            $query->where('user_id', $userId);
        }

        $order = $query->first();
        if (! $order) {
            return false;
        }

        $order->update(['status' => 'batal']);
        $this->sinkronJson();

        return true;
    }

    public function ubahStatusOrder(int $id, string $status): bool
    {
        $order = Order::find($id);
        if (! $order) {
            return false;
        }

        // order batal yang diaktifkan lagi harus melewati cek slot
        if (
            $order->status === 'batal' && $status !== 'batal'
            && ! $this->cekSlot($order->tgl_masuk, $order->tgl_selesai)
        ) {
            return false;
        }

        $order->update(['status' => $status]);
        $this->sinkronJson();

        return true;
    }

    // simpan cadangan data order ke file JSON sesuai flowchart
    private function sinkronJson(): void
    {
        $arrayOrders = Order::with('layanan')->orderBy('id')->get()->toArray();
        file_put_contents($this->file, json_encode($arrayOrders, JSON_PRETTY_PRINT), LOCK_EX);
    }
}
