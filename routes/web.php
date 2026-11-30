<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OwnerController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{KasirMenuController, RegisterController, VerifikasiController, 
KasirController, KasirOrderController, KasirOrderHistoryController, KasirOrderBatalController,
KasirFormController, KasirStokController, KasirProfileController, KasirIkhtisarBisnisController,
KasirLaporanPengeluaranController, PageOutletController,
KasirNoteController, KasirLanggananController, KasirAkunController, PublicController,
KasirVoucherController, KasirMejaController};
use App\Http\Middleware\CheckSubscriptionStatus;
use App\Http\Controllers\PartnerResetPasswordController;

Route::get('/', [PublicController::class, 'index'])->name('home');

Route::get('/splash', function () {
    if (auth()->check()) {
        return redirect()->route('kasir.dashboard');
    }
    return view('splash');
})->name('splash');


Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::view('/akun', 'akun')->name('akun.demo');
Route::get('/waiting-payment/{invoice}/{partner_uuid}', [RegisterController::class, 'showWaitingPayment'])->name('waiting.payment');

Route::get('/kebijakan-privasi', [PublicController::class, 'kebijakanPrivasi'])->name('kebijakan.privasi');
Route::get('/tentang', [PublicController::class, 'tentang'])->name('tentang');
Route::get('/faq', [PublicController::class, 'faq'])->name('faq');
Route::get('/syarat-ketentuan', [PublicController::class, 'SyaratKetentuan'])->name('syarat.ketentuan');

Route::get('/verifikasi/{id}', [VerifikasiController::class, 'show'])->name('verifikasi.show');
Route::post('/verifikasi/{id}', [VerifikasiController::class, 'verify'])->name('verifikasi.submit');

Route::prefix('panduan')->name('panduan.')->group(function () {
    Route::view('/daftar', 'panduan.daftar')->name('daftar');
    Route::view('/login', 'panduan.login')->name('login');
    Route::view('/menu', 'panduan.menu')->name('menu');
    Route::view('/form', 'panduan.form')->name('form');
    Route::view('/catatan', 'panduan.catatan')->name('catatan');
    Route::view('/pesanan', 'panduan.pesanan')->name('pesanan');
    Route::view('/riwayat-pesanan', 'panduan.riwayat-pesanan')->name('riwayat-pesanan');
    Route::view('/pesanan-batal', 'panduan.pesanan-batal')->name('pesanan-batal');
    Route::view('/ikhtisar-bisnis', 'panduan.ikhtisar-bisnis')->name('ikhtisar-bisnis');
    Route::view('/laporan-pengeluaran', 'panduan.laporan-pengeluaran')->name('laporan-pengeluaran');
    Route::view('/modal-usaha', 'panduan.modal-usaha')->name('modal-usaha');
    Route::view('/hrms', 'panduan.hrms')->name('hrms');
    Route::view('/hrms/akses-dasbor', 'panduan.hrms.akses-dasbor')->name('hrms.akses-dasbor');
    Route::view('/hrms/data-karyawan', 'panduan.hrms.data-karyawan')->name('hrms.data-karyawan');
    Route::view('/hrms/shift', 'panduan.hrms.shift')->name('hrms.shift');
    Route::view('/hrms/absensi', 'panduan.hrms.absensi')->name('hrms.absensi');
    Route::view('/hrms/modal-usaha', 'panduan.hrms.modal-usaha')->name('hrms.modal-usaha');
    Route::view('/hrms/laporan-bisnis', 'panduan.hrms.laporan-bisnis')->name('hrms.laporan-bisnis');
    Route::view('/hrms/mineai-manager', 'panduan.hrms.mineai-manager')->name('hrms.mineai-manager');
});

Route::get('/lupa-password', [AuthController::class, 'showLupaPassword'])->name('lupa-password');
Route::post('/lupa-password', [AuthController::class, 'kirimKodeVerifikasi'])->name('lupa-password.kirim');
Route::get('/verifikasi-password', [AuthController::class, 'showVerifikasi'])->name('password.verifikasi');
Route::post('/verifikasi-password', [AuthController::class, 'verifikasiKode'])->name('password.verifikasi.proses');


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/coba-demo/{token}', [AuthController::class, 'showDemoLogin'])->name('demo.login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/refresh-captcha', [AuthController::class, 'refreshCaptcha'])->name('captcha.refresh');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── Owner / Manager Login ──
Route::get('/login-owner',  [OwnerController::class, 'showLogin'])->name('owner.login');
Route::post('/login-owner', [OwnerController::class, 'login'])->name('owner.login.post');
Route::post('/logout-owner', [OwnerController::class, 'logout'])->name('owner.logout');

Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/index', [OwnerController::class, 'index'])->name('dashboard');

    // Ikhtisar Bisnis (pakai controller kasir yang sudah ada)
    Route::get('/laporan-bisnis',          [\App\Http\Controllers\OwnerIkhtisarBisnisController::class, 'index'])->name('laporan.index');
    Route::get('/laporan-bisnis/export',   [\App\Http\Controllers\OwnerIkhtisarBisnisController::class, 'export'])->name('laporan.export');
    Route::get('/laporan-bisnis/chart',    [\App\Http\Controllers\OwnerIkhtisarBisnisController::class, 'getChartData'])->name('laporan.chart');
    Route::post('/laporan-bisnis/toggle',  [\App\Http\Controllers\OwnerIkhtisarBisnisController::class, 'toggleVisibilitas'])->name('laporan.toggle');

    // Laporan Pengeluaran
    Route::get('/pengeluaran',             [\App\Http\Controllers\OwnerLaporanPengeluaranController::class, 'index'])->name('pengeluaran.index');
    Route::post('/pengeluaran',            [\App\Http\Controllers\OwnerLaporanPengeluaranController::class, 'store'])->name('pengeluaran.store');
    Route::put('/pengeluaran/{id}',        [\App\Http\Controllers\OwnerLaporanPengeluaranController::class, 'update'])->name('pengeluaran.update');
    Route::delete('/pengeluaran/{id}',     [\App\Http\Controllers\OwnerLaporanPengeluaranController::class, 'destroy'])->name('pengeluaran.destroy');
    Route::patch('/pengeluaran/{id}/restore', [\App\Http\Controllers\OwnerLaporanPengeluaranController::class, 'restore'])->name('pengeluaran.restore');
    Route::get('/pengeluaran/export',      [\App\Http\Controllers\OwnerLaporanPengeluaranController::class, 'export'])->name('pengeluaran.export');

    // Modal Usaha
    Route::get('/modal',                   [\App\Http\Controllers\OwnerModalController::class, 'index'])->name('modal.index');
    Route::post('/modal',                  [\App\Http\Controllers\OwnerModalController::class, 'store'])->name('modal.store');
    Route::patch('/modal/{id}/restore',    [\App\Http\Controllers\OwnerModalController::class, 'restore'])->name('modal.restore');
    Route::delete('/modal/{id}',           [\App\Http\Controllers\OwnerModalController::class, 'destroy'])->name('modal.destroy');
    Route::get('/modal/export',            [\App\Http\Controllers\OwnerModalController::class, 'export'])->name('modal.export');

    // Performa Bisnis
    Route::get('/performa-bisnis',         [\App\Http\Controllers\OwnerPerformaController::class, 'index'])->name('performa');

    // AI Consultant (FlavoryAI — route kasir dihapus karena MineAIController tidak ada)
    // Route kasir.mineai.* dipindahkan — gunakan owner.ai.* untuk akses AI

    // Pengaturan Form Pesanan
    Route::get('/pengaturan-form',         [\App\Http\Controllers\OwnerFormController::class, 'index'])->name('pengaturan.index');
    Route::post('/pengaturan-form/update', [\App\Http\Controllers\OwnerFormController::class, 'update'])->name('pengaturan.update');

    // Voucher
    Route::get('/voucher',            [KasirVoucherController::class, 'index'])->name('voucher.index');
    Route::post('/voucher',           [KasirVoucherController::class, 'store'])->name('voucher.store');
    Route::delete('/voucher/{voucher}', [KasirVoucherController::class, 'destroy'])->name('voucher.destroy');
    Route::post('/voucher/check-kode', [KasirVoucherController::class, 'checkKode'])->name('voucher.check-kode');
    Route::post('/voucher/apply',      [KasirVoucherController::class, 'applyVoucher'])->name('voucher.apply');

    // Nomor Meja
    Route::get('/meja',            [KasirMejaController::class, 'index'])->name('meja.index');
    Route::post('/meja',           [KasirMejaController::class, 'store'])->name('meja.store');
    Route::delete('/meja/{meja}',  [KasirMejaController::class, 'destroy'])->name('meja.destroy');

    // Langganan
    Route::get('/langganan',               [\App\Http\Controllers\OwnerLanggananController::class, 'index'])->name('langganan.index');
    Route::post('/langganan/subscribe',    [\App\Http\Controllers\OwnerLanggananController::class, 'subscribe'])->name('langganan.subscribe');
    Route::post('/langganan/unsubscribe',  [\App\Http\Controllers\OwnerLanggananController::class, 'unsubscribe'])->name('langganan.unsubscribe');
    Route::get('/langganan/sukses',        [\App\Http\Controllers\OwnerLanggananController::class, 'sukses'])->name('langganan.sukses');

    // FlavoryAI Consultant
    Route::get('/ai',                       [\App\Http\Controllers\OwnerAIController::class, 'index'])->name('ai');
    Route::get('/ai/{session}',             [\App\Http\Controllers\OwnerAIController::class, 'index'])->name('ai.session');
    Route::post('/ai/chat',                 [\App\Http\Controllers\OwnerAIController::class, 'chat'])->name('ai.chat');
    Route::get('/ai/sessions/list',         [\App\Http\Controllers\OwnerAIController::class, 'listSessions'])->name('ai.sessions');
    Route::get('/ai/session/{uuid}/load',   [\App\Http\Controllers\OwnerAIController::class, 'loadSession'])->name('ai.session.load');
    Route::delete('/ai/session/{uuid}',     [\App\Http\Controllers\OwnerAIController::class, 'deleteSession'])->name('ai.session.delete');

    // Pengaturan Akun Owner
    Route::get('/akun',                [\App\Http\Controllers\OwnerAkunController::class, 'index'])->name('akun.index');
    Route::put('/akun/update',         [\App\Http\Controllers\OwnerAkunController::class, 'update'])->name('akun.update');
    Route::post('/akun/check-username',[\App\Http\Controllers\OwnerAkunController::class, 'checkUsername'])->name('akun.check-username');
});
// ────────────────────────────────────────────────────────────────────────────

Route::get('/check-availability', [RegisterController::class, 'checkAvailability']);

Route::get('/kasir/qr-struk/{uuid}', [KasirOrderHistoryController::class, 'showQrStruk'])->name('kasir.qr-struk');

Route::get('/outlet/{page_name}', [PageOutletController::class, 'show'])->name('outlet.show');
Route::get('/outlet/{page_name}/search', [PageOutletController::class, 'search'])->name('outlet.search');
Route::get('/outlet/{page_name}/menu', [PageOutletController::class, 'allMenu'])->name('outlet.menu.all');
Route::post('/outlet/{page_name}/voucher/apply', [PageOutletController::class, 'applyVoucher'])->name('outlet.voucher.apply');
Route::get('/outlet/{page_name}/meja', [PageOutletController::class, 'getAvailableMeja'])->name('outlet.meja.available');

// Proteksi Halaman
Route::middleware(['auth', 'role:kasir', 'cek.langganan'])->group(function () {
    // Route untuk akses file private (bukti bayar & pengeluaran)
    Route::get('/private/bukti_bayar/{filename}', function ($filename) {
        $path = storage_path('app/private/bukti_bayar/' . $filename);
        if (!file_exists($path)) abort(404);
        return response()->file($path);
    })->name('private.bukti_bayar');
    
    Route::get('/private/pengeluaran/{filename}', function ($filename) {
        $path = storage_path('app/private/pengeluaran/' . $filename);
        if (!file_exists($path)) abort(404);
        return response()->file($path);
    })->name('private.pengeluaran');
    
    Route::get('/kasir/index', [KasirController::class, 'index'])->name('kasir.dashboard');
    Route::get('/kasir/kelola-menu', [KasirMenuController::class, 'index'])->name('kasir.menu.index');
    Route::post('/kasir/kelola-menu/store', [KasirMenuController::class, 'store'])->name('kasir.menu.store');
    Route::get('/kasir/menu/search', [KasirMenuController::class, 'search'])->name('kasir.menu.search');
    Route::put('/kasir/menu/{id}', [KasirMenuController::class, 'update'])->name('kasir.menu.update');
    Route::delete('/kasir/menu/{id}', [KasirMenuController::class, 'destroy'])->name('kasir.menu.destroy');
    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
    Route::post('/kasir/bayar/{order}', [KasirController::class, 'bayar'])->name('kasir.bayar');
    Route::get('/kasir/order/create', [KasirOrderController::class, 'index'])->name('kasir.order.create');
    Route::post('/kasir/order/store', [KasirOrderController::class, 'store'])->name('kasir.order.store');
    Route::post('/kasir/order/store-pay', [KasirOrderController::class, 'storeAndPay'])->name('kasir.order.storeAndPay');
    Route::post('/kasir/order/update/{order}', [KasirOrderController::class, 'update'])->name('kasir.order.update');
    Route::delete('/kasir/order/{order}', [KasirController::class, 'destroy'])->name('kasir.order.destroy');
    Route::get('/kasir/riwayat', [KasirOrderHistoryController::class, 'index'])->name('kasir.riwayat.index');
    Route::get('/kasir/order-batal', [KasirOrderBatalController::class, 'index'])->name('kasir.order-batal.index');
    Route::get('/kasir/print-struk/{uuid}', [KasirOrderHistoryController::class, 'printStruk'])->name('kasir.print-struk');
    Route::get('/kasir/print-bt/{uuid}', [KasirOrderHistoryController::class, 'printBluetooth'])->name('kasir.print-bt');
    Route::get('/kasir/print-kitchen-bt/{order}', [KasirController::class, 'printKitchenBluetooth'])->name('kasir.print-kitchen-bt');
    Route::get('/kasir/pengaturan-form', [KasirFormController::class, 'index'])->name('kasir.pengaturan.index');
    Route::post('/kasir/pengaturan-form/update', [KasirFormController::class, 'update'])->name('kasir.pengaturan.update');
    // Voucher routes
    Route::get('/kasir/voucher', [KasirVoucherController::class, 'index'])->name('kasir.voucher.index');
    Route::post('/kasir/voucher', [KasirVoucherController::class, 'store'])->name('kasir.voucher.store');
    Route::delete('/kasir/voucher/{voucher}', [KasirVoucherController::class, 'destroy'])->name('kasir.voucher.destroy');
    Route::post('/kasir/voucher/check-kode', [KasirVoucherController::class, 'checkKode'])->name('kasir.voucher.check-kode');
    // Cek voucher saat order (validasi + ambil data potongan)
    Route::post('/kasir/voucher/apply', [KasirVoucherController::class, 'applyVoucher'])->name('kasir.voucher.apply');

    // Nomor Meja routes
    Route::get('/kasir/meja', [KasirMejaController::class, 'index'])->name('kasir.meja.index');
    Route::post('/kasir/meja', [KasirMejaController::class, 'store'])->name('kasir.meja.store');
    Route::delete('/kasir/meja/{meja}', [KasirMejaController::class, 'destroy'])->name('kasir.meja.destroy');

    Route::get('/stok-management', [KasirStokController::class, 'index'])->name('kasir.stok.index');
    Route::post('/stok/store', [KasirStokController::class, 'store'])->name('kasir.stok.store');
    Route::post('/stok/update/{stok}', [KasirStokController::class, 'update'])->name('kasir.stok.update');
    Route::post('/stok/delete/{stok}', [KasirStokController::class, 'destroy'])->name('kasir.stok.delete');
    Route::post('/stok/update-warna/{stok}', [KasirStokController::class, 'updateWarna'])->name('kasir.stok.updateWarna');
    Route::post('/stok/atur-stok/{stok}', [KasirStokController::class, 'aturStok'])->name('kasir.stok.aturStok');
    Route::post('/kasir/order-batal/{order}/restore', [KasirOrderBatalController::class, 'restore'])->name('kasir.order-batal.restore');
    Route::get('/kasir/profile-outlet', [KasirProfileController::class, 'edit'])->name('kasir.profile-outlet.edit');
    Route::post('/kasir/profile-outlet', [KasirProfileController::class, 'update'])->name('kasir.profile-outlet.update');
    Route::get('/kasir/ikhtisar-bisnis', [KasirIkhtisarBisnisController::class, 'index'])->name('kasir.ikhtisar.index');
    Route::get('/kasir/ikhtisar-bisnis/export', [KasirIkhtisarBisnisController::class, 'export'])->name('kasir.ikhtisar.export');
    Route::get('/kasir/ikhtisar-bisnis/chart', [KasirIkhtisarBisnisController::class, 'getChartData'])->name('kasir.ikhtisar.chart');
    Route::get('/kasir/pengeluaran', [KasirLaporanPengeluaranController::class, 'index'])->name('kasir.pengeluaran.index');
    Route::post('/kasir/pengeluaran', [KasirLaporanPengeluaranController::class, 'store'])->name('kasir.pengeluaran.store');
    Route::patch('/kasir/pengeluaran/{id}/restore', [KasirLaporanPengeluaranController::class, 'restore'])->name('kasir.pengeluaran.restore');
    Route::put('/kasir/pengeluaran/{id}', [KasirLaporanPengeluaranController::class, 'update'])->name('kasir.pengeluaran.update');
    Route::delete('/kasir/pengeluaran/{id}', [KasirLaporanPengeluaranController::class, 'destroy'])->name('kasir.pengeluaran.destroy');
    Route::get('/kasir/pengeluaran/export', [KasirLaporanPengeluaranController::class, 'export'])->name('kasir.pengeluaran.export');
    Route::get('/kasir/profile-outlet', [KasirProfileController::class, 'edit'])->name('kasir.profile-outlet.edit');
    Route::post('/kasir/profile-outlet', [KasirProfileController::class, 'update'])->name('kasir.profile-outlet.update');
    Route::get('/kasir/profile-outlet/download-qr', [KasirProfileController::class, 'downloadQr'])->name('kasir.profile-outlet.download-qr');
    Route::post('/kasir/update-sound', [KasirController::class, 'updateSound'])->name('kasir.update-sound');
    Route::post('/kasir/order/sync', [KasirOrderController::class, 'syncOffline']);
    Route::get('/kasir/csrf-token', function() {
        return response()->json(['token' => csrf_token()]);
    });
    Route::post('/kasir/offline/check-synced', [KasirOrderController::class, 'checkOfflineSynced'])->name('kasir.offline.check-synced');
    Route::post('/kasir/sync-actions', [KasirController::class, 'syncActions'])->name('kasir.sync-actions');
    Route::post('/kasir/konfirmasi-bulk', [KasirController::class, 'bulkKonfirmasi'])->name('kasir.konfirmasi.bulk');
    Route::get('/kasir/notes', [KasirNoteController::class, 'index'])->name('kasir.notes.index');
    Route::post('/kasir/notes', [KasirNoteController::class, 'store'])->name('kasir.notes.store');
    Route::put('/kasir/notes/{note}', [KasirNoteController::class, 'update'])->name('kasir.notes.update');
    Route::delete('/kasir/notes/{note}', [KasirNoteController::class, 'destroy'])->name('kasir.notes.destroy');
    Route::post('/kasir/notes/{note}/toggle', [KasirNoteController::class, 'toggleStatus'])->name('kasir.notes.toggle');
    Route::get('/langganan', [KasirLanggananController::class, 'index'])->name('kasir.langganan.index');
    Route::post('/langganan/subscribe', [KasirLanggananController::class, 'subscribe'])->name('kasir.langganan.subscribe');
    Route::post('/langganan/unsubscribe', [KasirLanggananController::class, 'unsubscribe'])->name('kasir.langganan.unsubscribe');
    Route::get('/langganan/sukses', [KasirLanggananController::class, 'sukses'])->name('kasir.langganan.sukses');
    Route::get('/kasir/pengaturan-akun', [KasirAkunController::class, 'index'])->name('kasir.akun.index');
    Route::post('/kasir/pengaturan-akun/update', [KasirAkunController::class, 'update'])->name('kasir.akun.update');
    Route::post('/kasir/pengaturan-akun/cek-username', [KasirAkunController::class, 'checkUsername'])->name('kasir.akun.cek-username');
});

Route::get('/sitemap.xml', [\App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap');

Route::get('/{page_name}', [PageOutletController::class, 'show'])->name('outlet.public');
Route::post('/{page_name}/order', [PageOutletController::class, 'storeOrder'])->name('outlet.order.store');
Route::get('/{page_name}/konfirmasi/{uuid}', [PageOutletController::class, 'konfirmasi'])->name('outlet.order.konfirmasi');

Route::get('/reset-password/{token}', [PartnerResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [PartnerResetPasswordController::class, 'resetPassword'])->name('password.update');