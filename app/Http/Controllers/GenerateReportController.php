<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class GenerateReportController extends Controller
{
    public function index()
    {
        return view('pages.admin.generatereport.index', [
            'title' => 'APM | Generate Report',
            'header' => 'Generate Report',
            'BreadCrumbs1' => 'Generate Report',
            'BreadCrumbs2' => 'Index'
        ]);
    }

    // --- BAGIAN PERIODE ---
    
    // 1. Menampilkan halaman web HTML
    public function periode(Request $request)
    {
        return view('pages.admin.generatereport.generateperiode', [
            'title' => 'APM | Laporan Periode',
            'header' => 'Generate Report',
            'BreadCrumbs1' => 'Generate Report',
            'BreadCrumbs2' => 'Generate Periode',
            'bulan' => $request->selectBulan,
            'tahun' => $request->selectTahun
        ]);
    }

    // 2. Fungsi khusus cetak PDF Periode
    public function cetakPeriode(Request $request)
    {
        $pdf = Pdf::loadView('pages.admin.generatereport.pdf_periode', [
            'bulan' => $request->bulan,
            'tahun' => $request->tahun
        ]);
        $pdf->setPaper('A4', 'portrait');
        return $pdf->stream('Laporan-Periode.pdf');
    }


    // --- BAGIAN REKAP ---

    // 1. Menampilkan halaman web HTML
    public function rekap(Request $request)
    {
        return view('pages.admin.generatereport.generaterekap', [
            'title' => 'APM | Laporan Rekap',
            'header' => 'Generate Report',
            'BreadCrumbs1' => 'Generate Report',
            'BreadCrumbs2' => 'Generate Rekap',
            'bulan' => $request->selectBulan,
            'tahun' => $request->selectTahun
        ]);
    }

    // 2. Fungsi khusus cetak PDF Rekap
    public function cetakRekap(Request $request)
    {
        $pdf = Pdf::loadView('pages.admin.generatereport.pdf_rekap', [
            'bulan' => $request->bulan,
            'tahun' => $request->tahun
        ]);
        $pdf->setPaper('A4', 'portrait');
        return $pdf->stream('Laporan-Rekap.pdf');
    }
}