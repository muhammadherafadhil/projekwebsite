<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller {
    public function index() {
        return view('admin.users.index', ['items' => User::latest()->paginate(10)]);
    }
    public function create() { return view('admin.users.form', ['item' => new User()]); }
    public function store(Request $request) {
        $data = $request->validate([
            'name' => 'required|string|max:80',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,petugas',
        ]);
        $data['password'] = Hash::make($data['password']);
        User::create($data);
        return redirect()->route('users.index')->with('success','User ditambahkan.');
    }
    public function edit(User $user) {
        return view('admin.users.form', ['item' => $user]);
    }
    public function update(Request $request, User $user) {
        $data = $request->validate([
            'name' => 'required|string|max:80',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'password' => 'nullable|min:6',
            'role' => 'required|in:admin,petugas',
        ]);
        if (!empty($data['password'])) $data['password'] = Hash::make($data['password']);
        else unset($data['password']);
        $user->update($data);
        return redirect()->route('users.index')->with('success','User diperbarui.');
    }
    public function destroy(User $user) {
        if ($user->id === auth()->id()) return back()->with('error','Tidak bisa hapus akun sendiri.');
        $user->delete();
        return back()->with('success','User dihapus.');
    }
}