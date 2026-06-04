<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * Fungsi Akal-akalan (Bypass Login untuk Testing)
     * Jika belum login, otomatis pakai data user PERTAMA di database
     */
    private function getActiveUser()
    {
        // 1. Jika ke depannya kamu sudah buat fitur login, dia akan pakai ini
        if (Auth::check()) {
            return Auth::user();
        }

        // 2. JIKA BELUM LOGIN: Ambil data pertama dari tabel users
        $user = User::first();

        // 3. Jaga-jaga kalau tabel users kamu ternyata masih kosong melompong
        if (!$user) {
            // Kita buatkan 1 akun asli otomatis di database
            $user = User::create([
                'name' => 'Afgan',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('admin123'),
                // Jika error di sini, berarti kolom nik/alamat dll tidak boleh kosong (bukan nullable) di database kamu.
            ]);
        }

        return $user;
    }

    public function index()
    {
        return view('pages.admin.profile.index', [
            'title' => 'APM | Profile',
            'header' => 'Profile',
            'BreadCrumbs1' => 'Profile',
            'BreadCrumbs2' => 'Index',
            'user' => $this->getActiveUser() // Ambil user asli
        ]);
    }

    public function edit()
    {
        return view('pages.admin.profile.editprofile', [
            'title' => 'APM | Profile',
            'header' => 'Profile',
            'BreadCrumbs1' => 'Profile',
            'BreadCrumbs2' => 'Edit',
            'user' => $this->getActiveUser() // Ambil user asli
        ]);
    }

    public function update(Request $request)
    {
        // Ambil user yang sedang diedit (asli dari database)
        $user = $this->getActiveUser();

        // 1. Validasi Data
        $request->validate([
            'textNik' => 'required',
            'textNama' => 'required',
            'selectJenisKelamin' => 'required',
            'textNoTelepon' => 'required',
            'textAlamat' => 'required',
            'textEmail' => 'required|email'
        ]);

        // 2. Simpan Data ke Database Beneran!
        User::where('id', $user->id)->update([
            'nik' => $request->textNik,
            'name' => $request->textNama,
            'jeniskelamin' => $request->selectJenisKelamin,
            'nomertelepon' => $request->textNoTelepon,
            'alamat' => $request->textAlamat,
            'email' => $request->textEmail
        ]);

        // 3. Update Password (Hanya jika kotak password diisi)
        if ($request->filled('textPassword')) {
            $request->validate([
                'textPassword' => 'required|min:6',
                'textNewPassword' => 'required|same:textPassword' 
            ]);

            User::where('id', $user->id)->update([
                'password' => Hash::make($request->textPassword)
            ]);
        }

        return redirect('/profile');
    }
}