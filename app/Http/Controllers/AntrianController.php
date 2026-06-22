<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use Illuminate\Http\Request;

class AntrianController extends Controller
{
    public function index()
    {
        $antrians = Antrian::latest()->paginate(10);
        return view('antrian.index', compact('antrians'));
    }

    public function create()
    {
        return view('antrian.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'no_hp'       => 'required|string|max:20',
            'tanggal'     => 'required|date',
            'jam'         => 'required',
            'keluhan'     => 'required|string',
            'status'      => 'required|in:menunggu,dipanggil,selesai',
        ]);

        Antrian::create($request->all());
        return redirect()->route('antrian.index')
            ->with('success', 'Antrian berhasil ditambahkan!');
    }

    public function show(Antrian $antrian)
    {
        return view('antrian.show', compact('antrian'));
    }

    public function edit(Antrian $antrian)
    {
        return view('antrian.edit', compact('antrian'));
    }

    public function update(Request $request, Antrian $antrian)
    {
        $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'no_hp'       => 'required|string|max:20',
            'tanggal'     => 'required|date',
            'jam'         => 'required',
            'keluhan'     => 'required|string',
            'status'      => 'required|in:menunggu,dipanggil,selesai',
        ]);

        $antrian->update($request->all());
        return redirect()->route('antrian.index')
            ->with('success', 'Antrian berhasil diupdate!');
    }

    public function destroy(Antrian $antrian)
    {
        $antrian->delete();
        return redirect()->route('antrian.index')
            ->with('success', 'Antrian berhasil dihapus!');
    }
}