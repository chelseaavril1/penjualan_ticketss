<?php

namespace App\Http\Controllers;

use App\Models\Jalur;
use App\Models\Pemesanan;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'jalur' => Jalur::count(),
            'user' => User::where('role', 'user')->count(),
            'pemesanan' => Pemesanan::count(),
            'need_review' => Pemesanan::where('metode_pembayaran', 'online_tf')
                ->where('status_pembayaran', 'submitted')
                ->where('status_verifikasi', 'pending')
                ->count(),
            'sedang_mendaki' => Pemesanan::where('status_pendakian', 'sedang_mendaki')->count(),
        ]);
    }
}
