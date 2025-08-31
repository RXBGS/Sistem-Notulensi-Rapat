<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pegawais = Pegawai::paginate(10); // Asumsikan Anda memiliki model Pegawai
        // $pegawai = Pegawai::all(); // Asumsikan Anda memiliki model Pegawai
        return view('pegawai.index', compact('pegawais'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pegawai.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_pegawai' => 'required|unique:pegawai',
            'nip' => 'required',
            'nama' => 'required',
            'jabatan' => 'required',
        ]);

        $pegawai = new Pegawai();
        $pegawai->id_pegawai = $request->id_pegawai;
        $pegawai->nip = $request->nip;
        $pegawai->nama = $request->nama;
        $pegawai->jabatan = $request->jabatan;
        $pegawai->save();

        return redirect()->route('pegawai.create')->with('success', 'Pegawai berhasil ditambahkan!');
    }


    /**
     * Display the specified resource.
     */
    public function show(Pegawai $pegawai)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id_pegawai)
    {
        $pegawai = Pegawai::find($id_pegawai);
        return view('pegawai.edit', compact('pegawai'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id_pegawai)
    {
        $request->validate([
            'nip' => 'required|unique:pegawai,id_pegawai,'.$id_pegawai,
            'nip' => 'required',
            'nama' => 'required',
            'jabatan' => 'required',
        ]);

        $pegawai = Pegawai::find($id_pegawai);
        $pegawai->nip = $request->nip;
        $pegawai->nama = $request->nama;
        $pegawai->jabatan = $request->jabatan;
        $pegawai->save();

        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil diupdate!');


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id_pegawai)
    {
        $pegawai = Pegawai::findOrFail($id_pegawai);
        $pegawai->delete();

        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil dihapus');
    }
}
