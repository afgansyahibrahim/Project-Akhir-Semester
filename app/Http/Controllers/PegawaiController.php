<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class PegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.admin.pegawai.index', [
            'title' => 'APM | Pegawai',
            'header' => 'Pegawai',
            'BreadCrumbs1' => 'Pegawai',
            'BreadCrumbs2' => 'Index',
            'dataPegawai' => User::where('role', '!=', 'Masyarakat')->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.admin.pegawai.create', [
            'title' => 'APM | Pegawai',
            'header' => 'Pegawai',
            'BreadCrumbs1' => 'Pegawai',
            'BreadCrumbs2' => 'Create'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        {
        $request->validate([
            'textNik' => 'required|unique:users,nik',
            'textNama' => 'required',
            'selectJenisKelamin' => 'required',
            'textNoTelepon' => 'required',
            'textAlamat' => 'required',
            'textEmail' => 'required|email|unique:users,email',
            'textPassword' => 'required',
            
        ]);

        $dataSimpanPegawai = [
            'nik' => $request->textNik,
            'name' => $request->textNama,
            'jeniskelamin' => $request->selectJenisKelamin,
            'nomertelepon' => $request->textNoTelepon,
            'alamat' => $request->textAlamat,
            'email' => $request->textEmail,
            'password' => bcrypt($request->textPassword),
            'role' => $request->selectJabatan
        ];

        User::create($dataSimpanPegawai);
        return redirect('/pegawai');
    }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('pages.admin.pegawai.edit', [
            'title' => 'APM | Pegawai',
            'header' => 'Pegawai',
            'BreadCrumbs1' => 'Pegawai',
            'BreadCrumbs2' => 'Edit',
            'dataPegawai' => User::where('id', $id)->first()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // 1. Validasi TANPA mewajibkan password
        $request->validate([
            'textNik' => 'required',
            'textNama' => 'required',
            'selectJenisKelamin' => 'required',
            'textNoTelepon' => 'required',
            'textAlamat' => 'required',
            'textEmail' => 'required',
        ]);

        // 2. Siapkan data (password tidak dimasukkan dulu)
        $dataSimpanPegawai = [
            'nik' => $request->textNik,
            'name' => $request->textNama,
            'jeniskelamin' => $request->selectJenisKelamin,
            'nomertelepon' => $request->textNoTelepon,
            'alamat' => $request->textAlamat,
            'email' => $request->textEmail,
            'role' => $request->selectJabatan
        ];

        // 3. Jika kolom password diisi di form, baru update passwordnya
        if ($request->filled('textPassword')) {
            $dataSimpanPegawai['password'] = bcrypt($request->textPassword);
        }

        // 4. Simpan perubahan
        User::where('id', $id)->update($dataSimpanPegawai);
        
        return redirect('/pegawai');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
