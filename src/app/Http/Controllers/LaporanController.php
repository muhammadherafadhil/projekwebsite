<?php
namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;

class LaporanController extends Controller {
    public function index(Request $request) {
        $q = Pengaduan::with('kategori');
        if ($request->filled('dari'))  $q->whereDate('created_at','>=',$request->dari);
        if ($request->filled('sampai'))$q->whereDate('created_at','<=',$request->sampai);
        return view('admin.laporan', [
            'items' => $q->latest()->paginate(15)->withQueryString(),
        ]);
    }

    public function export(Request $request) {
        $items = Pengaduan::with('kategori')->latest()->get();
        $filename = 'laporan-pengaduan-' . now()->format('Ymd-His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];
        $callback = function () use ($items) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Kode Tiket','Judul','Kategori','Status','Tanggal']);
            foreach ($items as $p) {
                fputcsv($out, [
                    $p->kode_tiket, $p->judul, $p->kategori->nama,
                    $p->status, $p->created_at->format('d-m-Y H:i'),
                ]);
            }
            fclose($out);
        };
        return response()->stream($callback, 200, $headers);
    }
}