<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        return view('pages.admin.profile.index', [
            'title' => 'APM | Profile',
            'header' => 'Profile',
            'BreadCrumbs1' => 'Profile',
            'BreadCrumbs2' => 'Index'
        ]);
    }

    public function edit()
    {
        return view('pages.admin.profile.editprofile', [
            'title' => 'APM | Profile',
            'header' => 'Profile',
            'BreadCrumbs1' => 'Profile',
            'BreadCrumbs2' => 'Detail'
        ]);
    }
}
