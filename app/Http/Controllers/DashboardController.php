<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        return view('pages.admin.dashboard.index', [
            'title' => 'APM |Dashboard',
            'header' => 'Dashboard',
            'BreadCrumbs1' => 'Dashboard',
            'BreadCrumbs2' => 'Index'
        ]);
    }
}
