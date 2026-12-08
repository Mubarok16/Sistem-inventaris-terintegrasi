<?php

use App\Http\Controllers\agendaBerlangsung;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminWhatsAppController;
use App\Http\Controllers\TelegramWebhookController;
use App\Http\Controllers\PublicAgendaController;
use App\Http\Controllers\CreateAkun;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KaprodiInventarisController;
use App\Http\Controllers\DashboardControllerPimpinan;
use App\Http\Controllers\EditAkun;
use App\Http\Controllers\HapusAkun;
use App\Http\Controllers\laporan\LaporanPenggunaanSarpras;
use App\Http\Controllers\mahasiswa\calenderController;
use App\Http\Controllers\mahasiswa\peminjamanbarangController;
use App\Http\Controllers\mahasiswa\peminjamanRuanganController;
use App\Http\Controllers\mahasiswa\PengajuanPeminjamanController;
use App\Http\Controllers\mahasiswa\RiwayarController;
use App\Http\Controllers\PengadaanBarangController;
use App\Http\Controllers\pengelolaanAgenda;
use App\Http\Controllers\PengelolaanRuangan;
use App\Http\Controllers\PengelolaanBarang;
use App\Http\Controllers\PengelolaanPeminjamanAdmin;
use App\Http\Controllers\PengelolaanUserController;
use App\Http\Controllers\PerawatanBarang;
use App\Http\Controllers\pimpinan\DashboardControllerPimpinan as PimpinanDashboardControllerPimpinan;
use App\Http\Controllers\pimpinan\PengadaanBarangControllerPimpinan;
use App\Models\agendaFakultas;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Storage;



// Route::get('/cek-url', function () {

//     $path = 'uploads/barang/d5xRZH6KxFOclhas3CQWCZwDEVCQC6q1XCw0ZGRB.jpg';

//     return response()->json([
//         'exists' => Storage::disk('s3')->exists($path),
//         'url' => Storage::disk('s3')->url($path),
//     ]);

// });

// Route::get('/cek-config', function () {
//     return [
//         'default_disk' => config('filesystems.default'),
//         'driver' => config('filesystems.disks.s3.driver'),
//         'bucket' => config('filesystems.disks.s3.bucket'),
//         'endpoint' => config('filesystems.disks.s3.endpoint'),
//     ];
// });

// Telegram webhook untuk mengambil Telegram ID admin/staff.
Route::post('/telegram/webhook', [TelegramWebhookController::class, 'handle'])
    ->name('telegram.webhook');

// routes for authentication
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest'); // menampilkan halaman login
Route::post('/', [AuthController::class, 'login'])->middleware('guest'); // proses login
Route::post('/logout', [AuthController::class, 'logout'])->name('logout'); // proses logout

// Kalender agenda fakultas untuk publik (read-only, tidak memerlukan login).
Route::get('/agenda-publik/events', [PublicAgendaController::class, 'events'])->name('agenda-publik.events');
Route::get('/agenda-publik/{kode_agenda}/{tanggal}', [PublicAgendaController::class, 'detail'])
    ->where('tanggal', '\\d{4}-\\d{2}-\\d{2}')
    ->name('agenda-publik.detail');

// route for create akun peminjam (mahasiswa)
Route::get('/create-akun-peminjam', [CreateAkun::class, 'showCreateAkunFormPeminjam'])->middleware('guest'); // menampilkan halaman buat akun peminjam
Route::get('/cek-npm-terdaftar', [CreateAkun::class, 'cekNpmTerdaftar'])->name('cek-npm-terdaftar')->middleware('guest');
Route::post('/daftar', [CreateAkun::class, 'simpanAkunPeminjam'])->name('daftar')->middleware('guest');

// URL: /peminjam/dashboard
Route::middleware(['auth'])->prefix('peminjam')->group(function () {
    Route::get('/events-calender', [calenderController::class, 'calender']);
})->name('calender-pemijam');

// URL: /users/dashboard
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/events-calender', [calenderController::class, 'calender']);
})->name('calender-users');

Route::middleware(['auth'])->prefix('pimpinan')->group(function () {
    Route::get('/events-calender', [calenderController::class, 'calender']);
})->name('calender-pimpinan');

Route::middleware(['auth'])->prefix('kaprodi')->group(function () {
    Route::get('/events-calender', [calenderController::class, 'calender']);
})->name('calender-kaprodi');


Route::prefix('admin')->as('admin.')->group(function () {
    Route::get('/dashboard/agenda/{id}/{date}', [DashboardController::class, 'adminDetailAgenda'])->name('agenda-calender');
});

Route::prefix('pimpinan')->as('pimpinan.')->group(function () {
    Route::get('/dashboard/agenda/{id}/{date}', [DashboardController::class, 'adminDetailAgenda'])->name('agenda-calender');
});

Route::prefix('kaprodi')->as('kaprodi.')->group(function () {
    Route::get('/dashboard/agenda/{id}/{date}', [DashboardController::class, 'adminDetailAgenda'])->name('agenda-calender');
});

Route::prefix('peminjam')->as('peminjam.')->group(function () {
    Route::get('/dashboard/agenda/{id}/{date}', [DashboardController::class, 'mahasiswaAgenda'])->name('agenda-calender');
});

// verivikasi e sign penerima surat
Route::get('/verifikasi/surat/{id}', [PengadaanBarangController::class, 'verifikasi'])->name('verifikasi.surat');

// admin pimpinan kaprodi
Route::middleware(['auth', 'hak_akses:admin,pimpinan,kaprodi'])->group(function () {

    // dashboard admin
    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])->name('dashboard-admin');
    Route::get('/dashboard/admin/pengelolaan-user', [DashboardController::class, 'AdminPengelolaanUser'])->name('pengelolaan-user');
    Route::get('/dashboard/admin/pengajuan-peminjaman', [DashboardController::class, 'AdminPengajuanPeminjaman'])->name('admin.pengajuan.peminjaman');
    Route::get('/dashboard/admin/data-barang', [DashboardController::class, 'AdminDataBarang'])->name('peng-barang');
    Route::get('/dashboard/admin/data-ruangan', [DashboardController::class, 'AdminDataRuangan'])->name('peng-ruang');
    Route::get('/dashboard/admin/agenda', [DashboardController::class, 'AdminAgenda'])->name('dashboard-admin-agenda');
    Route::get('/dashboard/admin/pengadaan-barang', [DashboardController::class, 'AdminPengadaanBarang'])->name('page_pengadaan_barang');
    Route::get('/dashboard/admin/perawatan-barang', [DashboardController::class, 'AdminPerawatanBarang'])->name('page_perawatan_barang');

    // page dashboard admin =========================================================================================================================
    // page agenda berlangsung
    Route::get('/dashboard/agenda-berlangsung', [DashboardController::class, 'agendaBerlangsung'])->name('dashboard-agenda-berlangsung');
    // page detail agenda berlangsung (mengarahkan ke page detail peminjaman dan detail agenda)
    Route::get('/admin/detail-agenda-berlangsung/{id}', [agendaBerlangsung::class, 'DetailAgendaBerlangsung'])->name('admin.details-content:agenda-berlangsung');
    // input konformasi pengambilan barang atau kunci ruangan
    Route::post('/admin/konfirmasi-ambil-kembali', [PengelolaanPeminjamanAdmin::class, 'konfirmasiAmbilKembali'])->name('konfirmasi-ambil-kembali');
    Route::get('/admin/pengembalian/{kode_peminjaman}', [PengelolaanPeminjamanAdmin::class, 'formPengembalian'])->name('admin.pengembalian.form');
    Route::post('/admin/pengembalian/{kode_peminjaman}', [PengelolaanPeminjamanAdmin::class, 'simpanPengembalian'])->name('admin.pengembalian.simpan');
    Route::get('/admin/riwayat-pemeriksaan-pengembalian', [PengelolaanPeminjamanAdmin::class, 'riwayatPengembalian'])->name('admin.pengembalian.riwayat');
    Route::post('/admin/riwayat-pemeriksaan-pengembalian/{id_pemeriksaan}/ajukan-perawatan', [PengelolaanPeminjamanAdmin::class, 'ajukanPerawatanDariPengembalian'])->name('admin.pengembalian.ajukan-perawatan');

    // page pengeloaan user =========================================================================================================================

    // page edit akun all
    Route::get('/dashboard/admin/edit-akun/{id}', [EditAkun::class, 'editAkun'])->name('page-edit-akun');
    // page add akun all
    Route::get('/dashboard/admin/add-akun-all/', [CreateAkun::class, 'buatAkunPenggunaByAdmin'])->name('page-buat-akun-by-admin');
    // page tambah prodi
    Route::get('/dashboard/admin/prodi/', [CreateAkun::class, 'Prodi'])->name('page-prodi');
    Route::post('/dashboard/admin/tambah-prodi/', [CreateAkun::class, 'tambahProdi'])->name('tambah-prodi');
    Route::post('/dashboard/admin/hps-prodi/{id}', [CreateAkun::class, 'hpsProdi'])->name('hps-prodi');
    Route::post('/simpan-akun-kaprodi', [CreateAkun::class, 'simpanAkunKaprodi'])->name('addAkunKaprodi');

    // fungsi crud users
    Route::post('/daftar-akun-admin', [CreateAkun::class, 'simpanAkunAdmin'])->name('addAkunAdmin');
    Route::post('/edit-akun-users/{id}', [EditAkun::class, 'EditAkunUser'])->name('edit-akun-users');
    Route::post('/hapus-akun/{id}', [HapusAkun::class, 'HapusAkunAdmin'])->name('hapus-akun-users');

    // crud table mhs by admin
    Route::post('/tambah-akun-peminjam', [CreateAkun::class, 'showCreateAkunPeminjamFormAdmin'])->name('addAkunPeminjam');
    Route::post('/admin/edit-akun-peminjam/{id}', [EditAkun::class, 'EditAkunPeminjam'])->name('edit-akun-mhs');
    Route::post('/admin/hapus-akun-peminjam/', [HapusAkun::class, 'HapusAkunPeminjam'])->name('hapus-akun-mhs');

    // import akun mahasiswa + template Excel
    Route::get('/dashboard/admin/pengelolaan-user/template-import-mahasiswa', [PengelolaanUserController::class, 'downloadTemplateImportMahasiswa'])->name('download-template-import-mahasiswa');
    Route::post('/dashboard/admin/pengelolaan-user/import-mahasiswa', [PengelolaanUserController::class, 'importMahasiswa'])->name('import-akun-mahasiswa');

    // route fungsi filter by role
    Route::get('/dashboard/admin/pengelolaan-user/filter-role', [PengelolaanUserController::class, 'filterRole'])->name('filter-role-user');
    // route fungsi filter by status
    Route::get('/dashboard/admin/pengelolaan-user/filter-status', [PengelolaanUserController::class, 'filterStatus'])->name('filter-status-user');

    // pengelolaan ruangan ====================================================================================================================
    Route::post('admin/tambah-tipe-ruangan', [PengelolaanRuangan::class, 'simpanTipeRuangan'])->middleware('hak_akses:admin')->name('addTipeRuangan');
    Route::post('/admin/edit-tipe-ruangan/{id}', [PengelolaanRuangan::class, 'editTipeRuangan'])->middleware('hak_akses:admin')->name('edit-tipe-ruangan');
    Route::post('/admin/delete-tipe-ruangan/{id}', [PengelolaanRuangan::class, 'hapusTipeRuangan'])->middleware('hak_akses:admin')->name('delete-tipe-ruangan');
    Route::post('/admin/tambah-ruangan', [PengelolaanRuangan::class, 'tambahRuangan'])->middleware('hak_akses:admin')->name('addRuangan');
    Route::post('/admin/cari-data-ruang/', [PengelolaanRuangan::class, 'caridataruang'])->name('cari-data-ruang');

    Route::post('/admin/delete-ruangan/{id}', [PengelolaanRuangan::class, 'hapusRuangan'])->middleware('hak_akses:admin')->name('admin-delete-ruangan');
    Route::get('/admin/data-ruangan/edit/{id}', [PengelolaanRuangan::class, 'DetailRuangan'])->name('edit-ruangan');
    Route::post('/edit-ruangan-informasi-dasar', [PengelolaanRuangan::class, 'editRuanganInfoDasar'])->middleware('hak_akses:admin')->name('edit-ruangan-informasi-dasar');
    Route::post('/edit-ruangan-kondisi', [PengelolaanRuangan::class, 'editRuanganKondisi'])->middleware('hak_akses:admin')->name('edit-ruangan-kondisi');
    Route::post('/edit-ruangan-visibility', [PengelolaanRuangan::class, 'editRuanganVisibility'])->middleware('hak_akses:admin')->name('edit-ruangan-visibility');
    Route::post('/edit-ruangan-pindah-barang', [PengelolaanRuangan::class, 'editRuanganPindahBarang'])->middleware('hak_akses:admin')->name('edit-ruangan-pindah-barang');


    // pengelolaan barang ======================================================================================================================
    // Route::post('admin/tambah-tipe-barang', [PengelolaanBarang::class, 'simpanTipeBarang'])->name('addTipeBarang');
    // Route::post('/admin/edit-tipe-barang/{id}', [PengelolaanBarang::class, 'editTipeBarang']);
    // Route::delete('/admin/delete-tipe-barang/{id}', [PengelolaanBarang::class, 'hapusTipeBarang']);
    Route::post('/admin/cari-data-barang/', [PengelolaanBarang::class, 'caridatabarang'])->name('cari-data-barang');
    Route::post('/admin/tambah-barang', [PengelolaanBarang::class, 'tambahBarang'])->middleware('hak_akses:admin')->name('addBarang');
    Route::delete('/admin/delete-barang/{id}', [PengelolaanBarang::class, 'hapusBarang'])->middleware('hak_akses:admin')->name('delete-barang');
    Route::get('/admin/data-barang/edit/{id}', [PengelolaanBarang::class, 'haleditBarang'])->name('edit-barang');
    Route::post('/edit-barang-informasi-dasar', [PengelolaanBarang::class, 'editBarangInfoDasar'])->middleware('hak_akses:admin')->name('edit-barang-informasi-dasar');
    Route::post('/edit-barang-kondisi', [PengelolaanBarang::class, 'editBarangKondisi'])->middleware('hak_akses:admin')->name('edit-barang-kondisi');
    Route::post('/edit-barang-visibility', [PengelolaanBarang::class, 'editBarangVisibility'])->middleware('hak_akses:admin')->name('edit-barang-visibility');


    // pengelolaan peminjaman ==================================================================================================================
    Route::get('/admin/pengajuan-peminjaman/detail/{id}', [PengelolaanPeminjamanAdmin::class, 'DetailPeminjamanAdmin'])->name('admin.detailPeminjaman');
    Route::post('admin/pengajuan-peminjaman/persetujuan', [PengelolaanPeminjamanAdmin::class, 'persetujuan'])->name('persetujuanPeminjaman');
    Route::post('admin/pengajuan-peminjaman/pilih-data-pengelolaan-peminjaman-by-status', [PengelolaanPeminjamanAdmin::class, 'pilihDataPengajuanPeminjamanAdmin'])->name('pilih-data-pengelolaan-peminjaman-by-status');
    // Route::post('view-file-pengajuan-peminjaman', [PengelolaanPeminjamanAdmin::class, 'viewFilePengajuanPeminjaman'])->name('view-file-pengajuan-peminjaman');


    //Pengelolaan Agenda ========================================================================================================================
    // page import agenda
    Route::get('/dashboard/admin/page-import-agenda', [pengelolaanAgenda::class, 'pageImportAgenda'])->name('dashboard-admin-page-import-agenda');
    // page detail agenda
    Route::get('/admin/detail-agenda/detail/{id}', [pengelolaanAgenda::class, 'DetailAgenda'])->name('admin-detail-agenda');
    // page tambah agenda
    Route::get('/admin/pengelolaan-agenda/tambah-agenda', [pengelolaanAgenda::class, 'HalamanTambahAgenda'])->name('hal-add-agenda');
    // page edit agenda
    Route::get('/admin/pengelolaan-agenda/edit-agenda/{id}', [pengelolaanAgenda::class, 'HalamanEditAgenda'])->name('edit-agenda-admin');
    // fungsi tambah agenda import
    Route::post('/tambah-agenda-impor', [pengelolaanAgenda::class, 'addAgendaImport'])->name('tambah-agenda-import');
    // download template import agenda
    Route::get('/download-template-import-jadwal-matkul', [pengelolaanAgenda::class, 'downloadTemplateImportMatkul'])->name('download-template-import-matkul');
    Route::get('/download-template-import-jadwal-ptspas', [pengelolaanAgenda::class, 'downloadTemplateImportPtsPas'])->name('download-template-import-PTS-PAS');
    // edit barang ruangan
    Route::get('admin/dashboard/agenda/detail-agenda/daftar-barang-dan-ruangan/edit/{id}/{date}', [DashboardController::class, 'editAdminDetailAgendaPerhari'])->name('edit-agenda-perhari');
    // filter agenda
    Route::post('admin/agenda/filter', [pengelolaanAgenda::class, 'pengelolaanAgendaFilter'])->name('pengelolaan-agenda-filter');



    // --------------------------------------------- route untuk logika edit agenda -------------------------------------------------------------------- 
    // route fungsi temporary menambah menghapus barang dan ruang dan agenda sebelum di simpan permanen di db
    Route::post('/edit-agenda', [pengelolaanAgenda::class, 'simpanInputAgendaTemporary'])->name('edit-agenda');
    //barang
    Route::post('/tambah-barang-agenda', [pengelolaanAgenda::class, 'simpanInputBarangAgendaTemporary'])->name('tambah-barang-agenda');
    Route::post('/hapus-barang-agenda', [pengelolaanAgenda::class, 'hapusInputBarangAgendaTemporary'])->name('hapus-barang-agenda');
    //ruangan
    Route::post('/tambah-ruangan-agenda', [pengelolaanAgenda::class, 'simpanInputRuanganAgendaTemporary'])->name('tambah-ruangan-agenda');
    Route::post('/hapus-ruangan-agenda', [pengelolaanAgenda::class, 'hapusInputRuanganAgendaTemporary'])->name('hapus-ruangan-agenda');
    // simpan data temp agenda ke db
    Route::post('/simpan-agenda', [pengelolaanAgenda::class, 'simpanAgendaTemporary'])->name('simpan-agenda');

    // ----------------------------------------- route untuk logika tambah agenda ---------------------------------------------------------------------
    // simpan sementara data agenda unutk bagian tambah agenda
    Route::post('/kunci-agenda-temp', [pengelolaanAgenda::class, 'kunciInputTambahAgenda'])->name('kunci-agenda-tambah-agenda');
    Route::post('/kunci-barang-ruang-temp', [pengelolaanAgenda::class, 'kunciTempBarangRuangTambahAgenda'])->name('kunci-barang-ruang-tambah-agenda');
    Route::post('/hapus-barang-ruang-temp', [pengelolaanAgenda::class, 'hapusBarangRuangTemTambahAgenda'])->name('hapus-barang-ruang-tambah-agenda');
    Route::post('/simpan-tambah-agenda', [pengelolaanAgenda::class, 'simpanTambahAgendaBaru'])->name('simpan-tambah-agenda');
    // batalkan seluruh penggunaan agenda yang masih aktif tanpa menghapus riwayat (khusus admin)
    Route::post('/batalkan-agenda', [pengelolaanAgenda::class, 'batalkanAgenda'])
        ->middleware('hak_akses:admin')
        ->name('batalkan-agenda');

    // batalkan seluruh penggunaan barang/ruangan pada satu tanggal agenda (khusus admin)
    Route::post('/batalkan-penggunaan-agenda-harian', [pengelolaanAgenda::class, 'batalkanPenggunaanAgendaHarian'])
        ->middleware('hak_akses:admin')
        ->name('batalkan-penggunaan-agenda-harian');

    // hapus data agenda db
    Route::post('/hapus-agenda', [pengelolaanAgenda::class, 'hapusAgenda'])
        ->middleware('hak_akses:admin')
        ->name('hapus-agenda');

    // hapus data peminjaman db
    Route::post('/hapus-peminjaman', [pengelolaanAgenda::class, 'hapusPeminjaman'])
        ->middleware('hak_akses:admin')
        ->name('hapus-peminjaman');

    // Pengajuan barang admin ========================================================================================================================
    Route::post('/simpan-pengadaan', [PengadaanBarangController::class, 'pengajuanPengadaanBarang'])->name('simpan-pengadaan');
    // lihat surat
    Route::get('/lihat-surat/{id}', [PengadaanBarangController::class, 'bukaPdf'])->name('preview_surat_pengadaan');
    //download surat
    Route::post('/download-surat-pengadaan/{id}', [PengadaanBarangController::class, 'downloadSuratPengadaan'])->name('download-surat-pengadaan');
    // page checkin barang
    Route::get('dashboard/pengadaan-barang/chekinBarang/{id}', [PengadaanBarangController::class, 'pageCheckInBarang'])->name('pageCheckInBarang');
    // simpan checkin
    Route::post('dashboard/simpan/chekinBarang/{id}', [PengadaanBarangController::class, 'simpandistribusi'])->name('simpan-distribusi');
    // filter status pengadaan
    // Route::post('dashboard/filter/pengadaan', [PengadaanBarangController::class, 'sortir_status_pengadaan'])->name('sortir_status_pengadaan');
    Route::post('dashboard/filter/pengadaan/kaprodi', [PengadaanBarangController::class, 'sortir_status_pengadaan'])->name('sortir_status_pengadaan_kaprodi');
    
    // Perawatan barang admin ========================================================================================================================
    // page pengajuan perawatan barang
    Route::get('/dashboard/admin/pengajuan-perawatan-barang', [PerawatanBarang::class, 'PagePengajuanPerawatanBarang'])->name('page-pengajuan-perawatan-barang');
    Route::post('/kunci-header-info-perawatan', [PerawatanBarang::class, 'kunciInputPerawatan'])->name('kunci-header-info-perawatan');
    Route::get('/lihat-surat-perawatan/{id}', [PerawatanBarang::class, 'bukaPdf'])->name('preview_surat_perawatan');
    Route::post('/download-surat-perawatan/{id}', [PerawatanBarang::class, 'downloadSuratPerawatan'])->name('download-surat-perawatan');
    Route::get('dashboard/perawatan-barang/chekinBarang/{id}', [PerawatanBarang::class, 'pageCheckInPerawatan'])->name('pageCheckInPerawatan');
    Route::post('dashboard/filter/pengadaan', [PerawatanBarang::class, 'sortir_status_perawatan'])->name('sortir_status_perawatan');
    
    // kalender unutk pengelolaan peminjaman dan agenda 
    Route::get('/pengelolaan-agenda-calender', [calenderController::class, 'calenderSpesifikAgendaDanPeminjaman'])->name('calender-agenda-peminjan-spesifik');

    // view file laporan penggunaan sarpras
    Route::get('/lihat-laporan/{date}', [LaporanPenggunaanSarpras::class, 'bukaPdf'])->name('preview_laporan_penggunaan');



    // ----------------------------------------pimpinan fakultas ------------------------------------------
    // dashboard pimpinan fakultas 
    Route::get('/dashboard/pimpinan', [DashboardController::class, 'pimpinan'])->name('dashboard-pimpinan');
    Route::post('input-bulan-dashboard-pimpinan', [PimpinanDashboardControllerPimpinan::class, 'tglDashboardPimpinan'])->name('input-bulan-dashboard-pimpinan');
    Route::get('dashboard-pimpinan/calender', [DashboardController::class, 'calenderPimpinan'])->name('calender-pimpinan');
    // pengadaan barang
    Route::get('/dashboard/Pengadaan-barang', [PengadaanBarangControllerPimpinan::class, 'PagePengadaanBarang'])->name('pengadaan-barang');
    Route::post('/dashboard/approve-surat/{id}', [PengadaanBarangControllerPimpinan::class, 'signSurat'])->name('sign-surat');
    Route::post('/dashboard/tolak-surat/{id}', [PengadaanBarangControllerPimpinan::class, 'tolakSuratPengadaan'])->name('tolak-surat-pengadaan');
    // perawatan barang
    Route::get('/dashboard/pimpinan/perawatan-barang', [PengadaanBarangControllerPimpinan::class, 'PagePerawatanBarang'])->name('perawatan-barang-pimpinan');
    Route::post('/dashboard/approve-surat-perawatan/{id}', [PengadaanBarangControllerPimpinan::class, 'signSuratPerawatan'])->name('sign-surat-perawatan');
    Route::post('/dashboard/tolak-surat-perawatan/{id}', [PengadaanBarangControllerPimpinan::class, 'tolakSuratPerawatan'])->name('tolak-surat-perawatan');
    // data barang dan ruangan
    Route::get('/dashboard/pimpinan/data-barang', [DashboardController::class, 'DataBarangPimpinan'])->name('data-barang-pimpinan');
    Route::get('/dashboard/pimpinan/data-ruangan', [DashboardController::class, 'DataRuanganPimpinan'])->name('data-ruangan-pimpinan');


    // ---------------------------------------------------kaprodi---------------------------------------------
    // dashboard kaprodi
    Route::get('/dashboard/kaprodi/data-barang', [KaprodiInventarisController::class, 'barang'])->middleware('hak_akses:kaprodi')->name('data-barang-kaprodi');
    Route::get('/dashboard/kaprodi/data-ruangan', [KaprodiInventarisController::class, 'ruangan'])->middleware('hak_akses:kaprodi')->name('data-ruangan-kaprodi');
    Route::get('/dashboard/kaprodi', [DashboardController::class, 'Dashboardkaprodi'])->name('dashboard-kaprodi');
    // pengadaan barang
    Route::get('/dashboard/kaprodi/pengadaan-barang', [DashboardController::class, 'KprodiPengadaanBarang'])->name('pengadaan-barang-kaprodi');
    // perawatan barang
    Route::get('/dashboard/kaprodi/pengajuan-perawatan-barang', [DashboardController::class, 'PagePengajuanPerawatanBarangKaprodi'])->name('page-pengajuan-perawatan-barang-kaprodi');
    // form perawatan barang ruang
    Route::get('/dashboard/kaprodi/form-pengajuan-perawatan-barang', [DashboardController::class, 'PageFormPengajuanPerawatanBarangKaprodi'])->name('form-pengajuan-perawatan-barang-kaprodi');
    // kalender
    Route::get('dashboard-kaprodi/calender', [DashboardController::class, 'calenderKaprodi'])->name('calender-kaprodi');


    // profile users
    Route::get('/dashboard/profile-users', [DashboardController::class, 'profile'])->name('profile-users');
    Route::post('/dashboard/profile-users/whatsapp', [AdminWhatsAppController::class, 'update'])
        ->middleware('hak_akses:admin')->name('profile-admin.whatsapp');
});

Route::middleware(['auth', 'hak_akses:mahasiswa'])->group(function () {
    // dashbord
    Route::get('/dashboard/mahasiswa', [DashboardController::class, 'mahasiswa'])->name('dashboard-mhs');

    // mengambil data agenda dan peminjaman kemudian memasukkan ke calender di dashboard
    // Route::get('/events', [calenderController::class, 'calender']);

    //route untuk halaman content dashboard mahasiswa
    // peminjaman barang
    Route::get('/dashboard/mahasiswa/peminjaman-barang', [DashboardController::class, 'mahasiswaPeminjamanBarang'])->name('mhs-peminjaman-barang');
    // detail peminjaman barang
    Route::get('/dashboard/mahasiswa/detail-peminjaman-barang/{id}', [peminjamanbarangController::class, 'DetailPeminjamanBarang'])->name('mhs-detail-peminjaman-barang');
    // menambahkan barang ke cart
    Route::post('/dashboard/mahasiswa/add-cart-barang', [peminjamanbarangController::class, 'BarangAddCart'])->name('mahasiswa-add-cart-barang');
    // manghapus barang dari cart
    Route::post('/hapus-item-cart', [peminjamanbarangController::class, 'hapusitemcart'])->name('hapus-item-cart');
    // mengubah tanggal peminjaman barang yang dipilih
    Route::post('mahasiswa/ganti-tgl-chosed-barang', [peminjamanbarangController::class, 'gantiTgl'])->name('ganti-tgl-chosed-barang');
    // cari barang
    Route::post('mahasiswa/cari_barang', [peminjamanbarangController::class, 'cariBarang'])->name('cari_barang');
    // cari euang
    Route::post('mahasiswa/cari_ruang', [peminjamanRuanganController::class, 'cariRuang'])->name('cari_ruang');

    // peminjaman ruang
    Route::get('/dashboard/mahasiswa/peminjaman-ruang', [DashboardController::class, 'mahasiswaPeminjamanRuang'])->name('mhs-peminjaman-ruang');
    // detail peminjaman ruang
    Route::get('/dashboard/mahasiswa/detail-peminjaman-ruang/{id}', [peminjamanRuanganController::class, 'DetailPeminjamanRuangan'])->name('mhs-detail-peminjaman-ruang');

    // menambahkan ruangan ke cart
    Route::post('/dashboard/mahasiswa/add-cart-ruangan', [peminjamanRuanganController::class, 'ruanganAddCart'])->name('mahasiswa-add-cart-ruangan');
    // manghapus barang dari cart
    Route::post('/hapus-room-cart', [peminjamanruanganController::class, 'hapusroomcart'])->name('hapus-room-cart');
    // mengubah tanggal peminjaman barang yang dipilih
    Route::post('mahasiswa/ganti-tgl-chosed-ruang', [peminjamanRuanganController::class, 'gantiTgl'])->name('ganti-tgl-chosed-ruang');

    // list peminjaman cart
    Route::get('/dashboard/mahasiswa/list-peminjaman', [DashboardController::class, 'mahasiswaListPeminjaman'])->name('mhs-list-peminjaman');
    //detail transaksi peminjaman
    Route::get('/dashboard/mahasiswa/detail-transaksi', [PengajuanPeminjamanController::class, 'mahasiswaDetailTransaksi'])->name('mhs-detail-transaksi');
    // ajukan peminjaman
    Route::post('/dashboard/mahasiswa/pengajuan-peminjaman', [PengajuanPeminjamanController::class, 'PengajuanPeminjaman'])->name('mhs-pengajuan-peminjaman');

    //riwayat
    Route::get('/dashboard/mahasiswa/riwayat', [DashboardController::class, 'mahasiswaRiwayat'])->name('mhs-riwayat');
    // detail transaksi mahasiswa
    Route::get('/dashboard/mahasiswa/riwayat/detail-riwayat/{id}', [RiwayarController::class, 'mahasiswaRiwayatDetail'])->name('mhs-riwayat-detail');
    //simpan riwayat session
    Route::post('simpan-riwayat-session-status', [RiwayarController::class, 'SimpanSessionriwayatByStatus'])->name('simpan-riwayat-session');
    // btn batal dan cetak qr user
    Route::post('cetak-QRriwayat-dan-batal-peminjaman', [RiwayarController::class, 'QrDanBatalPeminjaman'])->name('QR-dan-batal-peminjaman');

    // kalender unutk riwayat peminjaman
    Route::get('/riwayat-peminjaman-calender', [calenderController::class, 'calenderSpesifikAgendaDanPeminjaman'])->name('riwayat-peminjaman-calender');

    // profile peminjam
    Route::get('/dashboard/profile-peminjam', [DashboardController::class, 'profilePeminjam'])->name('profile-peminjam');

    // edit profile
    Route::post('/mahasiswa/edit-akun-peminjam/{id}', [EditAkun::class, 'EditAkunPeminjam'])->name('edit-akun-mhs-peminjam');
});

// admin adn mahasiswa bisa akses
Route::middleware(['auth', 'hak_akses:admin,mahasiswa'])->group(function () {
    // download file lampiran pengajuan peminjaman
    Route::post('view-file-pengajuan-peminjaman', [PengelolaanPeminjamanAdmin::class, 'viewFilePengajuanPeminjaman'])->name('view-file-pengajuan-peminjaman');
});
