<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DataService;
use Illuminate\Http\Request;

class DataServiceController extends Controller
{
    public function index()
    {
        $data = DataService::with('daftarService')->get();

        return response()->json([
            'status' => true,
            'message' => 'Data pengerjaan service',
            'data' => $data
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_servis' => 'required|string|exists:daftar_services,id_servis',
            'estimasi_service' => 'required|string|max:50',
            'nama_mekanik' => 'required|string|max:100',
            'sparepart_pengganti' => 'nullable|string',
        ]);

        $dataService = DataService::create($validated);
        $dataService->load('daftarService');

        return response()->json([
            'status' => true,
            'message' => 'Data service berhasil disimpan',
            'data' => $dataService
        ], 201);
    }

    public function show($id)
    {
        $dataService = DataService::with('daftarService')->find($id);
        if (!$dataService) {
            return response()->json(['status' => false, 'message' => 'Data service tidak ditemukan'], 404);
        }

        return response()->json(['status' => true, 'data' => $dataService], 200);
    }

    public function update(Request $request, $id)
    {
        $dataService = DataService::find($id);
        if (!$dataService) {
            return response()->json(['status' => false, 'message' => 'Data service tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'id_servis' => 'required|string|exists:daftar_services,id_servis',
            'estimasi_service' => 'required|string|max:50',
            'nama_mekanik' => 'required|string|max:100',
            'sparepart_pengganti' => 'nullable|string',
        ]);

        $dataService->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data service berhasil diperbarui',
            'data' => $dataService
        ], 200);
    }

    public function destroy($id)
    {
        $dataService = DataService::find($id);
        if (!$dataService) {
            return response()->json(['status' => false, 'message' => 'Data service tidak ditemukan'], 404);
        }

        $dataService->delete();

        return response()->json(['status' => true, 'message' => 'Data service berhasil dihapus'], 200);
    }
}