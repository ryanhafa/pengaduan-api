<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return response()->json([
            'total'         => Pengaduan::count(),
            'menunggu'      => Pengaduan::where('status', 'menunggu')->count(),
            'diproses'      => Pengaduan::where('status', 'diproses')->count(),
            'selesai'       => Pengaduan::where('status', 'selesai')->count(),
            'ditolak'       => Pengaduan::where('status', 'ditolak')->count(),
            'total_warga'   => User::where('role', 'warga')->count(),
            'per_kategori'  => Pengaduan::selectRaw('kategori, count(*) as total')
                                ->groupBy('kategori')->get(),
        ]);
    }
}