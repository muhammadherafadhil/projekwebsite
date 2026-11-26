<?php
namespace App\Http\Controllers;

use App\Models\Pengaduan;

class DashboardController extends Controller {
    public function index() {
        return view('dashboard.index', [
            'total'      => Pengaduan::count(),
            'dikirim'    => Pengaduan::where('status','dikirim')->count(),
            'diverifikasi'=>Pengaduan::where('status','diverifikasi')->count(),
            'diproses'   => Pengaduan::where('status','diproses')->count(),
            'selesai'    => Pengaduan::where('status','selesai')->count(),
            'ditolak'    => Pengaduan::where('status','ditolak')->count(),
            'terbaru'    => Pengaduan::with('kategori')->latest()->take(6)->get(),
        ]);
    }
}