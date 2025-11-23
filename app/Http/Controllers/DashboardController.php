<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Arsip;
use App\Models\Kategori;
use Illuminate\Support\Facades\Auth;


class DashboardController extends Controller
{
    public function index() {
        $user = Auth::user();
        if($user->role === 'admin' || $user->role === 'pimpinan'){
            $totalUser = User::count();
            $totalKategori = Kategori::count();
            $totalSuratMasuk = Arsip::where('tipe_surat', 'masuk')->count();
            $totalSuratKeluar = Arsip::where('tipe_surat', 'keluar')->count();
            return view('dashboard', compact('totalUser', 'totalKategori', 'totalSuratMasuk', 'totalSuratKeluar'));
        }else{
            $myTotalArsip = Arsip::where('user_id', $user->id)->count();
            return view('dashboard', compact('myTotalArsip'));
        }
    }
}
