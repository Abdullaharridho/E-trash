<?php

use App\Http\Controllers\AkunPetugasController;
use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\HibahController;
use App\Http\Controllers\IuranController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\KasController;
use App\Http\Controllers\PengurusController;
use App\Http\Controllers\SampahController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\PemasukanController;
use App\Http\Controllers\PencairanSembakoController;
use App\Http\Controllers\PencairanSembakoPetugasController;
use App\Http\Controllers\PengangkatanController;
use App\Http\Controllers\PenggajianController;
use App\Http\Controllers\PengurusPencairanController;
use App\Http\Controllers\PengurusPenjualanController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PenjualanPetugasController;
use App\Http\Controllers\PetugasSaldoController;
use App\Http\Controllers\PetugasTransaksiPerumController;
use App\Http\Controllers\ProfileNewController;
use App\Http\Controllers\SaldoPengurusController;
use App\Http\Controllers\SembakoController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\TotalSaldoWargaController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\TransaksiPerumController;
use App\Http\Controllers\VerifPencairanController;
use App\Http\Controllers\VerifSembakoController;
use App\Http\Controllers\VisiMisiController;
use App\Http\Controllers\WargaController;
use App\Http\Controllers\WargaSaldoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortalController::class, 'tampil'])->name('portal.tampil');
Route::get('/portal_kegiatan', [PortalController::class, 'kegiatan'])->name('portal.kegiatan');
Route::get(
    '/layanan',
    [PortalController::class, 'layanan']
)->name('layanan');
Route::get(
    '/tentang',
    [PortalController::class, 'tentang']
)->name('tentang');

Route::middleware('auth')->group(function () {

    Route::get('/profilenew', [ProfileNewController::class, 'index'])
        ->name('profilenew.index');

    Route::patch('/profilenew', [ProfileNewController::class, 'update'])
        ->name('profilenew.update');
});

Route::middleware(['role:pengurus'])->group(function () {

    Route::get('/admin/dashboard', [DashboardAdminController::class, 'index'])->name('admin.index');
    Route::get('/pemasukan', [PemasukanController::class, 'index'])->name('pemasukan.index');
    Route::get('/pemasukan/tambah', [PemasukanController::class, 'create'])->name('pemasukan.tambah');
    Route::post('/pemasukan/store', [PemasukanController::class, 'store'])->name('pemasukan.store');

    Route::get('/kas', [KasController::class, 'index'])->name('kas.index');

    Route::get(
        '/penjualan_pengurus/{id}/edit',
        [PengurusPenjualanController::class, 'edit']
    )->name('penjualan_pengurus.edit');
    Route::delete(
        '/penjualan_pengurus/{id}',
        [PengurusPenjualanController::class, 'destroy']
    )->name('penjualan_pengurus.destroy');
    Route::put(
        '/penjualan_pengurus/{id}/update',
        [PengurusPenjualanController::class, 'update']
    )->name('penjualan_pengurus.update');
    Route::get(
        '/penjualan_pengurus',
        [PengurusPenjualanController::class, 'index']
    )->name('penjualan_pengurus.index');

    // form tambah
    Route::get(
        '/penjualan_pengurus/create',
        [PengurusPenjualanController::class, 'create']
    )->name('penjualan_pengurus.create');

    // simpan
    Route::post(
        '/penjualan_pengurus/store',
        [PengurusPenjualanController::class, 'store']
    )->name('penjualan_pengurus.store');


    Route::get(
        '/total-saldo-warga',
        [TotalSaldoWargaController::class, 'index']
    )->name('totalsaldowarga.index');

    Route::get(
        '/pengangkatan',
        [PengangkatanController::class, 'index']
    )->name('pengangkatan.index');


    Route::get(
        'pengangkatan/{id}/create',
        [PengangkatanController::class, 'create']
    )->name('pengangkatan.create');

    Route::get(
        '/visimisi',
        [VisiMisiController::class, 'index']
    )->name('visimisi.index');


    Route::get(
        '/visimisi/create',
        [VisiMisiController::class, 'create']
    )->name('visimisi.create');


    Route::post(
        '/visimisi/simpan',
        [VisiMisiController::class, 'store']
    )->name('visimisi.store');


    Route::get(
        '/visimisi{id}/edit',
        [VisiMisiController::class, 'edit']
    )->name('visimisi.edit');


    Route::put(
        '/updatevisimisi{id}',
        [VisiMisiController::class, 'update']
    )->name('visimisi.update');


    Route::delete(
        '/visimisi/delete{id}',
        [VisiMisiController::class, 'destroy']
    )->name('visimisi.destroy');


    Route::post(
        'pengangkatan/{id}',
        [PengangkatanController::class, 'store']
    )->name('pengangkatan.store');

    Route::get('/pemasukan/edit/{id}', [PemasukanController::class, 'edit'])->name('pemasukan.edit');
    Route::put('/pemasukan/update/{id}', [PemasukanController::class, 'update'])->name('pemasukan.update');

    Route::delete('/pemasukan/delete/{id}', [PemasukanController::class, 'destroy'])->name('pemasukan.delete');

    Route::get('/sembako', [SembakoController::class, 'index'])->name('sembako.index');
    Route::get('/sembako/tambah', [SembakoController::class, 'create'])->name('sembako.tambah');
    Route::post('/sembako/store', [SembakoController::class, 'store'])->name('sembako.store');

    Route::get('/sembako/edit/{id}', [SembakoController::class, 'edit'])->name('sembako.edit');
    Route::put('/sembako/update/{id}', [SembakoController::class, 'update'])->name('sembako.update');

    Route::delete('/sembako/delete/{id}', [SembakoController::class, 'destroy'])->name('sembako.delete');

    Route::get('/petugas', [PetugasController::class, 'index'])->name('petugas.index');
    Route::get('/petugas/tambah', [PetugasController::class, 'tambah'])->name('petugas.tambah');
    Route::post('/petugas/simpan', [PetugasController::class, 'simpan'])->name('petugas.simpan');
    Route::get('/petugas/edit/{id}', [PetugasController::class, 'edit'])->name('petugas.edit');
    Route::put('/petugas/update/{id}', [PetugasController::class, 'update'])->name('petugas.update');
    Route::delete('/petugas/hapus/{id}', [PetugasController::class, 'hapus'])->name('petugas.hapus');

    Route::get('/pengurus', [PengurusController::class, 'index'])->name('pengurus.index');
    Route::get('/pengurus/tambah', [PengurusController::class, 'tambah'])->name('pengurus.tambah');
    Route::post('/pengurus/simpan', [PengurusController::class, 'simpan'])->name('pengurus.simpan');
    Route::get('/pengurus/edit/{id}', [PengurusController::class, 'edit'])->name('pengurus.edit');
    Route::put('/pengurus/update/{id}', [PengurusController::class, 'update'])->name('pengurus.update');
    Route::delete('/pengurus/hapus/{id}', [PengurusController::class, 'hapus'])->name('pengurus.hapus');

    Route::get(
        '/pengurus/verifikasi-pencairan_saldo',
        [VerifPencairanController::class, 'index']
    )->name('verifpencairan.index');


    Route::post(
        '/pengurus/verifikasi-pencairan_saldo/{id}/setujui',
        [VerifPencairanController::class, 'setujui']
    )->name('verifpencairan.setujui');


    Route::post(
        '/pengurus/verifikasi-pencairan_saldo/{id}/tolak',
        [VerifPencairanController::class, 'tolak']
    )->name('verifpencairan.tolak');

    Route::get('/sampah', [SampahController::class, 'index'])->name('sampah.index');
    Route::get('/sampah/tambah', [SampahController::class, 'tambah'])->name('sampah.tambah');
    Route::post('/sampah/simpan', [SampahController::class, 'simpan'])->name('sampah.simpan');
    Route::get('/sampah/edit/{id}', [SampahController::class, 'edit'])->name('sampah.edit');
    Route::put('/sampah/update/{id}', [SampahController::class, 'update'])->name('sampah.update');
    Route::delete('/sampah/hapus/{id}', [SampahController::class, 'hapus'])->name('sampah.hapus');

    Route::get('/jabatan', [JabatanController::class, 'index'])->name('jabatan.index');
    Route::post('/jabatan', [JabatanController::class, 'store'])->name('jabatan.store');
    Route::put('/jabatan/{id}', [JabatanController::class, 'update'])->name('jabatan.update');
    Route::delete('/jabatan/{id}', [JabatanController::class, 'destroy'])->name('jabatan.destroy');

    Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan.index');
    Route::get('/kegiatan/tambah', [KegiatanController::class, 'tambah'])->name('kegiatan.tambah');
    Route::post('/kegiatan/simpan', [KegiatanController::class, 'simpan'])->name('kegiatan.simpan');
    Route::get('/kegiatan/edit/{id}', [KegiatanController::class, 'edit'])->name('kegiatan.edit');
    Route::put('/kegiatan/update/{id}', [KegiatanController::class, 'update'])->name('kegiatan.update');
    Route::delete('/kegiatan/hapus/{id}', [KegiatanController::class, 'hapus'])->name('kegiatan.hapus');

    Route::get('/hibah', [HibahController::class, 'index'])->name('hibah.index');
    Route::get(
        '/hibah/edit/{id}',
        [HibahController::class, 'edit']
    )->name('hibah.edit');

    Route::put(
        '/hibah/update/{id}',
        [HibahController::class, 'update']
    )->name('hibah.update');

    Route::get(
        '/pengurus/saldo',
        [SaldoPengurusController::class, 'index']
    )->name('saldo_pengurus.index');

    Route::get(
        '/pengurus/pencairan',
        [PengurusPencairanController::class, 'index']
    )->name('pencairan.index');

    Route::get(
        '/pengurus/pencairan/{id}',
        [PengurusPencairanController::class, 'detail']
    )->name('pencairan.detail');

    Route::put(
        '/pengurus/pencairan/{id}/setujui',
        [PengurusPencairanController::class, 'setujui']
    )->name('pencairan.setujui');

    Route::put(
        '/pengurus/pencairan/{id}/tolak',
        [PengurusPencairanController::class, 'tolak']
    )->name('pencairan.tolak');
    Route::get(
        '/pencairan/{id}/edit',
        [PengurusPencairanController::class, 'edit']
    )->name('pencairan.edit');

    Route::put(
        '/pencairan/{id}',
        [PengurusPencairanController::class, 'update']
    )->name('pencairan.update');
    Route::get(
    '/saldo/pengurus/pencairan',
    [SaldoPengurusController::class,'formPencairan']
)->name('saldo_pengurus.formPencairan');

Route::post(
    '/saldo/pengurus/pencairan',
    [SaldoPengurusController::class,'ajukanPencairan']
)->name('saldo_pengurus.ajukanPencairan');
 Route::get('/penguruspenukaransembako',[SaldoPengurusController::class, 'sembako'])->name('saldo_pengurus.sembako');
    Route::get('/penguruspenukaransembako/create',
            [SaldoPengurusController::class, 'createSembako']
        )->name('saldo_pengurus.sembako.create');

        Route::post(
            '/penguruspenukaransembako/store',
            [SaldoPengurusController::class, 'storeSembako']
        )->name('saldo_pengurus.sembako.store');



    Route::get(
        '/pengurus/pengeluaran',
        [TransaksiPerumController::class, 'index']
    )->name('transaksi-perum.index');

    Route::get(
        '/pengurus/pengeluaran/tambah',
        [TransaksiPerumController::class, 'tambah']
    )->name('transaksi-perum.tambah');

    Route::post(
        '/pengurus/pengeluaran/simpan',
        [TransaksiPerumController::class, 'simpan']
    )->name('transaksi-perum.simpan');

    Route::get(
        '/pengurus/pengeluaran/edit/{id}',
        [TransaksiPerumController::class, 'edit']
    )->name('transaksi-perum.edit');

    Route::put(
        '/pengurus/pengeluaran/update/{id}',
        [TransaksiPerumController::class, 'update']
    )->name('transaksi-perum.update');

    Route::delete(
        '/pengurus/pengeluaran/hapus/{id}',
        [TransaksiPerumController::class, 'hapus']
    )->name('transaksi-perum.hapus');

    Route::get(
        '/pengurus/pengeluaran/print',
        [TransaksiPerumController::class, 'cetak']
    )->name('transaksi-perum.cetak');

     Route::get('/stok-sembako', [StokController::class, 'index'])
        ->name('stok.index');

    Route::get('/stok-sembako/tambah', [StokController::class, 'create'])
        ->name('stok.create');

    Route::post('/stok-sembako/store', [StokController::class, 'store'])
        ->name('stok.store');

    Route::get('/stok-sembako/{id}', [StokController::class, 'show'])
        ->name('stok.show');

    Route::delete('/stok-sembako/{id}', [StokController::class, 'destroy'])
        ->name('stok.delete');

    Route::get('/penggajian', [PenggajianController::class, 'index'])->name('penggajian.index');
    Route::get('/penggajian/tambah', [PenggajianController::class, 'tambah'])->name('penggajian.tambah');
    Route::post('/penggajian/simpan', [PenggajianController::class, 'simpan'])->name('penggajian.simpan');
    Route::get('/penggajian/edit/{id}', [PenggajianController::class, 'edit'])->name('penggajian.edit');
    Route::put('/penggajian/update/{id}', [PenggajianController::class, 'update'])->name('penggajian.update');
    Route::put('/penggajian/bayar/{id}', [PenggajianController::class, 'bayar'])->name('penggajian.bayar');
    Route::delete('/penggajian/hapus/{id}', [PenggajianController::class, 'hapus'])->name('penggajian.hapus');

    Route::get('/verif-sembako', [VerifSembakoController::class, 'index'])
        ->name('verif-sembako.index');

    Route::post('/verif-sembako/{id}/approve', [VerifSembakoController::class, 'approve'])
        ->name('verif-sembako.approve');

    Route::post('/verif-sembako/{id}/reject', [VerifSembakoController::class, 'reject'])
        ->name('verif-sembako.reject');


    Route::get(
        '/iuran',
        [IuranController::class, 'index']
    )->name('iuran.index');

    Route::get(
        '/iuran/tambah',
        [IuranController::class, 'tambah']
    )->name('iuran.tambah');

    Route::post(
        '/iuran/simpan',
        [IuranController::class, 'simpan']
    )->name('iuran.simpan');

    Route::get(
        '/iuran/edit/{id}',
        [IuranController::class, 'edit']
    )->name('iuran.edit');

    Route::put(
        '/iuran/update/{id}',
        [IuranController::class, 'update']
    )->name('iuran.update');

    Route::delete(
        '/iuran/hapus/{id}',
        [IuranController::class, 'hapus']
    )->name('iuran.hapus');

    Route::get(
        '/iuran/detail/{id}',
        [IuranController::class, 'detail']
    )->name('iuran.detail');
});


Route::middleware(['auth', 'role:warga'])->group(function () {

    Route::get('/dashboard/warga', [WargaController::class, 'index'])
        ->name('warga.dashboard');


    Route::get('/penjualan_Warga', [PenjualanController::class, 'index'])
        ->name('penjualan.index');

    Route::get('/penjualan_Warga/tambah', [PenjualanController::class, 'tambah'])
        ->name('penjualan.tambah');

    Route::post('/penjualan_Warga/simpan', [PenjualanController::class, 'simpan'])
        ->name('penjualan.simpan');

    Route::get('/penjualan_Warga/edit/{id}', [PenjualanController::class, 'edit'])
        ->name('penjualan.edit');

    Route::put('/penjualan_Warga/update/{id}', [PenjualanController::class, 'update'])
        ->name('penjualan.update');

    Route::get(
        '/warga/saldo',
        [WargaSaldoController::class, 'index']
    )->name('warga.saldo');

    Route::get(
        '/saldo/pencairan',
        [WargaSaldoController::class, 'formPencairan']
    )->name('saldo.form');

    Route::post(
        '/saldo/pencairan',
        [WargaSaldoController::class, 'ajukanPencairan']
    )->name('saldo.ajukan');

    Route::get(
        '/iuranwarga',
        [IuranController::class, 'tagihanWarga']
    )->name('warga.iuran');
    Route::post(
        '/warga/iuran/bayar/{id}',
        [IuranController::class, 'bayarWarga']
    )->name('warga.iuran.bayar');

    Route::get('/pencairan-sembako', [PencairanSembakoController::class, 'index'])
        ->name('pencairan-sembako.index');

    Route::get('/pencairan-sembako/create', [PencairanSembakoController::class, 'create'])
        ->name('pencairan-sembako.create');

    Route::post('/pencairan-sembako', [PencairanSembakoController::class, 'store'])
        ->name('pencairan-sembako.store');
});


Route::middleware(['auth', 'role:petugas'])->group(function () {

    Route::get(
        '/dashboard/petugas',
        [AkunPetugasController::class, 'index']
    )->name('petugas.dashboard');

    Route::get('/pencairan-sembako/petugas', [PencairanSembakoPetugasController::class, 'index'])
        ->name('petugassembako.index');

    Route::get('/pencairan-sembako/petugas/create', [PencairanSembakoPetugasController::class, 'create'])
        ->name('petugassembako.create');

    Route::post('/pencairan-sembako/petugas/store', [PencairanSembakoPetugasController::class, 'store'])
        ->name('petugassembako.store');

    // Daftar transaksi
    Route::get(
        '/petugas/transaksi',
        [TransaksiController::class, 'index']
    )->name('transaksi.index');

    // Detail transaksi
    Route::get(
        '/petugas/transaksi/{id}',
        [TransaksiController::class, 'detail']
    )->name('transaksi.detail');

    // Form proses pengambilan
    Route::get(
        '/petugas/transaksi/{id}/proses',
        [TransaksiController::class, 'proses']
    )->name('transaksi.proses');

    // Simpan proses pengambilan
    Route::get(
        '/penjualan',
        [PenjualanPetugasController::class, 'index']
    )->name('petugas.penjualan.index');


    Route::get(
        '/penjualan/tambah',
        [PenjualanPetugasController::class, 'tambah']
    )->name('petugas.penjualan.tambah');


    Route::post(
        '/penjualan/simpan',
        [PenjualanPetugasController::class, 'simpan']
    )->name('petugas.penjualan.simpan');


    Route::get(
        '/penjualan/{id}/edit',
        [PenjualanPetugasController::class, 'edit']
    )->name('petugas.penjualan.edit');


    Route::put(
        '/penjualan/{id}/update',
        [PenjualanPetugasController::class, 'update']
    )->name('petugas.penjualan.update');

    Route::put(
        '/petugas/transaksi/{id}/proses',
        [TransaksiController::class, 'simpanProses']
    )->name('transaksi.simpanProses');


    Route::get(
        '/pengeluaran',
        [PetugasTransaksiPerumController::class, 'index']
    )->name('petugas-pengeluaran.index');

    Route::get(
        '/pengeluaran/tambah',
        [PetugasTransaksiPerumController::class, 'tambah']
    )->name('petugas-pengeluaran.tambah');

    Route::post(
        '/pengeluaran/simpan',
        [PetugasTransaksiPerumController::class, 'simpan']
    )->name('petugas-pengeluaran.simpan');

    Route::get(
        '/pengeluaran/edit/{id}',
        [PetugasTransaksiPerumController::class, 'edit']
    )->name('petugas-pengeluaran.edit');

    Route::put(
        '/pengeluaran/update/{id}',
        [PetugasTransaksiPerumController::class, 'update']
    )->name('petugas-pengeluaran.update');

    Route::delete(
        '/pengeluaran/hapus/{id}',
        [PetugasTransaksiPerumController::class, 'hapus']
    )->name('petugas-pengeluaran.hapus');

    Route::get(
        '/pengeluaran/print',
        [PetugasTransaksiPerumController::class, 'print']
    )->name('petugas-pengeluaran.print');


    Route::get(
        '/saldo',
        [PetugasSaldoController::class, 'index']
    )->name('petugas.saldo');
    Route::get(
        '/pencairan/create',
        [PetugasSaldoController::class, 'create']
    )->name('petugas.pencairan.create');


    Route::post(
        '/pencairan',
        [PetugasSaldoController::class, 'store']
    )->name('petugas.pencairan.store');


    Route::get(
        '/petugas/iuran',
        [IuranController::class, 'tagihanPetugas']
    )->name('petugas.iuran');

    // Bayar iuran
    Route::post(
        '/petugas/iuran/bayar/{id}',
        [IuranController::class, 'bayar']
    )->name('iuran.bayar');
});




Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
