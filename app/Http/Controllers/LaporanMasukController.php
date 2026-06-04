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
     * Mengambil Data untuk DataTables (AJAX) beserta Filternya
     */
    public function getDataLaporan(Request $request)
    {
        // 1. Inisialisasi Urutan Kolom
        $orderBy = 'pengaduan.id';
        switch ($request->input('order.0.column')){
            case 0: $orderBy = 'pengaduan.id'; break;
            case 1: $orderBy = 'pengaduan.tglpengaduan'; break;
            case 2: $orderBy = 'pengaduan.judul'; break;
            case 3: $orderBy = 'users.name'; break;
            case 4: $orderBy = 'kategoripengaduan.nama_kategori'; break;
            case 5: $orderBy = 'pengaduan.status'; break;
        }

        // 2. Query Dasar (Join Tabel)
        $data = DB::table('pengaduan')
                ->leftJoin('users', 'pengaduan.masyarakat_id', '=', 'users.id')
                ->leftJoin('kategoripengaduan', 'pengaduan.kategori_id', '=', 'kategoripengaduan.id')
                ->select('pengaduan.*', 'users.name', 'kategoripengaduan.nama_kategori');

        // Hitung total seluruh data tanpa filter apapun
        $recordsTotal = $data->count(); 

        // 3. LOGIKA FILTER DROPDOWN STATUS
        if ($request->has('status') && $request->status != '') {
            $data->where('pengaduan.status', $request->status);
        }

        // 4. LOGIKA FILTER DROPDOWN KATEGORI
        if ($request->has('kategori') && $request->kategori != '') {
            $data->where('kategoripengaduan.nama_kategori', $request->kategori);
        }

        // 5. LOGIKA FILTER PENCARIAN (Search Box DataTables)
        if ($request->input('search.value') != null) {
            $searchValue = strtolower($request->input('search.value'));
            $data->where(function($q) use($searchValue) {
                $q->whereRaw('LOWER(pengaduan.judul) like ?', ['%'. $searchValue .'%'])
                  ->orWhereRaw('LOWER(users.name) like ?', ['%'. $searchValue .'%'])
                  ->orWhereRaw('LOWER(kategoripengaduan.nama_kategori) like ?', ['%'. $searchValue .'%'])
                  ->orWhereRaw('LOWER(pengaduan.status) like ?', ['%'. $searchValue .'%']);
            });
        }

        // Hitung jumlah data setelah filter diterapkan (untuk info "Showing 1 to 10 of X entries")
        $recordsFiltered = $data->count(); 
        
        // 6. Pagination (Batas Data per Halaman)
        if ($request->input('length') != -1) {
            $data->skip($request->input('start'))->take($request->input('length'));
        }
        
        // 7. Eksekusi Pengambilan Data dengan Urutan
        $data = $data->orderBy($orderBy, $request->input('order.0.dir', 'asc'))->get();

        // 8. Kirim kembali dalam format JSON ke DataTables
        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }
}