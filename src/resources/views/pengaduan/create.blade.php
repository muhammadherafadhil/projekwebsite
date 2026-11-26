@extends('layouts.public')
@section('title','Buat Pengaduan')

@section('content')
<div class="max-w-3xl mx-auto">
    <h1 class="text-3xl font-extrabold text-brand-900 mb-2">Buat Pengaduan / Aspirasi</h1>
    <p class="text-slate-600 mb-8">Tidak perlu login. Anda dapat memilih anonim atau mencantumkan nama.</p>

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-4">
            <ul class="list-disc ml-5 text-sm">
                @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pengaduan.public.store') }}" method="POST" enctype="multipart/form-data" class="card space-y-5">
        @csrf

        <div>
            <label class="label">Judul Pengaduan *</label>
            <input type="text" name="judul" value="{{ old('judul') }}" class="input" required maxlength="150" placeholder="Contoh: Lampu kelas mati">
        </div>

        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="label">Kategori *</label>
                <select name="kategori_id" class="input" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoris as $k)
                        <option value="{{ $k->id }}" @selected(old('kategori_id')==$k->id)>{{ $k->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label">Lokasi (opsional)</label>
                <input type="text" name="lokasi" value="{{ old('lokasi') }}" class="input" maxlength="150" placeholder="Contoh: Gedung A Ruang 203">
            </div>
        </div>

        <div>
            <label class="label">Isi Pengaduan *</label>
            <textarea name="isi" rows="6" class="input" required minlength="20" placeholder="Jelaskan secara detail...">{{ old('isi') }}</textarea>
        </div>

        <div>
            <label class="label">Foto Bukti (opsional, maks 4MB)</label>
            <input type="file" name="foto_bukti" accept="image/*" class="input bg-slate-50">
        </div>

        <div class="border-t pt-4">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_anonim" value="1" id="anonim" class="w-4 h-4 accent-orange-500">
                <span class="font-semibold text-brand-900">Kirim sebagai anonim</span>
            </label>
            <p class="text-sm text-slate-500 mt-1 ml-6">Nama Anda akan disamarkan (contoh: "Mahasiswa-123")</p>
        </div>

        <div id="namaWrap">
            <label class="label">Nama Anda (opsional)</label>
            <input type="text" name="nama_pelapor" value="{{ old('nama_pelapor') }}" class="input" maxlength="80" placeholder="Masukkan nama, atau biarkan kosong untuk diacak">
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('home') }}" class="btn-ghost">Batal</a>
            <button type="submit" class="btn-primary">Kirim Pengaduan →</button>
        </div>
    </form>
</div>

<script>
    const chk = document.getElementById('anonim');
    const wrap = document.getElementById('namaWrap');
    chk.addEventListener('change', () => {
        wrap.style.display = chk.checked ? 'none' : 'block';
    });
</script>
@endsection