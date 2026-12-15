<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LingkunganController extends Controller
{
    public function index()
    {
        $this->ensureAppSchema();

        $lingkunganList = DB::table('lingkungan')
            ->select('id_lingkungan', 'nama_lingkungan', 'tipe')
            ->orderBy('nama_lingkungan', 'asc')
            ->get();

        return view('ketua.kelola-lingkungan', compact('lingkunganList'));
    }

    public function store(Request $request)
    {
        $this->ensureAppSchema();
        $request->merge(['nama_lingkungan' => $this->normalizeSpaces($request->nama_lingkungan)]);

        $request->validate([
            'nama_lingkungan' => 'required|string|max:100',
            'tipe' => 'required|in:lingkungan,individu',
        ], [
            'nama_lingkungan.required' => 'Nama nasabah wajib diisi.',
            'nama_lingkungan.max' => 'Nama nasabah maksimal 100 karakter.',
            'tipe.required' => 'Tipe nasabah wajib dipilih.',
        ]);

        $nama = $request->nama_lingkungan;
        $existing = $this->findDuplicateName('lingkungan', 'nama_lingkungan', $nama);

        if ($existing !== null) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['nama_lingkungan' => $this->duplicateNameMessage('Nasabah', $nama, $existing)]);
        }

        $id = DB::table('lingkungan')->insertGetId([
            'nama_lingkungan' => $nama,
            'tipe' => $request->tipe,
        ]);

        return redirect()->route('ketua.kelola-lingkungan')
            ->with('success', "Nasabah \"{$nama}\" berhasil ditambahkan!")
            ->with('focus_id', $id);
    }

    public function update(Request $request, $id)
    {
        $this->ensureAppSchema();
        $lingkungan = DB::table('lingkungan')->where('id_lingkungan', $id)->first();
        if (!$lingkungan) {
            return redirect()->route('ketua.kelola-lingkungan')->with('error', 'Data nasabah tidak ditemukan.');
        }

        $request->merge(['edit_nama_lingkungan' => $this->normalizeSpaces($request->edit_nama_lingkungan)]);

        $request->validate([
            'edit_nama_lingkungan' => 'required|string|max:100',
            'edit_tipe' => 'required|in:lingkungan,individu',
        ], [
            'edit_nama_lingkungan.required' => 'Nama nasabah wajib diisi.',
            'edit_nama_lingkungan.max' => 'Nama nasabah maksimal 100 karakter.',
            'edit_tipe.required' => 'Tipe nasabah wajib dipilih.',
        ]);

        $nama = $request->edit_nama_lingkungan;
        $existing = $this->findDuplicateName('lingkungan', 'nama_lingkungan', $nama, 'id_lingkungan', $id);

        if ($existing !== null) {
            return redirect()->route('ketua.kelola-lingkungan')
                ->with('error', $this->duplicateNameMessage('Nasabah', $nama, $existing));
        }

        DB::table('lingkungan')
            ->where('id_lingkungan', $id)
            ->update([
                'nama_lingkungan' => $nama,
                'tipe' => $request->edit_tipe,
            ]);

        return redirect()->route('ketua.kelola-lingkungan')
            ->with('success', "Data nasabah berhasil diperbarui menjadi \"{$nama}\"!")
            ->with('focus_id', (int) $id);
    }

    public function destroy($id)
    {
        $lingkungan = DB::table('lingkungan')->where('id_lingkungan', $id)->first();
        if (!$lingkungan) {
            return redirect()->route('ketua.kelola-lingkungan')->with('error', 'Data nasabah tidak ditemukan.');
        }

        $usedInDonatur = DB::table('donatur')->where('id_lingkungan', $id)->exists();
        $usedInTabungan = Schema::hasTable('tabungan_lingkungan')
            && DB::table('tabungan_lingkungan')->where('id_lingkungan', $id)->exists();

        if ($usedInDonatur || $usedInTabungan) {
            return redirect()->route('ketua.kelola-lingkungan')->with(
                'error',
                "Nasabah \"{$lingkungan->nama_lingkungan}\" tidak dapat dihapus karena sudah memiliki riwayat setoran atau tabungan."
            );
        }

        DB::table('lingkungan')->where('id_lingkungan', $id)->delete();

        return redirect()->route('ketua.kelola-lingkungan')
            ->with('success', "Nasabah \"{$lingkungan->nama_lingkungan}\" berhasil dihapus!");
    }
}
