<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengaduan::where('user_id', $request->user()->id);

        if ($request->status) $query->where('status', $request->status);

        return response()->json($query->latest()->paginate(10));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul'     => 'required|string|max:200',
            'isi'       => 'required|string',
            'kategori'  => 'required|in:infrastruktur,layanan,keamanan,lainnya',
            'lokasi'    => 'required|string|max:200',
            'foto'      => 'nullable|image|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('foto', 'public');
        }

        $pengaduan = Pengaduan::create([
            'user_id'  => $request->user()->id,
            'judul'    => $data['judul'],
            'isi'      => $data['isi'],
            'kategori' => $data['kategori'],
            'lokasi'   => $data['lokasi'],
            'foto'     => $fotoPath,
            'status'   => 'menunggu',
        ]);

        return response()->json($pengaduan, 201);
    }

    public function show(Request $request, $id)
    {
        $query = Pengaduan::with('balasans.user');

        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }

        return response()->json($query->findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $pengaduan = Pengaduan::where('user_id', $request->user()->id)
            ->where('status', 'menunggu')
            ->findOrFail($id);

        $data = $request->validate([
            'judul'    => 'sometimes|string|max:200',
            'isi'      => 'sometimes|string',
            'kategori' => 'sometimes|in:infrastruktur,layanan,keamanan,lainnya',
            'lokasi'   => 'sometimes|string|max:200',
        ]);

        $pengaduan->update($data);
        return response()->json($pengaduan);
    }

    public function destroy(Request $request, $id)
    {
        $pengaduan = Pengaduan::where('user_id', $request->user()->id)->findOrFail($id);
        if ($pengaduan->foto) Storage::disk('public')->delete($pengaduan->foto);
        $pengaduan->delete();
        return response()->json(['message' => 'Berhasil dihapus']);
    }
}