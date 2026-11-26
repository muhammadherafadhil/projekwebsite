<?php
namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Kategori;

class HomeController extends Controller {
    public function index() {
        return view('home', [
            'total'      => Pengaduan::count(),
            'selesai'    => Pengaduan::where('status','selesai')->count(),
            'diproses'   => Pengaduan::whereIn('status',['diproses','diverifikasi'])->count(),
            'kategoris'  => Kategori::all(),
        ]);
    }
}