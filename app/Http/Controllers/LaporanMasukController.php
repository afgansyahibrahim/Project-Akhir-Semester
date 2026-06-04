<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanMasukController extends Controller
{
    /**
     * Menampilkan Halaman Awal Laporan Masuk
     */
    public function index()
    {
        return view('pages.admin.laporanmasuk.index', [
            'title' => 'APM | Laporan Masuk',
            'header' => 'Laporan Masuk',
            'BreadCrumbs1' => 'Laporan Masuk',
            'BreadCrumbs2' => 'Index'
        ]);
    }

    /**
     * Menampilkan Halaman Detail Laporan
     */
    public function detail($id)
    {
        return view('pages.admin.laporanmasuk.detail', [
            'title' => 'APM | Laporan Masuk',
            'header' => 'Laporan Masuk',
            'BreadCrumbs1' => 'Laporan Masuk',
            'BreadCrumbs2' => 'Detail',
            'id' => $id
        ]);
    }

    /**
     * Mengambil Data untuk DataTables (AJAX)
     */
    public function getDataLaporan(Request $request)
    {
        $orderBy = 'pengaduan.id';
        switch ($request->input('order.0.column')){
            case 0:
                $orderBy = 'pengaduan.tglpengaduan';
                break;
            case 1:
                $orderBy = 'pengaduan.judul';
                break;
            case 2:
                $orderBy = 'users.name';
                break;
            case 3:
                $orderBy = 'kategoripengaduan.nama_kategori';
                break;
            case 4:
                $orderBy = 'pengaduan.status';
                break;
        }

        // Ambil Data Relasi
        $data = DB::table('pengaduan')
                ->leftJoin('users', 'pengaduan.masyarakat_id', '=', 'users.id')
                ->leftJoin('kategoripengaduan', 'pengaduan.kategori_id', '=', 'kategoripengaduan.id')
                ->select('pengaduan.*', 'users.name', 'kategoripengaduan.nama_kategori');

        // Fungsi Filter Pencarian (Search)
        if($request->input('search.value') != null){
            $searchValue = strtolower($request->input('search.value'));
            $data = $data->where(function($q) use($searchValue){
                $q->whereRaw('LOWER(pengaduan.judul) like ?', ['%'. $searchValue .'%'])
                  ->orWhereRaw('LOWER(users.name) like ?', ['%'. $searchValue .'%'])
                  ->orWhereRaw('LOWER(kategoripengaduan.nama_kategori) like ?', ['%'. $searchValue .'%'])
                  ->orWhereRaw('LOWER(pengaduan.status) like ?', ['%'. $searchValue .'%']);
            });
        }

        // Hitung jumlah record yang terfilter sebelum dipotong pagination
        $recordsFiltered = $data->count(); 
        
        // Fitur Pagination (Next/Prev Page)
        if($request->input('length') != -1) {
            $data = $data->skip($request->input('start'))->take($request->input('length'));
        }
        
        $data = $data->orderBy($orderBy, $request->input('order.0.dir'))->get();
        
        // Hitung jumlah seluruh data murni
        $recordsTotal = DB::table('pengaduan')->count(); 

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }
}