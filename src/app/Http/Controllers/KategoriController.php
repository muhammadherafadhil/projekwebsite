<?php
namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller {
    public function index() {
        return view('admin.kategori.index', ['items' => Kategori::latest()->paginate(10)]);
    }
    public function create() { return view('admin.kategori.form', ['item' => new Kategori()]); }
    public function store(Request $request) {
        $data = $request->validate(['nama' => 'required|string|max:80','deskripsi' => 'nullable|string']);
        Kategori::create($data);
        return redirect()->route('kategori.index')->with('success','Kategori ditambahkan.');
    }
    public function edit(Kategori $kategori) {
        return view('admin.kategori.form', ['item' => $kategori]);
    }
    public function update(Request $request, Kategori $kategori) {
        $data = $request->validate(['nama' => 'required|string|max:80','deskripsi' => 'nullable|string']);
        $kategori->update($data);
        return redirect()->route('kategori.index')->with('success','Kategori diperbarui.');
    }
    public function destroy(Kategori $kategori) {
        $kategori->delete();
        return back()->with('success','Kategori dihapus.');
    }
}