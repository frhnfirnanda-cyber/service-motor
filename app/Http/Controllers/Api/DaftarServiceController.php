<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DaftarService;
use Illuminate\Http\Request;

class DaftarServiceController extends Controller
{
    public function index()
    {
        $data = DaftarService::with(['pelanggan', 'kendaraan'])->get();

        return response()->json([
            'status' => true,
            'message' => 'Daftar service pelanggan',
            'data' => $data
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_servis' => 'required|string|max:20|unique:daftar_services,id_servis',
            'no_plat' => 'required|string|exists:kendaraans,no_plat',
            'id_pelanggan' => 'required|string|exists:pelanggans,id_pelanggan',
            'keluhan_kendaraan' => 'required|string',
            'tanggal_servis' => 'required|date',
        ]);

        $daftarService = DaftarService::create($validated);
        $daftarService->load(['pelanggan', 'kendaraan']);

        return response()->json([
            'status' => true,
            'message' => 'Daftar service berhasil ditambahkan',
            'data' => $daftarService
        ], 201);
    }

    public function show($id)
    {
        $daftarService = DaftarService::with(['pelanggan', 'kendaraan'])->find($id);
        if (!$daftarService) {
            return response()->json(['status' => false, 'message' => 'Data daftar service tidak ditemukan'], 404);
        }

        return response()->json(['status' => true, 'data' => $daftarService], 200);
    }

    public function update(Request $request, $id)
    {
        $daftarService = DaftarService::find($id);
        if (!$daftarService) {
            return response()->json(['status' => false, 'message' => 'Data daftar service tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'no_plat' => 'required|string|exists:kendaraans,no_plat',
            'id_pelanggan' => 'required|string|exists:pelanggans,id_pelanggan',
            'keluhan_kendaraan' => 'required|string',
            'tanggal_servis' => 'required|date',
        ]);

        $daftarService->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Daftar service berhasil diperbarui',
            'data' => $daftarService
        ], 200);
    }

    public function destroy($id)
    {
        $daftarService = DaftarService::find($id);
        if (!$daftarService) {
            return response()->json(['status' => false, 'message' => 'Data daftar service tidak ditemukan'], 404);
        }

        $daftarService->delete();

        return response()->json(['status' => true, 'message' => 'Daftar service berhasil dihapus'], 200);
    }
}