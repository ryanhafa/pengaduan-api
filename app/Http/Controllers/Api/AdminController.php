<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\Balasan;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengaduan::with('user')->latest();

        if ($request->status)   $query->where('status', $request->status);
        if ($request->kategori) $query->where('kategori', $request->kategori);

        return response()->json($query->paginate(15));
    }

    public function updateStatus(Request $request, $id)
    {
        $data = $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai,ditolak',
        ]);
        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->update(['status' => $data['status']]);
        return response()->json($pengaduan);
    }

    public function balas(Request $request, $id)
    {
        $data = $request->validate(['isi' => 'required|string']);
        $balasan = Balasan::create([
            'pengaduan_id' => $id,
            'user_id'      => $request->user()->id,
            'isi'          => $data['isi'],
        ]);
        return response()->json($balasan, 201);
    }
}