<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PengepulController extends Controller
{
    private function getRole()
    {
        return request()->is('ketua*') ? 'ketua' : 'pengurus';
    }

    public function index()
    {
        $role = $this->getRole();
        $daftar_pengepul = DB::table('pengepul')->get();

        return view("{$role}.pengepul", compact('daftar_pengepul'));
    }

    public function store(Request $request)
    {
        $request->merge(['nama_pengepul' => $this->normalizeSpaces($request->nama_pengepul)]);

        $request->validate([
            'nama_pengepul' => 'required|string|max:100',
            'alamat' => 'nullable|string',
            'kontak' => 'nullable|string|max:50',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:2048',
        ], [
            'nama_pengepul.required' => 'Nama Bank Sampah Induk wajib diisi.',
        ]);

        $columns = Schema::getColumnListing('pengepul');
        $namaCol = in_array('nama_pengepul', $columns) ? 'nama_pengepul' : 'nama';
        $nama = $request->nama_pengepul;

        $existing = $this->findDuplicateName('pengepul', $namaCol, $nama);
        if ($existing !== null) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['nama_pengepul' => $this->duplicateNameMessage('Bank Sampah Induk', $nama, $existing)]);
        }

        $insertData = [];
        $insertData[$namaCol] = $nama;

        if (in_array('alamat', $columns)) {
            $insertData['alamat'] = $request->alamat;
        } elseif (in_array('alamat_pengepul', $columns)) {
            $insertData['alamat_pengepul'] = $request->alamat;
        }

        if (in_array('kontak', $columns)) {
            $insertData['kontak'] = $request->kontak;
        } elseif (in_array('no_telp', $columns)) {
            $insertData['no_telp'] = $request->kontak;
        }

        $idPengepul = DB::table('pengepul')->insertGetId($insertData);

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $ext = $file->getClientOriginalExtension();
            $fileName = 'pengepul_' . $idPengepul . '.' . $ext;
            $file->move(public_path('img/icon'), $fileName);

            if (in_array('logo', $columns)) {
                DB::table('pengepul')->where('id_pengepul', $idPengepul)->update(['logo' => $fileName]);
            }
        }

        $role = $this->getRole();
        return redirect()->route("{$role}.pengepul")->with('success', 'Data Bank Sampah Induk berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $role = $this->getRole();
        $pengepul = DB::table('pengepul')->where('id_pengepul', $id)->first();

        if (!$pengepul) {
            return redirect()->route("{$role}.pengepul")->with('error', 'Data Bank Sampah Induk tidak ditemukan.');
        }

        if (DB::table('penyetoran_induk')->where('id_pengepul', $id)->exists()) {
            return redirect()->route("{$role}.pengepul")->with(
                'error',
                "Bank Sampah Induk \"{$pengepul->nama_pengepul}\" tidak dapat dihapus karena sudah memiliki riwayat penyetoran."
            );
        }

        DB::transaction(function () use ($id) {
            DB::table('harga_pengepul')->where('id_pengepul', $id)->delete();
            DB::table('pengepul')->where('id_pengepul', $id)->delete();
        });

        foreach (glob(public_path("img/icon/pengepul_{$id}.*")) ?: [] as $iconFile) {
            if (is_file($iconFile)) {
                @unlink($iconFile);
            }
        }

        return redirect()->route("{$role}.pengepul")->with('success', "Data Bank Sampah Induk \"{$pengepul->nama_pengepul}\" berhasil dihapus!");
    }

    public function katalog($id = 1)
    {
        $pengepul = DB::table('pengepul')->where('id_pengepul', $id)->first();
        if (!$pengepul) {
            $pengepul = DB::table('pengepul')->first();
        }

        $daftar_pengepul = DB::table('pengepul')->get();

        $katalog = collect();
        $kategori_tersedia = collect();
        if ($pengepul) {
            $katalog = DB::table('kategori_sampah')
                ->leftJoin('harga_pengepul', function ($join) use ($pengepul) {
                    $join->on('kategori_sampah.id_kategori', '=', 'harga_pengepul.id_kategori')
                        ->where('harga_pengepul.id_pengepul', '=', $pengepul->id_pengepul);
                })
                ->select(
                    'harga_pengepul.id_harga',
                    'kategori_sampah.id_kategori',
                    'harga_pengepul.harga_jual',
                    'harga_pengepul.periode',
                    'kategori_sampah.kelompok',
                    'kategori_sampah.jenis',
                    'kategori_sampah.satuan',
                    'kategori_sampah.jenis as nama_kategori',
                    'kategori_sampah.jenis as jenis_sampah'
                )
                ->orderBy('kategori_sampah.kelompok', 'asc')
                ->orderBy('kategori_sampah.jenis', 'asc')
                ->get();

            $kategori_tersedia = $katalog->whereNull('id_harga')->values();
        }

        $defaultPeriode = optional($katalog->firstWhere('periode', '!=', null))->periode
            ?? Carbon::now()->locale('id')->isoFormat('MMMM YYYY');

        $role = $this->getRole();
        return view("{$role}.katalog", compact('pengepul', 'katalog', 'daftar_pengepul', 'kategori_tersedia', 'defaultPeriode'));
    }

    public function storeHarga(Request $request)
    {
        $request->validate([
            'id_pengepul' => 'required|integer|exists:pengepul,id_pengepul',
            'id_kategori' => 'required|integer|exists:kategori_sampah,id_kategori',
            'harga_jual' => 'required|numeric|min:0',
            'periode' => 'required|string|max:50',
        ]);

        $exists = DB::table('harga_pengepul')
            ->where('id_pengepul', $request->id_pengepul)
            ->where('id_kategori', $request->id_kategori)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Harga untuk jenis sampah ini sudah terdaftar pada mitra tersebut. Silakan ubah melalui tombol Edit.');
        }

        DB::table('harga_pengepul')->insert([
            'id_pengepul' => $request->id_pengepul,
            'id_kategori' => $request->id_kategori,
            'harga_jual' => $request->harga_jual,
            'periode' => $request->periode,
        ]);

        return back()
            ->with('success', 'Harga jual sampah berhasil ditambahkan ke katalog!')
            ->with('focus_id', (int) $request->id_kategori);
    }

    public function updateHarga(Request $request)
    {
        $request->validate([
            'id_harga' => 'nullable|integer',
            'id_pengepul' => 'required|integer|exists:pengepul,id_pengepul',
            'id_kategori' => 'required|integer|exists:kategori_sampah,id_kategori',
            'harga_jual' => 'required|numeric|min:0',
            'periode' => 'required|string|max:50',
        ]);

        DB::table('harga_pengepul')->updateOrInsert(
            [
                'id_pengepul' => (int) $request->id_pengepul,
                'id_kategori' => (int) $request->id_kategori,
            ],
            [
                'harga_jual' => $request->harga_jual,
                'periode' => $request->periode,
            ]
        );

        return back()
            ->with('success', 'Harga jual dan periode berhasil disimpan!')
            ->with('focus_id', (int) $request->id_kategori);
    }

    public function destroyHarga($id)
    {
        $deleted = DB::table('harga_pengepul')->where('id_harga', $id)->delete();
        if (!$deleted) {
            return back()->with('error', 'Data harga tidak ditemukan.');
        }

        return back()->with('success', 'Data harga berhasil dihapus dari katalog!');
    }
}

