<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{

    public function index()
    {
        $employees = Pegawai::all();
        return view('home', ['employees' => $employees]);
    }

    public function create(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'posisi' => 'required|string|max:255',
            'gaji' => 'required|numeric|min:0',
        ]);

        Pegawai::create([
            'nama' => $request->nama,
            'posisi' => $request->posisi,
            'gaji' => $request->gaji,
        ]);

        return redirect('/')->with('status', 'Data berhasil ditambahkan');
    }

    public function createView()
    {
        return view('tambah');
    }
}