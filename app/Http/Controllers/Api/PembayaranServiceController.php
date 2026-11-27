<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PembayaranService;
use Illuminate\Http\Request;

class PembayaranServiceController extends Controller
{
    public function index()
    {
        $data = PembayaranService::with('daftarService')->get();

        return response()->json([
            'status' => true,
            'message' => 'Data pembayaran service',
            'data' => $data
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_servis' => 'required|string|exists:daftar_services,id_servis',
            'jumlah_biaya' => 'required|numeric|min:0',
            'jenis_pembayaran' => 'nullable|in:Cash / Tunai,Non Tunai',
            'keterangan' => 'nullable|string',
        ]);

        $pembayaran = PembayaranService::create($validated);
        $pembayaran->load('daftarService');

        return response()->json([
            'status' => true,
            'message' => 'Pembayaran service berhasil disimpan',
            'data' => $pembayaran
        ], 201);
    }

    public function show($id)
    {
        $pembayaran = PembayaranService::with('daftarService')->find($id);
        if (!$pembayaran) {
            return response()->json(['status' => false, 'message' => 'Data pembayaran tidak ditemukan'], 404);
        }

        return response()->json(['status' => true, 'data' => $pembayaran], 200);
    }

    public function update(Request $request, $id)
    {
        $pembayaran = PembayaranService::find($id);
        if (!$pembayaran) {
            return response()->json(['status' => false, 'message' => 'Data pembayaran tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'id_servis' => 'required|string|exists:daftar_services,id_servis',
            'jumlah_biaya' => 'required|numeric|min:0',
            'jenis_pembayaran' => 'nullable|in:Cash / Tunai,Non Tunai',
            'keterangan' => 'nullable|string',
        ]);

        $pembayaran->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Pembayaran service berhasil diperbarui',
            'data' => $pembayaran
        ], 200);
    }

    public function destroy($id)
    {
        $pembayaran = PembayaranService::find($id);
        if (!$pembayaran) {
            return response()->json(['status' => false, 'message' => 'Data pembayaran tidak ditemukan'], 404);
        }

        $pembayaran->delete();

        return response()->json(['status' => true, 'message' => 'Pembayaran service berhasil dihapus'], 200);
    }
}