<?php
namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengaduanPublicController extends Controller {
    public function create() {
        return view('pengaduan.create', ['kategoris' => Kategori::all()]);
    }

    public function store(Request $request) {
        $data = $request->validate([
            'judul'       => 'required|string|max:150',
            'isi'         => 'required|string|min:20',
            'kategori_id' => 'required|exists:kategoris,id',
            'lokasi'      => 'nullable|string|max:150',
            'nama_pelapor'=> 'nullable|string|max:80',
            'is_anonim'   => 'nullable|boolean',
            'foto_bukti'  => 'nullable|image|max:4096',
        ]);

        $isAnonim = $request->boolean('is_anonim');
        // Nama disamarkan: jika anonim/nama kosong → pakai "Mahasiswa-X"
        $namaTampil = $isAnonim || empty($data['nama_pelapor'])
            ? 'Mahasiswa-' . random_int(1, 999)
            : $data['nama_pelapor'];

        $fotoPath = null;
        if ($request->hasFile('foto_bukti')) {
            $fotoPath = $request->file('foto_bukti')->store('bukti', 'public');
        }

        $pengaduan = Pengaduan::create([
            'kode_tiket'    => Pengaduan::generateKode(),
            'nama_pelapor'  => $namaTampil,
            'is_anonim'     => $isAnonim,
            'kategori_id'   => $data['kategori_id'],
            'judul'         => $data['judul'],
            'isi'           => $data['isi'],
            'lokasi'        => $data['lokasi'] ?? null,
            'foto_bukti'    => $fotoPath,
            'status'        => 'dikirim',
        ]);

        return redirect()->route('pengaduan.public.sukses', $pengaduan->kode_tiket);
    }

    public function sukses($kode) {
        $pengaduan = Pengaduan::where('kode_tiket', $kode)->firstOrFail();
        return view('pengaduan.sukses', compact('pengaduan'));
    }

    public function detail($kode) {
        $pengaduan = Pengaduan::where('kode_tiket', $kode)
            ->with(['kategori','tanggapans.user'])
            ->firstOrFail();
        return view('pengaduan.detail', compact('pengaduan'));
    }

    public function lacakForm() { return view('pengaduan.lacak'); }

    public function lacak(Request $request) {
        $kode = $request->validate(['kode' => 'required|string'])['kode'];
        return redirect()->route('pengaduan.public.detail', $kode);
    }
}