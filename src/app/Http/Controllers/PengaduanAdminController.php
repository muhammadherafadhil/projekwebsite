<?php
namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Tanggapan;
use Illuminate\Http\Request;

class PengaduanAdminController extends Controller {
    public function index(Request $request) {
        $q = Pengaduan::with('kategori')->latest();
        if ($request->filled('status')) $q->where('status', $request->status);
        if ($request->filled('search')) {
            $s = $request->search;
            $q->where(fn($x) => $x->where('judul','like',"%$s%")
                                  ->orWhere('kode_tiket','like',"%$s%"));
        }
        return view('admin.pengaduan.index', [
            'pengaduans' => $q->paginate(10)->withQueryString()
        ]);
    }

    public function show(Pengaduan $pengaduan) {
        $pengaduan->load(['kategori','tanggapans.user']);
        return view('admin.pengaduan.show', compact('pengaduan'));
    }

    public function verifikasi(Pengaduan $pengaduan) {
        $pengaduan->update(['status' => 'diverifikasi']);
        return back()->with('success', 'Pengaduan diverifikasi.');
    }

    public function tolak(Request $request, Pengaduan $pengaduan) {
        $data = $request->validate(['alasan_penolakan' => 'required|string|min:5']);
        $pengaduan->update([
            'status' => 'ditolak',
            'alasan_penolakan' => $data['alasan_penolakan'],
        ]);
        return back()->with('success', 'Pengaduan ditolak.');
    }

    public function updateStatus(Request $request, Pengaduan $pengaduan) {
        $data = $request->validate([
            'status' => 'required|in:dikirim,diverifikasi,diproses,selesai,ditolak'
        ]);
        $pengaduan->update($data);
        return back()->with('success', 'Status diperbarui.');
    }

    public function tanggapi(Request $request, Pengaduan $pengaduan) {
        $data = $request->validate(['isi' => 'required|string|min:3']);
        Tanggapan::create([
            'pengaduan_id' => $pengaduan->id,
            'user_id'      => auth()->id(),
            'isi'          => $data['isi'],
        ]);
        if ($pengaduan->status === 'diverifikasi') {
            $pengaduan->update(['status' => 'diproses']);
        }
        return back()->with('success', 'Tanggapan dikirim.');
    }
}