<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()->whereNotIn('role', ['ketua', 'admin']);

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function($q) use ($cari) {
                $q->where('name', 'like', "%$cari%")
                  ->orWhere('username', 'like', "%$cari%")
                  ->orWhere('email', 'like', "%$cari%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->orderBy('created_at', 'asc')->paginate(10)->withQueryString();

        return view('ketua.kelola-user', compact('users'));
    }

    public function store(Request $request)
    {
        $request->merge(['username' => $this->normalizeSpaces($request->username)]);

        $request->validate([
            'username' => 'required|string|max:50',
            'role'     => 'required|in:pengurus,petugas',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'username.required'  => 'Username wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $existing = $this->findDuplicateName('users', 'username', $request->username);
        if ($existing !== null) {
            return back()->withInput()->withErrors([
                'username' => $this->duplicateNameMessage('Username', $request->username, $existing),
            ]);
        }

        $user = User::create([
            'name'     => $request->username,
            'username' => $request->username,
            'role'     => $request->role,
            'status'   => 'aktif',
            'password' => $request->password,
        ]);

        $totalUsers = User::whereNotIn('role', ['ketua', 'admin'])->count();
        $lastPage = max(1, (int) ceil($totalUsers / 10));

        return redirect()->route('ketua.kelola-user', ['page' => $lastPage])
            ->with('sukses', 'User berhasil ditambahkan.')
            ->with('focus_id', $user->id);
    }

    public function update(Request $request, User $user)
    {
        $request->merge(['username' => $this->normalizeSpaces($request->username)]);

        $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'role'     => 'required|in:admin,ketua,pengurus,petugas',
            'password' => 'nullable|string|min:6',
        ]);

        $existing = $this->findDuplicateName('users', 'username', $request->username, 'id', $user->id);
        if ($existing !== null) {
            return back()->with('error', $this->duplicateNameMessage('Username', $request->username, $existing));
        }

        $data = [
            'name'     => $request->username,
            'username' => $request->username,
            'role'     => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return back()
            ->with('sukses', 'Data user berhasil diperbarui.')
            ->with('focus_id', $user->id);
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }

        $user->delete();
        return back()->with('sukses', 'User berhasil dihapus.');
    }

    public function toggleStatus(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menonaktifkan akun sendiri.');
        }

        $user->status = $user->status === 'aktif' ? 'nonaktif' : 'aktif';
        $user->save();

        $pesan = $user->status === 'aktif' ? 'User berhasil diaktifkan.' : 'User berhasil dinonaktifkan.';
        return back()->with('sukses', $pesan);
    }
}
