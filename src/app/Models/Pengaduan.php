<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model {
    protected $fillable = [
        'kode_tiket','nama_pelapor','is_anonim','user_id','kategori_id',
        'judul','isi','foto_bukti','lokasi','status','alasan_penolakan'
    ];

    public function kategori() { return $this->belongsTo(Kategori::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function tanggapans() { return $this->hasMany(Tanggapan::class)->latest(); }

    public static function generateKode(): string {
        return 'TKT-' . strtoupper(uniqid());
    }

    public function getStatusBadgeAttribute(): string {
        return match($this->status) {
            'dikirim'      => 'bg-slate-100 text-slate-700 border-slate-300',
            'diverifikasi' => 'bg-blue-50 text-blue-700 border-blue-300',
            'diproses'     => 'bg-amber-50 text-amber-700 border-amber-300',
            'selesai'      => 'bg-emerald-50 text-emerald-700 border-emerald-300',
            'ditolak'      => 'bg-red-50 text-red-700 border-red-300',
            default        => 'bg-gray-100 text-gray-700',
        };
    }
}