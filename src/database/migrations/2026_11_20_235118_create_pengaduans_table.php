<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tiket')->unique();
            $table->string('nama_pelapor');          // nama tampil (disamarkan utk anonim)
            $table->boolean('is_anonim')->default(false);
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('kategori_id')->constrained('kategoris');
            $table->string('judul');
            $table->text('isi');
            $table->string('foto_bukti')->nullable();
            $table->string('lokasi')->nullable();
            $table->enum('status', ['dikirim','diverifikasi','diproses','selesai','ditolak'])
                  ->default('dikirim');
            $table->text('alasan_penolakan')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('pengaduans'); }
};