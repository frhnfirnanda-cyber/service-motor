<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Service Motor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('service.index') }}">Service Motor</a>
        <div class="navbar-nav flex-row flex-wrap gap-2">
            <a class="nav-link" href="#form-pelanggan">Data Pelanggan</a>
            <a class="nav-link" href="#form-kendaraan">Data Kendaraan</a>
            <a class="nav-link" href="#form-daftar-service">Daftar Service</a>
            <a class="nav-link" href="#form-data-service">Data Service</a>
            <a class="nav-link" href="#form-pembayaran">Pembayaran Service</a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 1. DATA PELANGGAN --}}
    <div id="form-pelanggan" class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white fw-bold">1. Data Pelanggan</div>
        <div class="card-body">
            <form action="{{ route('pelanggan.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Id Pelanggan</label>
                        <input type="text" name="id_pelanggan" class="form-control" placeholder="Contoh: PLG-002" value="{{ old('id_pelanggan') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">No HP</label>
                        <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Alamat Pelanggan</label>
                        <input type="text" name="alamat_pelanggan" class="form-control" value="{{ old('alamat_pelanggan') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Pekerjaan</label>
                        <input type="text" name="pekerjaan" class="form-control" value="{{ old('pekerjaan') }}" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-3">Simpan Data Pelanggan</button>
            </form>

            <hr>
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Id Pelanggan</th>
                            <th>Nama Lengkap</th>
                            <th>No HP</th>
                            <th>Alamat</th>
                            <th>Pekerjaan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pelanggans as $p)
                            <tr>
                                <td>{{ $p->id_pelanggan }}</td>
                                <td>{{ $p->nama_lengkap }}</td>
                                <td>{{ $p->no_hp }}</td>
                                <td>{{ $p->alamat_pelanggan }}</td>
                                <td>{{ $p->pekerjaan }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 2. DATA KENDARAAN --}}
    <div id="form-kendaraan" class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white fw-bold">2. Data Kendaraan</div>
        <div class="card-body">
            <form action="{{ route('kendaraan.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">No Plat Kendaraan</label>
                        <input type="text" name="no_plat" class="form-control" placeholder="Contoh: BL 1122 CD" value="{{ old('no_plat') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label d-block">Jenis Kendaraan</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="jenis_kendaraan" id="jenisMatic" value="Matic" {{ old('jenis_kendaraan') == 'Matic' ? 'checked' : '' }} required>
                            <label class="form-check-label" for="jenisMatic">Matic</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="jenis_kendaraan" id="jenisManual" value="Manual Transmisi" {{ old('jenis_kendaraan') == 'Manual Transmisi' ? 'checked' : '' }}>
                            <label class="form-check-label" for="jenisManual">Manual Transmisi</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">No STNK</label>
                        <input type="text" name="no_stnk" class="form-control" value="{{ old('no_stnk') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tahun Pembuatan Kendaraan</label>
                        <input type="number" name="tahun_pembuatan" class="form-control" min="1980" max="2099" value="{{ old('tahun_pembuatan') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Nama Pemilik</label>
                        <input type="text" name="nama_pemilik" class="form-control" value="{{ old('nama_pemilik') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Warna Kendaraan</label>
                        <input type="text" name="warna_kendaraan" class="form-control" value="{{ old('warna_kendaraan') }}" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-3">Simpan Data Kendaraan</button>
            </form>

            <hr>
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No Plat</th>
                            <th>Jenis Kendaraan</th>
                            <th>No STNK</th>
                            <th>Tahun</th>
                            <th>Nama Pemilik</th>
                            <th>Warna</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kendaraans as $k)
                            <tr>
                                <td>{{ $k->no_plat }}</td>
                                <td>{{ $k->jenis_kendaraan }}</td>
                                <td>{{ $k->no_stnk }}</td>
                                <td>{{ $k->tahun_pembuatan }}</td>
                                <td>{{ $k->nama_pemilik }}</td>
                                <td>{{ $k->warna_kendaraan }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 3. DAFTAR SERVICE --}}
    <div id="form-daftar-service" class="card shadow-sm mb-4">
        <div class="card-header bg-success text-white fw-bold">3. Daftar Service</div>
        <div class="card-body">
            <form action="{{ route('daftar-service.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Id Servis Pelanggan</label>
                        <input type="text" name="id_servis" class="form-control" placeholder="Contoh: SRV-002" value="{{ old('id_servis') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">No Plat Kendaraan</label>
                        <select name="no_plat" class="form-select" required>
                            <option value="">-- Pilih No Plat --</option>
                            @foreach($kendaraans as $k)
                                <option value="{{ $k->no_plat }}" {{ old('no_plat') == $k->no_plat ? 'selected' : '' }}>
                                    {{ $k->no_plat }} ({{ $k->jenis_kendaraan }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Id Pelanggan</label>
                        <select id="select_id_pelanggan" name="id_pelanggan" class="form-select" required>
                            <option value="">-- Pilih Id Pelanggan --</option>
                            @foreach($pelanggans as $p)
                                <option value="{{ $p->id_pelanggan }}" data-nama="{{ $p->nama_lengkap }}" {{ old('id_pelanggan') == $p->id_pelanggan ? 'selected' : '' }}>
                                    {{ $p->id_pelanggan }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Nama Pelanggan (Otomatis)</label>
                        <input type="text" id="auto_nama_pelanggan" class="form-control bg-light" placeholder="Muncul otomatis setelah Id Pelanggan dipilih" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Keluhan Kendaraan</label>
                        <input type="text" name="keluhan_kendaraan" class="form-control" value="{{ old('keluhan_kendaraan') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Servis</label>
                        <input type="date" name="tanggal_servis" class="form-control" value="{{ old('tanggal_servis', date('Y-m-d')) }}" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-success mt-3">Simpan Daftar Service</button>
            </form>

            <hr>
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Id Servis</th>
                            <th>No Plat</th>
                            <th>Id Pelanggan</th>
                            <th>Nama Pelanggan</th>
                            <th>Keluhan</th>
                            <th>Tanggal Servis</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftarServices as $ds)
                            <tr>
                                <td>{{ $ds->id_servis }}</td>
                                <td>{{ $ds->no_plat }}</td>
                                <td>{{ $ds->id_pelanggan }}</td>
                                <td>{{ $ds->pelanggan->nama_lengkap ?? '-' }}</td>
                                <td>{{ $ds->keluhan_kendaraan }}</td>
                                <td>{{ $ds->tanggal_servis }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 4. DATA SERVICE --}}
    <div id="form-data-service" class="card shadow-sm mb-4">
        <div class="card-header bg-success text-white fw-bold">4. Data Service</div>
        <div class="card-body">
            <form action="{{ route('data-service.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Id Servis Pelanggan</label>
                        <select id="select_id_servis_data" name="id_servis" class="form-select" required>
                            <option value="">-- Pilih Id Servis Pelanggan --</option>
                            @foreach($daftarServices as $ds)
                                <option value="{{ $ds->id_servis }}" data-keluhan="{{ $ds->keluhan_kendaraan }}" {{ old('id_servis') == $ds->id_servis ? 'selected' : '' }}>
                                    {{ $ds->id_servis }} ({{ $ds->no_plat }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Keluhan Kendaraan (Otomatis)</label>
                        <input type="text" id="auto_keluhan_kendaraan" class="form-control bg-light" placeholder="Muncul otomatis setelah Id Servis Pelanggan dipilih" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Estimasi Service</label>
                        <input type="text" name="estimasi_service" class="form-control" placeholder="Contoh: 2 Jam" value="{{ old('estimasi_service') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Nama Mekanik</label>
                        <input type="text" name="nama_mekanik" class="form-control" value="{{ old('nama_mekanik') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Sparepart Pengganti</label>
                        <input type="text" name="sparepart_pengganti" class="form-control" value="{{ old('sparepart_pengganti') }}">
                    </div>
                </div>
                <button type="submit" class="btn btn-success mt-3">Simpan Data Service</button>
            </form>

            <hr>
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Id Servis</th>
                            <th>Keluhan Kendaraan</th>
                            <th>Estimasi Service</th>
                            <th>Nama Mekanik</th>
                            <th>Sparepart Pengganti</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dataServices as $dt)
                            <tr>
                                <td>{{ $dt->id_servis }}</td>
                                <td>{{ $dt->daftarService->keluhan_kendaraan ?? '-' }}</td>
                                <td>{{ $dt->estimasi_service }}</td>
                                <td>{{ $dt->nama_mekanik }}</td>
                                <td>{{ $dt->sparepart_pengganti ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 5. PEMBAYARAN SERVICE --}}
    <div id="form-pembayaran" class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white fw-bold">5. Pembayaran Service</div>
        <div class="card-body">
            <form action="{{ route('pembayaran-service.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Id Servis Pelanggan</label>
                        <select name="id_servis" class="form-select" required>
                            <option value="">-- Pilih Id Servis Pelanggan --</option>
                            @foreach($daftarServices as $ds)
                                <option value="{{ $ds->id_servis }}" {{ old('id_servis') == $ds->id_servis ? 'selected' : '' }}>
                                    {{ $ds->id_servis }} ({{ $ds->no_plat }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Jumlah Biaya Servis</label>
                        <input type="number" name="jumlah_biaya" class="form-control" min="0" step="any" value="{{ old('jumlah_biaya') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label d-block">Jenis Pembayaran (Opsional)</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="jenis_pembayaran" id="bayarCash" value="Cash / Tunai" {{ old('jenis_pembayaran') == 'Cash / Tunai' ? 'checked' : '' }}>
                            <label class="form-check-label" for="bayarCash">Cash / Tunai</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="jenis_pembayaran" id="bayarNonTunai" value="Non Tunai" {{ old('jenis_pembayaran') == 'Non Tunai' ? 'checked' : '' }}>
                            <label class="form-check-label" for="bayarNonTunai">Non Tunai</label>
                        </div>
                        <button type="button" class="btn btn-link btn-sm p-0 ms-1" onclick="clearPembayaran()">Reset</button>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control" value="{{ old('keterangan') }}">
                    </div>
                </div>
                <button type="submit" class="btn btn-dark mt-3">Simpan Pembayaran Service</button>
            </form>

            <hr>
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Id Servis</th>
                            <th>Jumlah Biaya Servis</th>
                            <th>Jenis Pembayaran</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pembayaranServices as $pb)
                            <tr>
                                <td>{{ $pb->id_servis }}</td>
                                <td>Rp {{ number_format($pb->jumlah_biaya, 0, ',', '.') }}</td>
                                <td>{{ $pb->jenis_pembayaran ?? '-' }}</td>
                                <td>{{ $pb->keterangan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    // Auto-fill Nama Pelanggan saat Id Pelanggan dipilih di Daftar Service
    const selectPelanggan = document.getElementById('select_id_pelanggan');
    const autoNamaPelanggan = document.getElementById('auto_nama_pelanggan');

    function isiNamaPelanggan() {
        const selectedOption = selectPelanggan.options[selectPelanggan.selectedIndex];
        autoNamaPelanggan.value = selectedOption ? (selectedOption.getAttribute('data-nama') || '') : '';
    }
    selectPelanggan.addEventListener('change', isiNamaPelanggan);
    isiNamaPelanggan();

    // Auto-fill Keluhan Kendaraan saat Id Servis dipilih di Data Service
    const selectServisData = document.getElementById('select_id_servis_data');
    const autoKeluhan = document.getElementById('auto_keluhan_kendaraan');

    function isiKeluhanKendaraan() {
        const selectedOption = selectServisData.options[selectServisData.selectedIndex];
        autoKeluhan.value = selectedOption ? (selectedOption.getAttribute('data-keluhan') || '') : '';
    }
    selectServisData.addEventListener('change', isiKeluhanKendaraan);
    isiKeluhanKendaraan();

    // Reset radio button opsional pada Pembayaran Service
    function clearPembayaran() {
        document.querySelectorAll('input[name="jenis_pembayaran"]').forEach(el => el.checked = false);
    }
</script>
</body>
</html>