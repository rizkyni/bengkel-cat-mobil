<?php

namespace App\Http\Controllers;

use App\Bengkel\BengkelService;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BengkelController extends Controller
{
    private function service(): BengkelService
    {
        return new BengkelService(storage_path('app/bengkel_data.json'));
    }

    // halaman depan sebelum login
    public function home(): View
    {
        return view('home', [
            'layanan' => $this->service()->getLayanan(),
        ]);
    }

    public function layanan(): View
    {
        return view('user.layanan', [
            'layanan' => $this->service()->getLayanan(),
        ]);
    }

    public function formPesan(Request $request): View
    {
        return view('user.pesan', [
            'layanan' => $this->service()->getLayanan(),
            'selectedLayanan' => $request->query('layanan_id'),
        ]);
    }

    // langkah 1: validasi form, simpan sementara di session
    public function konfirmasi(Request $request): RedirectResponse
    {
        $input = $request->validate([
            'nama' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'plat_nomor' => 'required|string|max:15',
            'warna' => 'required|string|max:30',
            'layanan_id' => 'required|integer|exists:layanans,id',
            'jumlah' => 'required|integer|min:1|max:20',
            'tgl_masuk' => 'required|date_format:Y-m-d|after_or_equal:today',
            'jam_masuk' => 'required|in:' . implode(',', BengkelService::JAM),
        ]);

        $rincian = $this->service()->rincian($input);

        if (! $this->service()->cekSlot($input['tgl_masuk'], $rincian['selesai'])) {
            return back()->withInput()->with('pesan', 'Maaf, bengkel penuh pada tanggal tersebut.');
        }

        session(['reservasi' => $input]);

        return redirect()->route('user.pesan.cek');
    }

    // langkah 2: tampilkan halaman konfirmasi
    public function cekPesanan(): View|RedirectResponse
    {
        $data = session('reservasi');

        if (! $data) {
            return redirect()->route('user.pesan');
        }

        return view('user.konfirmasi', ['data' => $data] + $this->service()->rincian($data));
    }

    // kembali ke form dengan isian sebelumnya
    public function ubahPesanan(): RedirectResponse
    {
        return redirect()->route('user.pesan')->withInput(session('reservasi', []));
    }

    // langkah 3: simpan order setelah dikonfirmasi
    public function storeOrder(): RedirectResponse
    {
        // pull menghapus session supaya order tidak tersimpan dua kali
        $input = session()->pull('reservasi');

        if (! $input) {
            return redirect()->route('user.pesan');
        }

        $order = $this->service()->buatOrder($input, Auth::id());

        if (! $order) {
            return redirect()->route('user.pesan')->withInput($input)
                ->with('pesan', 'Maaf, bengkel penuh pada tanggal tersebut.');
        }

        return redirect()->route('user.pesan.berhasil', $order->id);
    }

    // langkah 4: tiket reservasi
    public function berhasil(int $id): View
    {
        $order = $this->service()->cariOrder($id);
        abort_if(! $order || $order->user_id !== Auth::id(), 404);

        return view('user.berhasil', ['o' => $order]);
    }

    // daftar order khusus user yang sedang login
    public function riwayat(): View
    {
        return view('user.riwayat', [
            'orders' => $this->service()->getOrders(Auth::id()),
        ]);
    }

    public function batalOrder(int $id): RedirectResponse
    {
        $ok = $this->service()->batalkanOrder($id, Auth::id());

        return redirect()->route('user.riwayat')
            ->with('pesan', $ok ? 'Order berhasil dibatalkan.' : 'Order tidak dapat dibatalkan.');
    }

    // generate PDF nota transaksi
    public function nota(int $id)
    {
        $order = $this->service()->cariOrder($id);
        abort_if(! $order, 404);

        /** @var User|null $user */
        $user = Auth::user();

        // batasi akses nota hanya untuk pemilik order atau admin
        if (! $user?->isAdmin() && $order->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke nota ini.');
        }

        return Pdf::loadView('nota', ['o' => $order])->stream("nota-{$order->id}.pdf");
    }
}
