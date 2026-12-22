<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public Frontend Routes
Route::get('/', [\App\Http\Controllers\PublicController::class, 'index'])->name('public.home');
Route::get('/statistik', [\App\Http\Controllers\PublicController::class, 'statistik'])->name('public.statistik');
Route::get('/pengumuman-publik', [\App\Http\Controllers\PublicController::class, 'pengumuman'])->name('public.pengumuman');
Route::get('/agenda-publik', [\App\Http\Controllers\PublicController::class, 'agenda'])->name('public.agenda');
Route::get('/transparansi-kas', [\App\Http\Controllers\PublicController::class, 'transparansi'])->name('public.transparansi');
Route::get('/bank-sampah', [\App\Http\Controllers\PublicController::class, 'bankSampah'])->name('public.bank-sampah');
Route::get('/berita', [\App\Http\Controllers\PublicController::class, 'berita'])->name('public.berita');
Route::get('/berita/{slug}', [\App\Http\Controllers\PublicController::class, 'beritaShow'])->name('public.berita.show');
Route::get('/umkm-publik', [\App\Http\Controllers\PublicController::class, 'umkm'])->name('public.umkm');


Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::resource('users', \App\Http\Controllers\Superadmin\UserController::class);
    Route::post('users/{user}/reset-password', [\App\Http\Controllers\Superadmin\UserController::class, 'resetPassword'])->name('users.reset-password');
    // Pengaturan & Log (Superadmin)
    Route::get('/settings', [\App\Http\Controllers\Superadmin\SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings/update', [\App\Http\Controllers\Superadmin\SettingController::class, 'update'])->name('settings.update');
    Route::put('/settings/rt-profile', [\App\Http\Controllers\Superadmin\SettingController::class, 'updateRtProfile'])->name('settings.rt-profile');
    Route::put('/settings/maintenance', [\App\Http\Controllers\Superadmin\SettingController::class, 'updateMaintenanceMode'])->name('settings.maintenance');
    
    // Backup DB
    Route::get('/backup', [\App\Http\Controllers\Superadmin\BackupController::class, 'index'])->name('backup.index');
    Route::post('/backup', [\App\Http\Controllers\Superadmin\BackupController::class, 'store'])->name('backup.store');
    Route::get('/backup/{backup}/download', [\App\Http\Controllers\Superadmin\BackupController::class, 'download'])->name('backup.download');
    Route::delete('/backup/{backup}', [\App\Http\Controllers\Superadmin\BackupController::class, 'destroy'])->name('backup.destroy');
    
    // Log Aktivitas
    Route::get('/log', [\App\Http\Controllers\Superadmin\LogAktivitasController::class, 'index'])->name('log.index');
    
    // Bank Sampah Kategori (Master Data)
    Route::resource('bank-sampah-kategori', \App\Http\Controllers\Admin\BankSampahKategoriController::class)->except(['show', 'create', 'edit']);
});

Route::middleware(['auth', 'role:bendahara|bendahara_rt'])->prefix('bendahara')->name('bendahara.')->group(function () {
    Route::resource('jenis-iuran', \App\Http\Controllers\Bendahara\JenisIuranController::class);
    Route::resource('periode', \App\Http\Controllers\Bendahara\PeriodeController::class);
    
    Route::get('tagihan', [\App\Http\Controllers\Bendahara\TagihanController::class, 'index'])->name('tagihan.index');
    Route::post('tagihan/generate', [\App\Http\Controllers\Bendahara\TagihanController::class, 'generate'])->name('tagihan.generate');
    
    Route::resource('pembayaran', \App\Http\Controllers\Bendahara\PembayaranController::class);
    Route::post('pembayaran/{pembayaran}/approve', [\App\Http\Controllers\Bendahara\PembayaranController::class, 'approve'])->name('pembayaran.approve');
    Route::post('pembayaran/{pembayaran}/reject', [\App\Http\Controllers\Bendahara\PembayaranController::class, 'reject'])->name('pembayaran.reject');
    
    Route::resource('pengeluaran', \App\Http\Controllers\Bendahara\PengeluaranController::class);
    
    Route::get('laporan', [\App\Http\Controllers\Bendahara\LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/export', [\App\Http\Controllers\Bendahara\LaporanController::class, 'exportPdf'])->name('laporan.export');
});

Route::middleware(['auth', 'role:admin|bendahara|bendahara_rt|superadmin|warga'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('warga/export', [\App\Http\Controllers\Admin\WargaController::class, 'exportPdf'])->name('warga.export');
    Route::post('warga/{warga}/verifikasi', [\App\Http\Controllers\Admin\WargaController::class, 'verifikasi'])->name('warga.verifikasi');
    Route::resource('warga', \App\Http\Controllers\Admin\WargaController::class);

    // Menu Kartu Keluarga (KK) & Arsip Dokumen Warga
    Route::get('kartu-keluarga', [\App\Http\Controllers\Admin\KartuKeluargaController::class, 'index'])->name('kartu-keluarga.index');
    Route::get('kartu-keluarga/check/{no_kk}', [\App\Http\Controllers\Admin\KartuKeluargaController::class, 'checkKk'])->name('kartu-keluarga.check');
    Route::get('kartu-keluarga/{no_kk}', [\App\Http\Controllers\Admin\KartuKeluargaController::class, 'show'])->name('kartu-keluarga.show');
    Route::get('kartu-keluarga/{no_kk}/cetak', [\App\Http\Controllers\Admin\KartuKeluargaController::class, 'cetak'])->name('kartu-keluarga.cetak');
    Route::post('kartu-keluarga/{no_kk}/dokumen', [\App\Http\Controllers\Admin\KartuKeluargaController::class, 'uploadDokumen'])->name('kartu-keluarga.dokumen.upload');
    Route::get('kartu-keluarga/dokumen/{id}/download', [\App\Http\Controllers\Admin\KartuKeluargaController::class, 'downloadDokumen'])->name('kartu-keluarga.dokumen.download');
    Route::delete('kartu-keluarga/dokumen/{id}', [\App\Http\Controllers\Admin\KartuKeluargaController::class, 'destroyDokumen'])->name('kartu-keluarga.dokumen.destroy');
});

// Master Data Demografi (Superadmin Only)
Route::middleware(['auth', 'role:superadmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('master', [\App\Http\Controllers\Admin\MasterDataController::class, 'index'])->name('master.index');
    Route::post('master', [\App\Http\Controllers\Admin\MasterDataController::class, 'store'])->name('master.store');
    Route::put('master/{type}/{id}', [\App\Http\Controllers\Admin\MasterDataController::class, 'update'])->name('master.update');
    Route::delete('master/{type}/{id}', [\App\Http\Controllers\Admin\MasterDataController::class, 'destroy'])->name('master.destroy');

    // Master Banner Halaman Depan
    Route::post('master-banner', [\App\Http\Controllers\Admin\MasterDataController::class, 'storeBanner'])->name('master.banner.store');
    Route::put('master-banner/{banner}', [\App\Http\Controllers\Admin\MasterDataController::class, 'updateBanner'])->name('master.banner.update');
    Route::delete('master-banner/{banner}', [\App\Http\Controllers\Admin\MasterDataController::class, 'destroyBanner'])->name('master.banner.destroy');
});


Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('pengumuman', \App\Http\Controllers\Admin\PengumumanController::class);
    Route::resource('berita', \App\Http\Controllers\Admin\BeritaController::class);
    Route::resource('pengurus', \App\Http\Controllers\Admin\PengurusController::class)->parameters(['pengurus' => 'pengurus']);
    Route::resource('agenda', \App\Http\Controllers\Admin\AgendaController::class);
    Route::resource('surat', \App\Http\Controllers\Admin\SuratController::class)->only(['index', 'update']);
    Route::resource('aspirasi', \App\Http\Controllers\Admin\AspirasiController::class)->only(['index', 'update']);
    Route::resource('umkm', \App\Http\Controllers\Admin\UmkmController::class)->only(['index', 'update']);
    Route::resource('aset', \App\Http\Controllers\Admin\AsetController::class);
    Route::resource('peminjaman-aset', \App\Http\Controllers\Admin\PeminjamanAsetController::class)->only(['index', 'update']);
    Route::resource('posyandu', \App\Http\Controllers\Admin\PosyanduController::class);
    Route::post('posyandu/{posyandu}/peserta', [\App\Http\Controllers\Admin\PosyanduController::class, 'storePeserta'])->name('posyandu.peserta.store');
    Route::put('posyandu/peserta/{peserta}', [\App\Http\Controllers\Admin\PosyanduController::class, 'updatePeserta'])->name('posyandu.peserta.update');
    Route::delete('posyandu/peserta/{peserta}', [\App\Http\Controllers\Admin\PosyanduController::class, 'destroyPeserta'])->name('posyandu.peserta.destroy');
    Route::resource('ronda', \App\Http\Controllers\Admin\RondaController::class);
    Route::post('ronda/{ronda}/petugas', [\App\Http\Controllers\Admin\RondaController::class, 'storePetugas'])->name('ronda.petugas.store');
    Route::put('ronda/petugas/{petugas}', [\App\Http\Controllers\Admin\RondaController::class, 'updatePetugasStatus'])->name('ronda.petugas.update');
    Route::delete('ronda/petugas/{petugas}', [\App\Http\Controllers\Admin\RondaController::class, 'destroyPetugas'])->name('ronda.petugas.destroy');
    Route::resource('kegiatan', \App\Http\Controllers\Admin\KegiatanController::class);
    
    // Rukem Admin
    Route::resource('rukem', \App\Http\Controllers\Admin\RukemController::class)->except(['create', 'show', 'edit']);
    Route::put('rukem-booking/{booking}', [\App\Http\Controllers\Admin\RukemController::class, 'updateBooking'])->name('rukem-booking.update');
});

Route::middleware(['auth', 'role:bendahara|admin'])->prefix('admin')->name('admin.')->group(function () {
    // Bank Sampah (Operasional & Pemantauan)
    Route::resource('setoran', \App\Http\Controllers\Admin\SetoranSampahController::class)->except(['show']);
    Route::get('penarikan', [\App\Http\Controllers\Admin\PenarikanBankSampahController::class, 'index'])->name('penarikan.index');
    Route::put('penarikan/{penarikan}', [\App\Http\Controllers\Admin\PenarikanBankSampahController::class, 'update'])->name('penarikan.update');
    Route::get('bank-sampah-laporan', [\App\Http\Controllers\PublicController::class, 'bankSampah'])->name('bank-sampah.laporan');
    
});

Route::middleware(['auth', 'role:superadmin|admin'])->prefix('admin')->name('admin.')->group(function () {
    // Koperasi Admin
    Route::get('koperasi', [\App\Http\Controllers\Admin\KoperasiController::class, 'index'])->name('koperasi.index');
    Route::post('koperasi/simpanan', [\App\Http\Controllers\Admin\KoperasiController::class, 'simpananStore'])->name('koperasi.simpanan.store');
    Route::put('koperasi/pinjaman/{pinjaman}', [\App\Http\Controllers\Admin\KoperasiController::class, 'pinjamanUpdate'])->name('koperasi.pinjaman.update');
    Route::post('koperasi/bunga', [\App\Http\Controllers\Admin\KoperasiController::class, 'updateBunga'])->name('koperasi.bunga.update');
    Route::put('koperasi/cicilan/{cicilan}', [\App\Http\Controllers\Admin\KoperasiController::class, 'cicilanUpdate'])->name('koperasi.cicilan.update');


});

Route::middleware(['auth', 'role:warga|bendahara'])->prefix('warga')->name('warga.')->group(function () {
    Route::get('surat', [\App\Http\Controllers\Warga\SuratController::class, 'index'])->name('surat.index');
    Route::post('surat', [\App\Http\Controllers\Warga\SuratController::class, 'store'])->name('surat.store');
    Route::get('surat/{surat}/download', [\App\Http\Controllers\Warga\SuratController::class, 'download'])->name('surat.download');
    Route::resource('aspirasi', \App\Http\Controllers\Warga\AspirasiController::class)->only(['index', 'store']);
    Route::post('pembayaran/{tagihan}', [\App\Http\Controllers\Warga\PembayaranController::class, 'store'])->name('pembayaran.store');
    Route::resource('umkm', \App\Http\Controllers\Warga\UmkmController::class);
    
    // Bank Sampah Warga
    Route::resource('setoran', \App\Http\Controllers\Warga\SetoranSampahController::class)->only(['index']);
    Route::post('setoran/tarik-saldo', [\App\Http\Controllers\Warga\SetoranSampahController::class, 'tarikSaldo'])->name('setoran.tarik-saldo');
    
    // Koperasi Warga
    Route::get('koperasi', [\App\Http\Controllers\Warga\KoperasiController::class, 'index'])->name('koperasi.index');
    Route::post('koperasi/daftar', [\App\Http\Controllers\Warga\KoperasiController::class, 'daftar'])->name('koperasi.daftar');
    Route::post('koperasi/pinjaman', [\App\Http\Controllers\Warga\KoperasiController::class, 'pinjamanStore'])->name('koperasi.pinjaman.store');
    Route::post('koperasi/cicilan', [\App\Http\Controllers\Warga\KoperasiController::class, 'cicilanStore'])->name('koperasi.cicilan.store');

    // Posyandu Warga
    Route::get('posyandu', [\App\Http\Controllers\Warga\PosyanduController::class, 'index'])->name('posyandu.index');
    Route::post('posyandu/{posyandu}/daftar', [\App\Http\Controllers\Warga\PosyanduController::class, 'daftar'])->name('posyandu.daftar');

    // Rukem Warga
    Route::resource('rukem', \App\Http\Controllers\Warga\RukemController::class)->only(['index', 'store']);

    // Akses Read-Only Admin Features (Ditambahkan atas permintaan)
    Route::get('transaksi', [\App\Http\Controllers\Bendahara\LaporanController::class, 'index'])->name('laporan.index');
    Route::get('transaksi/export', [\App\Http\Controllers\Bendahara\LaporanController::class, 'exportPdf'])->name('laporan.export');
    Route::get('warga', [\App\Http\Controllers\Admin\WargaController::class, 'index'])->name('warga.index');
    Route::get('aset', [\App\Http\Controllers\Admin\AsetController::class, 'index'])->name('aset.index');
    Route::get('peminjaman-aset', [\App\Http\Controllers\Warga\PeminjamanAsetController::class, 'index'])->name('peminjaman-aset.index');
    Route::post('peminjaman-aset', [\App\Http\Controllers\Warga\PeminjamanAsetController::class, 'store'])->name('peminjaman-aset.store');
    Route::get('ronda', [\App\Http\Controllers\Admin\RondaController::class, 'index'])->name('ronda.index');
    Route::get('ronda/{ronda}', [\App\Http\Controllers\Admin\RondaController::class, 'show'])->name('ronda.show');
});

Route::middleware('auth')->group(function () {
    Route::get('warga/umkm-directory', [\App\Http\Controllers\UmkmDirectoryController::class, 'index'])->name('umkm-directory.index');
    Route::get('warga/umkm-directory/{umkm}', [\App\Http\Controllers\UmkmDirectoryController::class, 'show'])->name('umkm-directory.show');

    // Warga Kegiatan
    Route::get('warga/kegiatan', [\App\Http\Controllers\Warga\KegiatanController::class, 'index'])->name('warga.kegiatan.index');
    Route::get('warga/kegiatan/{kegiatan}', [\App\Http\Controllers\Warga\KegiatanController::class, 'show'])->name('warga.kegiatan.show');
    Route::post('warga/kegiatan/{kegiatan}/rsvp', [\App\Http\Controllers\Warga\KegiatanController::class, 'rsvp'])->name('warga.kegiatan.rsvp');
    Route::delete('warga/kegiatan/{kegiatan}/rsvp', [\App\Http\Controllers\Warga\KegiatanController::class, 'batalRsvp'])->name('warga.kegiatan.rsvp.batal');
});

// Statistik RW - accessible by all authenticated users (read-only)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('statistik-rw', [\App\Http\Controllers\Admin\StatistikRwController::class, 'index'])->name('statistik-rw.index');
    Route::get('statistik-rw/rt/{rt}', [\App\Http\Controllers\Admin\StatistikRwController::class, 'getRtDetail'])->name('statistik-rw.rt-detail');

    // DPT – Daftar Pemilih Tetap (UU No. 7/2017)
    Route::get('dpt', [\App\Http\Controllers\Admin\DptController::class, 'index'])->name('dpt.index');
    Route::get('dpt/nik', [\App\Http\Controllers\Admin\DptController::class, 'index'])->name('dpt.nik');
    Route::get('dpt/kk', [\App\Http\Controllers\Admin\DptController::class, 'indexKk'])->name('dpt.kk');
    Route::get('dpt/export', [\App\Http\Controllers\Admin\DptController::class, 'exportPdf'])->name('dpt.export');
    Route::get('dpt/kk/export', [\App\Http\Controllers\Admin\DptController::class, 'exportKkPdf'])->name('dpt.kk.export');
});

Route::middleware('auth')->group(function () {
    Route::get('chat', [\App\Http\Controllers\ChatController::class, 'index'])->name('chat.index');
    Route::get('chat/users', [\App\Http\Controllers\ChatController::class, 'fetchUsers'])->name('chat.users');
    Route::get('chat/messages/{user}', [\App\Http\Controllers\ChatController::class, 'fetchMessages'])->name('chat.messages');
    Route::post('chat/send', [\App\Http\Controllers\ChatController::class, 'sendMessage'])->name('chat.send');

    Route::get('notifikasi', [\App\Http\Controllers\NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::post('notifikasi/mark-all-read', [\App\Http\Controllers\NotifikasiController::class, 'markAllRead'])->name('notifikasi.markAllRead');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
