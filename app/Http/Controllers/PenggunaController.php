<?php

namespace App\Http\Controllers;

use App\Models\LatihanApp;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenggunaController extends Controller
{
    public function pengguna()
    {
        $pengguna = LatihanApp::all();

        // $pengguna = DB::table('pengguna')->get();

        return view('daftar_pengguna', compact('pengguna'));
    }
}
