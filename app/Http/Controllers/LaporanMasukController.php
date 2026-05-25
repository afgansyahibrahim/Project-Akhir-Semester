<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LaporanMasukController extends Controller
{
    public function index()
    {
        return view('pages.admin.laporanmasuk.index', [
            'title' => 'APM | Laporan Masuk',
            'header' => 'Laporan Masuk',
            'BreadCrumbs1' => 'Laporan Masuk',
            'BreadCrumbs2' => 'Index'
        ]);
    }
    //laporan masuk
    public function detail()
    {
        return view('pages.admin.laporanmasuk.detail', [
            'title' => 'APM | Laporan Masuk',
            'header' => 'Laporan Masuk',
            'BreadCrumbs1' => 'Laporan Masuk',
            'BreadCrumbs2' => 'Detail'
        ]);
    }
}
