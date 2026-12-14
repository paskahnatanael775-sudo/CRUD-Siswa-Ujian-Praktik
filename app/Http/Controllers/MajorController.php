<?php

namespace App\Http\Controllers;

use App\Models\Major;
use Illuminate\Http\Request;

class MajorController extends Controller
{
    /**
     * Menampilkan daftar siswa.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $siswa = Major::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nomer_induk', 'like', "%{$search}%")
                        ->orWhere('nama_lengkap', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pages.siswa.siswa', compact('siswa', 'search'));
    }

    /**
     * Menampilkan form tambah siswa.
     */
    public function create()
    {
        return view('pages.siswa.siswa-tambah');
    }

    /**
     * Menyimpan data siswa.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomer_induk' => 'required|string|max:20|unique:siswas,nomer_induk',
            'nama_lengkap' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'nomer_telepon' => 'required|string|max:20',
            'email' => 'required|email|max:100',
        ]);

        Major::create($validated);

        return redirect('/siswa')->with(
            'success',
            'Data Siswa Berhasil Ditambahkan'
        );
    }

    /**
     * Menampilkan detail siswa.
     */
    public function show($id)
    {
        $major = Major::findOrFail($id);

        return view('pages.siswa.siswa-detail', compact('major'));
    }

    /**
     * Menampilkan form edit siswa.
     */
    public function edit(Major $major)
    {
        return view('pages.siswa.siswa-edit', compact('major'));
    }

    /**
     * Memperbarui data siswa.
     */
    public function update(Request $request, Major $major)
    {
        $validated = $request->validate([
            'nomer_induk' => 'required|string|max:20|unique:siswas,nomer_induk,' . $major->id,
            'nama_lengkap' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'nomer_telepon' => 'required|string|max:20',
            'email' => 'required|email|max:100',
        ]);

        $major->update($validated);

        return redirect('/siswa')->with(
            'success',
            'Data Siswa Berhasil Diubah'
        );
    }

    /**
     * Menghapus data siswa.
     */
    public function destroy(Major $major)
    {
        $major->delete();

        return redirect('/siswa')->with(
            'success',
            'Data Siswa Berhasil Dihapus'
        );
    }
}
