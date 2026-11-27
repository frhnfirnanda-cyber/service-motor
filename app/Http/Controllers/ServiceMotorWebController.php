<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Kendaraan;
use App\Models\DaftarService;
use App\Models\DataService;
use App\Models\PembayaranService;
use Illuminate\Http\Request;

class ServiceMotorWebController extends Controller
{
    public function index()
    {
        $pelanggans = Pelanggan::orderBy('id_pelanggan')->get();
        $kendaraans = Kendaraan::orderBy('no_plat')->get();
        $daftarServices = DaftarService::with(['pelanggan', 'kendaraan'])->orderBy('id_servis')->get();
        $dataServices = DataService::with('daftarService')->latest()->get();
        $pembayaranServices = PembayaranService::with('daftarService')->latest()->get();

        return view('service-motor.index', compact(
            'pelanggans',
            'kendaraans',
            'daftarServices',
            'dataServices',
            'pembayaranServices'
        ));
    }

    public function storePelanggan(Request $request)
    {
        $validated = $request->validate([
            'id_pelanggan' => 'required|string|max:20|unique:pelanggans,id_pelanggan',
            'nama_lengkap' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'alamat_pelanggan' => 'required|string',
            'pekerjaan' => 'required|string|max:100',
        ]);

        Pelanggan::create($validated);

        return redirect()->route('service.index', ['#form-pelanggan'])
            ->with('success', 'Data pelanggan berhasil disimpan.');
    }

    public function storeKendaraan(Request $request)
    {
        $validated = $request->validate([
            'no_plat' => 'required|string|max:15|unique:kendaraans,no_plat',
            'jenis_kendaraan' => 'required|in:Matic,Manual Transmisi',
            'no_stnk' => 'required|string|max:30',
            'tahun_pembuatan' => 'required|digits:4',
            'nama_pemilik' => 'required|string|max:100',
            'warna_kendaraan' => 'required|string|max:30',
        ]);

        Kendaraan::create($validated);

        return redirect()->route('service.index', ['#form-kendaraan'])
            ->with('success', 'Data kendaraan berhasil disimpan.');
    }

    public function storeDaftarService(Request $request)
    {
        $validated = $request->validate([
            'id_servis' => 'required|string|max:20|unique:daftar_services,id_servis',
            'no_plat' => 'required|string|exists:kendaraans,no_plat',
            'id_pelanggan' => 'required|string|exists:pelanggans,id_pelanggan',
            'keluhan_kendaraan' => 'required|string',
            'tanggal_servis' => 'required|date',
        ]);

        DaftarService::create($validated);

        return redirect()->route('service.index', ['#form-daftar-service'])
            ->with('success', 'Daftar service berhasil disimpan.');
    }

    public function storeDataService(Request $request)
    {
        $validated = $request->validate([
            'id_servis' => 'required|string|exists:daftar_services,id_servis',
            'estimasi_service' => 'required|string|max:50',
            'nama_mekanik' => 'required|string|max:100',
            'sparepart_pengganti' => 'nullable|string',
        ]);

        DataService::create($validated);

        return redirect()->route('service.index', ['#form-data-service'])
            ->with('success', 'Data service berhasil disimpan.');
    }

    public function storePembayaranService(Request $request)
    {
        $validated = $request->validate([
            'id_servis' => 'required|string|exists:daftar_services,id_servis',
            'jumlah_biaya' => 'required|numeric|min:0',
            'jenis_pembayaran' => 'nullable|in:Cash / Tunai,Non Tunai',
            'keterangan' => 'nullable|string',
        ]);

        PembayaranService::create($validated);

        return redirect()->route('service.index', ['#form-pembayaran'])
            ->with('success', 'Pembayaran service berhasil disimpan.');
    }
}