<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::latest()->paginate(10);
        return view('barang.index', compact('barangs'));
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'kode'         => 'required|string|max:20|unique:barang,kode',
            'nama_barang'  => 'required|string|max:255',
            'deskripsi'    => 'nullable|string',
            'harga_satuan' => 'required|numeric|min:0',
            'quantitas'       => 'required|integer|min:0',
            'foto'         => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);


        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('barang', 'public');
            $validatedData['foto'] = $fotoPath;
        }
        
        

        Barang::create($validatedData);

        return redirect()->route('barang.index')
                         ->with('success', 'Data barang berhasil ditambahkan!');
    }

    public function show(Barang $barang)
    {
        return view('barang.show', compact('barang'));
    }

    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        $validatedData = $request->validate([
            'kode'         => 'required|string|max:20|unique:barang,kode,' . $barang->id,
            'nama_barang'  => 'required|string|max:255',
            'deskripsi'    => 'nullable|string',
            'harga_satuan' => 'required|numeric|min:0',
            'quantitas'       => 'required|integer|min:0',
            'foto'         => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('barang', 'public');
            $validatedData['foto'] = $fotoPath;
        }

        $barang->update($validatedData);

        return redirect()->route('barang.index')
                         ->with('success', 'Data barang berhasil diperbarui!');
    }

    public function destroy(Barang $barang)
    {
        if ($barang->foto) {
            Storage::disk('public')->delete($barang->foto);
        }
        $barang->delete();
        return redirect()->route('barang.index')
                         ->with('success', 'Data barang berhasil dihapus!');
    }
}
