<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $katakunci = $request->katakunci;
        $jumlahbaris = 4;

        if (strlen($katakunci)) {
            $data = Mahasiswa::where('nim', 'like', "%$katakunci%")
                ->orWhere('nama', 'like', "%$katakunci%")
                ->orWhere('jurusan', 'like', "%$katakunci%")
                ->orderBy('nim', 'desc')
                ->paginate($jumlahbaris);
            // supaya pagination tetap bawa query
            $data->appends(['katakunci' => $katakunci]);
        } else {
            $data = Mahasiswa::orderBy('nim', 'desc')->paginate($jumlahbaris);
        }

        return view('mahasiswa.index')->with('data', $data);
    }

    public function create()
    {
        return view('mahasiswa.create');
    }

    public function store(Request $request)
    {
        Session::flash('nim', $request->nim);
        Session::flash('nama', $request->nama);
        Session::flash('jurusan', $request->jurusan);

        $request->validate([
            'nim'     => 'required|numeric|unique:mahasiswa,nim',
            'nama'    => 'required',
            'jurusan' => 'required',
        ], [
            'nim.required'   => 'Nim wajib diisi',
            'nim.numeric'    => 'Nim wajib dalam angka',
            'nim.unique'     => 'Nim yang diisikan sudah ada dalam database',
            'nama.required'  => 'Nama wajib diisi',
            'jurusan.required' => 'Jurusan wajib diisi',
        ]);

        $data = [
            'nim'     => $request->nim,
            'nama'    => $request->nama,
            'jurusan' => $request->jurusan,
        ];

        Mahasiswa::create($data);
        return redirect()->route('mahasiswa.index')->with('success', 'Berhasil menambahkan data');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $data = Mahasiswa::where('nim', $id)->first();
        return view('mahasiswa.edit')->with('data', $data);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama'    => 'required',
            'jurusan' => 'required',
        ], [
            'nama.required'    => 'Nama wajib diisi',
            'jurusan.required' => 'Jurusan wajib diisi',
        ]);

        $data = [
            'nama'    => $request->nama,
            'jurusan' => $request->jurusan,
        ];

        Mahasiswa::where('nim', $id)->update($data);
        return redirect()->route('mahasiswa.index')->with('success', 'Berhasil melakukan update data');
    }

    public function destroy($nim)
    {
        Mahasiswa::where('nim', $nim)->delete();
        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data berhasil dihapus yaa');
    }
}
