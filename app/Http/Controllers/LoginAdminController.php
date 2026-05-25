<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginAdminController extends Controller
{
    public function index()
    {
        return view('pages.admin.loginadmin.index');
    }
    //Authentication
    public function authadmin(Request $request)
    {
        $dataValidasi = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);
        if (auth()->attempt(['email' => $request->username, 'password' => $request->password])) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        } else return redirect('/loginadmin');
    }
    public function signoutadmin(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/loginadmin');
    }
}
