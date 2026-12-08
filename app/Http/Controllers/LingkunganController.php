<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LingkunganController extends Controller
{
    public function index()
    {
        $lingkunganList = DB::table('lingkungan')
            ->select('id_lingkungan', 'nama_lingkungan')
            ->orderBy('nama_lingkungan', 'asc')
            ->get();

        return view('ketua.kelola-lingkungan', compact('lingkunganList'));
    }

    public function store(Request $request)
    {
        $request->merge(['nama_lingkungan' => trim((string) $request->nama_lingkungan)]);

        $request->validate([
            'nama_lingkungan' => 'required|string|max:100',
        ], [
            'nama_lingkungan.required' => 'Nama lingkungan wajib diisi.',
            'nama_lingkungan.max' => 'Nama lingkungan maksimal 100 karakter.',
        ]);

        $nama = $request->nama_lingkungan;
        $exists = DB::table('lingkungan')
            ->whereRaw('LOWER(nama_lingkungan) = LOWER(?)', [$nama])
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['nama_lingkungan' => "Lingkungan \"{$nama}\" sudah terdaftar."]);
        }

        DB::table('lingkungan')->insert([
            'nama_lingkungan' => $nama,
        ]);

        return redirect()->route('ketua.kelola-lingkungan')
            ->with('success', "Lingkungan \"{$nama}\" berhasil ditambahkan!");
    }

    public function update(Request $request, $id)
    {
        $lingkungan = DB::table('lingkungan')->where('id_lingkungan', $id)->first();
        if (!$lingkungan) {
            return redirect()->route('ketua.kelola-lingkungan')->with('error', 'Data lingkungan tidak ditemukan.');
        }

        $request->merge(['edit_nama_lingkungan' => trim((string) $request->edit_nama_lingkungan)]);

        $request->validate([
            'edit_nama_lingkungan' => 'required|string|max:100',
        ], [
            'edit_nama_lingkungan.required' => 'Nama lingkungan wajib diisi.',
            'edit_nama_lingkungan.max' => 'Nama lingkungan maksimal 100 karakter.',
        ]);

        $nama = $request->edit_nama_lingkungan;
        $exists = DB::table('lingkungan')
            ->where('id_lingkungan', '!=', $id)
            ->whereRaw('LOWER(nama_lingkungan) = LOWER(?)', [$nama])
            ->exists();

        if ($exists) {
            return redirect()->route('ketua.kelola-lingkungan')
                ->with('error', "Lingkungan \"{$nama}\" sudah terdaftar.");
        }

        DB::table('lingkungan')
            ->where('id_lingkungan', $id)
            ->update(['nama_lingkungan' => $nama]);

        return redirect()->route('ketua.kelola-lingkungan')
            ->with('success', "Lingkungan berhasil diperbarui menjadi \"{$nama}\"!");
    }

    public function destroy($id)
    {
        $lingkungan = DB::table('lingkungan')->where('id_lingkungan', $id)->first();
        if (!$lingkungan) {
            return redirect()->route('ketua.kelola-lingkungan')->with('error', 'Data lingkungan tidak ditemukan.');
        }

        $usedInDonatur = DB::table('donatur')->where('id_lingkungan', $id)->exists();
        $usedInTabungan = Schema::hasTable('tabungan_lingkungan')
            && DB::table('tabungan_lingkungan')->where('id_lingkungan', $id)->exists();

        if ($usedInDonatur || $usedInTabungan) {
            return redirect()->route('ketua.kelola-lingkungan')->with(
                'error',
                "Lingkungan \"{$lingkungan->nama_lingkungan}\" tidak dapat dihapus karena sudah memiliki riwayat donatur atau tabungan."
            );
        }

        DB::table('lingkungan')->where('id_lingkungan', $id)->delete();

        return redirect()->route('ketua.kelola-lingkungan')
            ->with('success', "Lingkungan \"{$lingkungan->nama_lingkungan}\" berhasil dihapus!");
    }
}
