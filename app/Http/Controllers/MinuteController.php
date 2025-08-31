<?php

namespace App\Http\Controllers;

use App\Models\Images;
use Carbon\Carbon;
use App\Models\Minute;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class MinuteController extends Controller
{
    public function index(Request $request)
    {
        $query = Minute::query();
        if ($request->has('search')) {
            $query->where('topik', 'like', '%' . $request->search . '%');
        }

        $minutes = $query->orderBy('tanggal', 'desc')->paginate(5);
        return view('minute.index', compact('minutes'));
    }

    public function show()
    {
        $minutes = Minute::paginate(5);
        return view('dashboard', compact('minutes'));
    }

    public function create()
    {
        $pegawai = Pegawai::all();
        return view('minute.create', compact('pegawai'));
    }

    public function store(Request $request)
    {
        $selectedPeserta = $request->input('peserta');
        $request->validate([
            'foto1' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'foto2' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'foto3' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'foto4' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $minute = new Minute;
        $minute->tanggal = $request->tanggal;
        $minute->topik = $request->topik;
        // $minute->waktu = $request->waktu;
        $minute->jam = $request->jam;
        $minute->lokasi = $request->lokasi;
        $minute->pemimpin = $request->pemimpin;
        $minute->peserta = json_encode($request->peserta);
        $minute->pembuka = $request->pembuka;
        $minute->pembicara = $request->pembicara;
        $minute->points = $request->points;
        $minute->penanggungjawab = $request->penanggungjawab;
        $minute->nip_penanggungjawab = $request->nip_penanggungjawab;
        $minute->pembuat = $request->pembuat;
        $minute->nip_pembuat = $request->nip_pembuat;
        $minute->save();

        // Handle file uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                // $filename = $image->store('uploads', 'public');
                $file = time() . '_' . $image->getClientOriginalName();
                $path = $image->storeAs('public/images', $file);
                $savedImagePaths[] = $path;

                $dataImage = [
                    'minute_id' => $minute->id,
                    'image' => $path
                ];
                Images::create($dataImage);
            }
        }
        // foreach (['foto1', 'foto2', 'foto3', 'foto4'] as $fotoField) {
        //     if ($file = $request->file($fotoField)) {
        //         $destinationPath = 'image/';
        //         $imageName = time() . '_' . $file->getClientOriginalName(); // Menggunakan timestamp untuk memastikan nama unik
        //         $file->move($destinationPath, $imageName);
        //         $minute->$fotoField = $imageName;
        //     }
        // }

        // $minute->save();

        return redirect()->route('minute.index', compact('selectedPeserta'))->with('success', 'Notulen berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $minute = Minute::findOrFail($id);
        $pegawai = Pegawai::all();
        $minute->peserta = json_decode($minute->peserta, true);
        return view('minute.edit', compact('minute', 'pegawai'));
    }

    public function update(Request $request, $id)
    {
        $minute = Minute::findOrFail($id);
        $minute->update([
            'tanggal' => $request->tanggal,
            'topik' => $request->topik,
            'jam' => $request->jam,
            'lokasi' => $request->lokasi,
            'pemimpin' => $request->pemimpin,
            'peserta' => json_encode($request->peserta),
            'pembuka' => $request->pembuka,
            'pembicara' => $request->pembicara,
            'points' => $request->points,
            'penanggungjawab' => $request->penanggungjawab,
            'nip_penanggungjawab' => $request->nip_penanggungjawab,
            'pembuat' => $request->pembuat,
            'nip_pembuat' => $request->nip_pembuat,
        ]);
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                // $filename = $image->store('uploads', 'public');
                $file = time() . '_' . $image->getClientOriginalName();
                $path = $image->storeAs('public/images', $file);
                $savedImagePaths[] = $path;

                $dataImage = [
                    'minute_id' => $id,
                    'image' => $path
                ];
                Images::create($dataImage);
            }
        }

        // Handle file uploads
        // foreach (['foto1', 'foto2', 'foto3', 'foto4'] as $fotoField) {
        //     if ($file = $request->file($fotoField)) {
        //         $destinationPath = 'image/';
        //         $imageName = time() . '_' . $file->getClientOriginalName(); // Menggunakan timestamp untuk memastikan nama unik
        //         $file->move($destinationPath, $imageName);
        //         $minute->$fotoField = $imageName;
        //     }
        // }

        // $minute->save();

        return redirect()->route('minute.index')->with('success', 'Notulen berhasil diupdate');
    }



    public function download($id)
    {
        Carbon::setLocale('id');
        $minute = Minute::find($id);
        $data = [
            'minute' => $minute,
            'selectedPeserta' => json_decode($minute->peserta, true)
        ];
        // dd($data);
        // return view('minute.d', $data);
        $pdf = PDF::loadView('minute.d', $data);
        return $pdf->download('notulen_' . $minute->topik . '_' . $minute->tanggal . '.pdf');
    }

    public function destroy($id)
    {
        $minute = Minute::findOrFail($id);
        $minute->delete();

        return redirect()->route('minute.index')->with('success', 'Notulen berhasil dihapus');
    }

    public function homedownload()
    {
        $minutes = Minute::paginate(5);
        return view('/homedownload', compact('minutes'));
    }
}
