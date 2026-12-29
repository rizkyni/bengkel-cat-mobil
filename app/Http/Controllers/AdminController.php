<?php

namespace App\Http\Controllers;

use App\Bengkel\BengkelService;
use App\Models\Layanan;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminController extends Controller
{
    // pastikan yang akses punya role admin
    private function cekAdmin(): void
    {
        /** @var User|null $user */
        $user = Auth::user();

        abort_unless(Auth::check() && $user?->isAdmin(), 403, 'Halaman ini khusus Admin Bengkel.');
    }

    private function service(): BengkelService
    {
        return new BengkelService(storage_path('app/bengkel_data.json'));
    }

    // ringkasan statistik & semua order masuk
    public function dashboard(): View
    {
        $this->cekAdmin();

        $hariIni = Carbon::today()->format('Y-m-d');

        // cek jumlah slot yang terpakai hari ini
        $slotTerpakai = Order::where('status', '!=', 'batal')
            ->where('tgl_masuk', '<=', $hariIni)
            ->where('tgl_selesai', '>', $hariIni)
            ->count();

        return view('admin.dashboard', [
            'orders' => $this->service()->getOrders(),
            'totalLayanan' => Layanan::count(),
            'totalOrder' => Order::count(),
            'orderProses' => Order::where('status', 'proses')->count(),
            'slotTerpakai' => $slotTerpakai,
            'kapasitas' => BengkelService::KAPASITAS,
        ]);
    }

    public function ubahStatusOrder(Request $request, int $id): RedirectResponse
    {
        $this->cekAdmin();

        $data = $request->validate([
            'status' => 'required|in:proses,selesai,batal',
        ]);

        $ok = $this->service()->ubahStatusOrder($id, $data['status']);

        return redirect()->route('admin.dashboard')
            ->with('pesan', $ok
                ? "Status order #{$id} diperbarui menjadi {$data['status']}."
                : 'Gagal, slot bengkel penuh atau order tidak ditemukan.');
    }

    // --- CRUD Layanan ---

    public function layananIndex(): View
    {
        $this->cekAdmin();

        return view('admin.layanan', [
            'layanan' => Layanan::orderBy('id')->get(),
        ]);
    }

    // halaman form tambah layanan
    public function layananCreate(): View
    {
        $this->cekAdmin();

        return view('admin.layanan_create');
    }

    public function layananStore(Request $request): RedirectResponse
    {
        $this->cekAdmin();

        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'harga' => 'required|integer|min:1000',
            'lama_hari' => 'required|integer|min:1|max:60',
            'deskripsi' => 'nullable|string|max:500',
        ]);

        Layanan::create($data);

        return redirect()->route('admin.layanan.index')
            ->with('pesan', 'Layanan baru berhasil ditambahkan.');
    }

    public function layananEdit(int $id): View
    {
        $this->cekAdmin();

        return view('admin.layanan_edit', [
            'item' => Layanan::findOrFail($id),
        ]);
    }

    public function layananUpdate(Request $request, int $id): RedirectResponse
    {
        $this->cekAdmin();

        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'harga' => 'required|integer|min:1000',
            'lama_hari' => 'required|integer|min:1|max:60',
            'deskripsi' => 'nullable|string|max:500',
        ]);

        Layanan::findOrFail($id)->update($data);

        return redirect()->route('admin.layanan.index')
            ->with('pesan', 'Data layanan berhasil diperbarui.');
    }

    public function layananDestroy(int $id): RedirectResponse
    {
        $this->cekAdmin();

        $layanan = Layanan::findOrFail($id);

        // cegah riwayat order ikut terhapus
        if ($layanan->orders()->exists()) {
            return redirect()->route('admin.layanan.index')
                ->with('pesan', 'Layanan sudah dipakai order, tidak bisa dihapus.');
        }

        $layanan->delete();

        return redirect()->route('admin.layanan.index')
            ->with('pesan', 'Layanan berhasil dihapus.');
    }
}
