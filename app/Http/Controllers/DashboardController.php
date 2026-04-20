<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrow;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Mengambil Data Grafik Peminjaman (Seperti Saham)
        $trendPeminjaman = Borrow::selectRaw('DATE(tanggal_pinjam) as date, COUNT(*) as total')
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->take(30)
            ->pluck('total', 'date');

        // 2. Mengambil Detail Siapa Saja yang Terlambat
        $detailTerlambat = Borrow::with(['student', 'book'])
            ->where('status', 'dipinjam')
            ->whereDate('tanggal_kembali', '<', now())
            ->get();

        // 3. Mengirim KEDUA data tersebut ke halaman View (Ini yang tadi terlewat)
        return view('dashboard', compact('trendPeminjaman', 'detailTerlambat'));
    }
}