<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    /**
     * Menampilkan semua data brand
     */
    public function index()
    {
        $brands = Brand::all(); // ambil semua data

        return view('brands.index', compact('brands'));
    }

    /**
     * Menampilkan form tambah data
     */
    public function create()
    {
        return view('brands.create');
    }

    /**
     * Proses tambah data
     */
    public function store(Request $request)
    {
        // validasi input
        $request->validate([
            'nama_brand' => 'required',
            'jenis_brand' => 'required|in:laptop,hp',
        ]);

        // simpan ke database
        Brand::create([
            'nama_brand' => $request->nama_brand,
            'jenis_brand' => $request->jenis_brand,
        ]);

        return redirect()->route('brands.index')->with('success', 'Data berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit
     */
    public function edit($id)
    {
        $brand = Brand::findOrFail($id);

        return view('brands.edit', compact('brand'));
    }

    /**
     * Proses update data
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_brand' => 'required',
            'jenis_brand' => 'required|in:laptop,hp',
        ]);

        $brand = Brand::findOrFail($id);

        $brand->update([
            'nama_brand' => $request->nama_brand,
            'jenis_brand' => $request->jenis_brand,
        ]);

        return redirect()->route('brands.index')->with('success', 'Data berhasil diupdate!');
    }

    /**
     * Hapus data
     */
    public function destroy($id)
    {
        $brand = Brand::findOrFail($id);
        $brand->delete();

        return redirect()->route('brands.index')->with('success', 'Data berhasil dihapus!');
    }
}
