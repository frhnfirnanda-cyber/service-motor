<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use Illuminate\Http\Request;

class KendaraanController extends Controller
{
    public function index()
    {
        return response()->json([
            'status' => true,
            'message' => 'Daftar data kendaraan',
            'data' => Kendaraan::all()
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_plat' => 'required|string|max:15|unique:kendaraans,no_plat',
            'jenis_kendaraan' => 'required|in:Matic,Manual Transmisi',
            'no_stnk' => 'required|string|max:30',
            'tahun_pembuatan' => 'required|digits:4',
            'nama_pemilik' => 'required|string|max:100',
            'warna_kendaraan' => 'required|string|max:30',
        ]);

        $kendaraan = Kendaraan::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data kendaraan berhasil disimpan',
            'data' => $kendaraan
        ], 201);
    }

    public function show($noPlat)
    {
        $kendaraan = Kendaraan::find($noPlat);
        if (!$kendaraan) {
            return response()->json(['status' => false, 'message' => 'Data kendaraan tidak ditemukan'], 404);
        }

        return response()->json(['status' => true, 'data' => $kendaraan], 200);
    }

    public function update(Request $request, $noPlat)
    {
        $kendaraan = Kendaraan::find($noPlat);
        if (!$kendaraan) {
            return response()->json(['status' => false, 'message' => 'Data kendaraan tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'jenis_kendaraan' => 'required|in:Matic,Manual Transmisi',
            'no_stnk' => 'required|string|max:30',
            'tahun_pembuatan' => 'required|digits:4',
            'nama_pemilik' => 'required|string|max:100',
            'warna_kendaraan' => 'required|string|max:30',
        ]);

        $kendaraan->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data kendaraan berhasil diperbarui',
            'data' => $kendaraan
        ], 200);
    }

    public function destroy($noPlat)
    {
        $kendaraan = Kendaraan::find($noPlat);
        if (!$kendaraan) {
            return response()->json(['status' => false, 'message' => 'Data kendaraan tidak ditemukan'], 404);
        }

        $kendaraan->delete();

        return response()->json(['status' => true, 'message' => 'Data kendaraan berhasil dihapus'], 200);
    }
}