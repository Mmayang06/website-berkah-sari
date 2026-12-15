<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KategoriSampahController extends Controller
{
    private function getRole()
    {
        return request()->is('ketua*') ? 'ketua' : 'pengurus';
    }

    private function redirectJenis(?string $kelompok): string
    {
        return $kelompok === 'Minyak Jelantah' ? 'minyak-jelantah' : 'sampah';
    }

    public function index()
    {
        $role = $this->getRole();
        return view("{$role}.kategori_sampah");
    }

    public function daftar($jenis = 'sampah')
    {
        $kelompok = ($jenis === 'minyak-jelantah') ? 'Minyak Jelantah' : 'Sampah';
        $title_kategori = ($kelompok === 'Minyak Jelantah') ? 'Minyak Jelantah' : 'Bank Sampah';

        $kategori = DB::table('kategori_sampah')
            ->where('kelompok', $kelompok)
            ->orderByRaw("CASE WHEN LOWER(jenis) LIKE '%lainnya%' THEN 1 ELSE 0 END ASC, jenis ASC")
            ->get();

        $role = $this->getRole();
        return view("{$role}.daftar_kategori", compact('kategori', 'kelompok', 'title_kategori', 'jenis'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'jenis' => $this->normalizeSpaces($request->jenis),
            'satuan' => $this->normalizeSpaces($request->satuan),
        ]);

        $request->validate([
            'kelompok' => 'required|in:Sampah,Minyak Jelantah',
            'jenis' => 'required|string|max:100',
            'satuan' => 'required|string|max:50',
            'keterangan' => 'nullable|string',
        ], [
            'jenis.required' => 'Jenis sampah wajib diisi.',
            'satuan.required' => 'Satuan wajib diisi.',
        ]);

        $existing = $this->findDuplicateName('kategori_sampah', 'jenis', $request->jenis, null, null, [
            'kelompok' => $request->kelompok,
        ]);

        if ($existing !== null) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['jenis' => $this->duplicateNameMessage("Jenis sampah ({$request->kelompok})", $request->jenis, $existing)]);
        }

        $id = DB::table('kategori_sampah')->insertGetId([
            'kelompok' => $request->kelompok,
            'jenis' => $request->jenis,
            'satuan' => $request->satuan,
            'keterangan' => $request->keterangan,
        ]);

        $role = $this->getRole();

        return redirect()->route("{$role}.daftar-kategori", $this->redirectJenis($request->kelompok))
            ->with('success', 'Jenis sampah berhasil ditambahkan')
            ->with('focus_id', $id);
    }

    public function update(Request $request, $id)
    {
        $role = $this->getRole();
        $kategori = DB::table('kategori_sampah')->where('id_kategori', $id)->first();

        if (!$kategori) {
            return redirect()->route("{$role}.daftar-kategori", 'sampah')
                ->with('error', 'Data jenis sampah tidak ditemukan.');
        }

        $request->merge([
            'edit_jenis' => $this->normalizeSpaces($request->edit_jenis),
            'edit_satuan' => $this->normalizeSpaces($request->edit_satuan),
        ]);

        $request->validate([
            'edit_jenis' => 'required|string|max:100',
            'edit_satuan' => 'required|string|max:50',
            'edit_keterangan' => 'nullable|string',
        ], [
            'edit_jenis.required' => 'Jenis sampah wajib diisi.',
            'edit_satuan.required' => 'Satuan wajib diisi.',
        ]);

        $existing = $this->findDuplicateName('kategori_sampah', 'jenis', $request->edit_jenis, 'id_kategori', $id, [
            'kelompok' => $kategori->kelompok,
        ]);

        $redirectJenis = $this->redirectJenis($kategori->kelompok);

        if ($existing !== null) {
            return redirect()->route("{$role}.daftar-kategori", $redirectJenis)
                ->with('error', $this->duplicateNameMessage("Jenis sampah ({$kategori->kelompok})", $request->edit_jenis, $existing));
        }

        DB::table('kategori_sampah')
            ->where('id_kategori', $id)
            ->update([
                'jenis' => $request->edit_jenis,
                'satuan' => $request->edit_satuan,
                'keterangan' => $request->edit_keterangan,
            ]);

        return redirect()->route("{$role}.daftar-kategori", $redirectJenis)
            ->with('success', "Jenis sampah \"{$request->edit_jenis}\" berhasil diperbarui!")
            ->with('focus_id', (int) $id);
    }

    public function destroy($id)
    {
        $role = $this->getRole();
        $kategori = DB::table('kategori_sampah')->where('id_kategori', $id)->first();

        if (!$kategori) {
            return redirect()->route("{$role}.daftar-kategori", 'sampah')
                ->with('error', 'Data jenis sampah tidak ditemukan.');
        }

        $redirectJenis = $this->redirectJenis($kategori->kelompok);

        if ($kategori->kelompok === 'Minyak Jelantah') {
            return redirect()->route("{$role}.daftar-kategori", $redirectJenis)
                ->with('error', 'Kategori utama Minyak Jelantah tidak dapat dihapus.');
        }

        $usedInSetoran = DB::table('detail_setoran')->where('id_kategori', $id)->exists();
        $usedInHarga = DB::table('harga_pengepul')->where('id_kategori', $id)->exists();

        if ($usedInSetoran || $usedInHarga) {
            return redirect()->route("{$role}.daftar-kategori", $redirectJenis)
                ->with('error', "Jenis sampah \"{$kategori->jenis}\" tidak dapat dihapus karena sudah memiliki riwayat setoran atau harga pengepul.");
        }

        DB::table('kategori_sampah')->where('id_kategori', $id)->delete();

        return redirect()->route("{$role}.daftar-kategori", $redirectJenis)
            ->with('success', "Jenis sampah \"{$kategori->jenis}\" berhasil dihapus!");
    }
}
