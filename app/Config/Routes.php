<?php
namespace Config;

use CodeIgniter\Router\RouteCollection;

$routes = Services::routes();

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Auth');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

/*
|--------------------------------------------------------------------------
| LANDINGPAGE
|--------------------------------------------------------------------------
*/
$routes->get('/', 'Landingpage::index');
$routes->get('landingpage', 'Landingpage::index');
$routes->get('about', 'Landingpage::about');
$routes->get('contact', 'Landingpage::contact');
$routes->post('landingpage/kirim-pesan', 'Landingpage::kirim_pesan');
$routes->get('feature', 'Landingpage::feature');
$routes->get('project', 'Landingpage::project');
$routes->get('prices', 'Landingpage::prices');
$routes->get('speedtest', 'Landingpage::speedtest');
$routes->get('team', 'Landingpage::team');
$routes->get('testimonial', 'Landingpage::testimonial');
$routes->get('pon', 'Landingpage::pon');
$routes->get('lapor', 'Landingpage::lapor');
$routes->get('feedback', 'Landingpage::feedback');


/*
|--------------------------------------------------------------------------
| ROOT & AUTHENTICATION
|--------------------------------------------------------------------------
*/
$routes->get('login', 'Auth::index');
$routes->post('auth/login', 'Auth::login', ['filter' => 'noauthmw']);
$routes->get('logout', 'Auth::logout');

/*
|--------------------------------------------------------------------------
| AUTHENTICATION PAGES
|--------------------------------------------------------------------------
*/
$routes->get('page/logout', 'Auth::page_logout', ['filter' => 'noauthmw']);
$routes->get('page/session_expired', 'Auth::page_session_expired', ['filter' => 'noauthmw']);

/*
|--------------------------------------------------------------------------
| PASSWORD RESET
|--------------------------------------------------------------------------
*/
$routes->get('forgot-password', 'Auth::forgotPasswordForm');
$routes->post('page/reset/send-otp', 'Auth::sendOtpEmail');
$routes->get('verify-otp', 'Auth::verifyOtpForm');
$routes->post('page/reset/verify-otp', 'Auth::verifyOtp');
$routes->get('update-password', 'Auth::updatePasswordForm');
$routes->post('page/reset/update-password', 'Auth::updatePassword');

/*
|--------------------------------------------------------------------------
| AUTH API
|--------------------------------------------------------------------------
*/
$routes->post('home/api/v1/last-menu', 'Auth::update_last_menu', ['filter' => 'jwt']);

/*
|--------------------------------------------------------------------------
| FILE VIEW
|--------------------------------------------------------------------------
*/
$routes->get('uploads/(:segment)/(:any)', 'Uploads_fileview::show/$1/$2', ['filter' => 'jwt']);

//Tagihan Pelanggan
$routes->group('other', ['namespace' => 'App\Controllers\Other'], static function ($routes) {
    // VIEW
    $routes->get('tagihan/(:segment)', 'TagihanPelanggan::tagihan/$1');
    $routes->get('qris/(:segment)', 'TagihanPelanggan::qris/$1');
    $routes->get('konfirmasi-bayar/(:segment)', 'TagihanPelanggan::konfirmasi_bayar/$1');

    // API
    $routes->get('api/tagihan/(:segment)', 'TagihanPelanggan::detail/$1');
    $routes->get('api/tunggakan/(:segment)', 'TagihanPelanggan::tunggakan/$1');
    $routes->get('api/tagihan/(:segment)/konfirmasi', 'TagihanPelanggan::riwayatKonfirmasi/$1');
    $routes->post('api/tagihan/(:segment)/konfirmasi', 'TagihanPelanggan::simpanKonfirmasi/$1');
});

/*
|--------------------------------------------------------------------------
| ADMIN INTERNET - DASHBOARD
|--------------------------------------------------------------------------
*/
$routes->get('admin-home', 'Admin\\Dashboard::index', ['filter' => 'jwt']);

// Master Paket Internet
$routes->get('admin-paket', 'Admin\\Paket::index', ['filter' => 'jwt']);
$routes->get('home/api/v1/paket', 'Admin\\Paket::apiDaftar', ['filter' => 'jwt']);
$routes->get('home/api/v1/paket/(:segment)', 'Admin\\Paket::apiDetail/$1', ['filter' => 'jwt']);
$routes->post('home/api/v1/paket', 'Admin\\Paket::apiSimpan', ['filter' => 'jwt']);
$routes->put('home/api/v1/paket/(:segment)', 'Admin\\Paket::apiUbah/$1', ['filter' => 'jwt']);
$routes->post('home/api/v1/paket/(:segment)/qris', 'Admin\\Paket::apiUploadQris/$1', ['filter' => 'jwt']);
$routes->delete('home/api/v1/paket/(:segment)/qris', 'Admin\\Paket::apiHapusQris/$1', ['filter' => 'jwt']);
$routes->delete('home/api/v1/paket/(:segment)', 'Admin\\Paket::apiHapus/$1', ['filter' => 'jwt']);

// Master Pelanggan Internet
$routes->get('admin-pelanggan', 'Admin\\Pelanggan::index', ['filter' => 'jwt']);
$routes->get('home/api/v1/pelanggan', 'Admin\\Pelanggan::apiDaftar', ['filter' => 'jwt']);
$routes->get('home/api/v1/pelanggan/(:segment)', 'Admin\\Pelanggan::apiDetail/$1', ['filter' => 'jwt']);
$routes->post('home/api/v1/pelanggan', 'Admin\\Pelanggan::apiSimpan', ['filter' => 'jwt']);
$routes->put('home/api/v1/pelanggan/(:segment)', 'Admin\\Pelanggan::apiUbah/$1', ['filter' => 'jwt']);

// Update koordinat Maps dan kirim gambar Maps ke Telegram
$routes->post('home/api/v1/pelanggan/(:segment)/maps', 'Admin\\Pelanggan::apiUbahMaps/$1', ['filter' => 'jwt']);

$routes->patch('home/api/v1/pelanggan/(:segment)/status', 'Admin\\Pelanggan::apiUbahStatus/$1', ['filter' => 'jwt']);
$routes->patch('home/api/v1/pelanggan/(:segment)/catatan', 'Admin\Pelanggan::apiUbahCatatan/$1', ['filter' => 'jwt']);
$routes->delete('home/api/v1/pelanggan/(:segment)', 'Admin\\Pelanggan::apiHapus/$1', ['filter' => 'jwt']);


//Maps pelanggan
$routes->get('admin-maps', 'Admin\\Maps::index', ['filter' => 'jwt']);
$routes->get('home/api/v1/maps', 'Admin\\Maps::apiData', ['filter' => 'jwt']);

// Buat Tagihan Bulanan
$routes->get('admin-tagihan-buat', 'Admin\\Tagihan::buat', ['filter' => 'jwt']);
$routes->post('home/api/v1/tagihan/buat', 'Admin\\Tagihan::apiBuat', ['filter' => 'jwt']);
// Tagihan Bulanan
$routes->get('admin-tagihan-bulanan', 'Admin\\TagihanBulanan::index', ['filter' => 'jwt']);
$routes->get('home/api/v1/tagihan-bulanan', 'Admin\\TagihanBulanan::apiDaftar', ['filter' => 'jwt']);
$routes->get('home/api/v1/tagihan-bulanan/(:num)', 'Admin\\TagihanBulanan::apiDetail/$1', ['filter' => 'jwt']);
$routes->post('home/api/v1/tagihan-bulanan/(:num)/bayar', 'Admin\\TagihanBulanan::apiBayar/$1', ['filter' => 'jwt']);
$routes->put('home/api/v1/tagihan-bulanan/(:num)', 'Admin\\TagihanBulanan::apiUbah/$1', ['filter' => 'jwt']);
$routes->delete('home/api/v1/tagihan-bulanan/(:num)', 'Admin\\TagihanBulanan::apiHapus/$1', ['filter' => 'jwt']);
//Kirim Email Tagihan Bulanan
$routes->post('home/api/v1/tagihan-bulanan/(:segment)/email', 'Admin\TagihanBulanan::apiKirimEmailTunggakan/$1');
// Tagihan Lunas
$routes->get('admin-tagihan-lunas', 'Admin\\TagihanLunas::index', ['filter' => 'jwt']);
$routes->get('home/api/v1/tagihan-lunas', 'Admin\\TagihanLunas::apiDaftar', ['filter' => 'jwt']);
$routes->get('home/api/v1/tagihan-lunas/(:num)', 'Admin\\TagihanLunas::apiDetail/$1', ['filter' => 'jwt']);
$routes->put('home/api/v1/tagihan-lunas/(:num)', 'Admin\\TagihanLunas::apiUbah/$1', ['filter' => 'jwt']);
$routes->delete('home/api/v1/tagihan-lunas/(:num)', 'Admin\\TagihanLunas::apiHapus/$1', ['filter' => 'jwt']);
// Konfirmasi Bayar
$routes->get('admin-konfirmasi-bayar', 'Admin\\KonfirmasiBayar::index', ['filter' => 'jwt']);
$routes->get('home/api/v1/konfirmasi-bayar', 'Admin\\KonfirmasiBayar::apiDaftar', ['filter' => 'jwt']);
$routes->get('home/api/v1/konfirmasi-bayar/(:segment)', 'Admin\\KonfirmasiBayar::apiDetail/$1', ['filter' => 'jwt']);
$routes->delete('home/api/v1/konfirmasi-bayar/(:segment)', 'Admin\\KonfirmasiBayar::apiHapus/$1', ['filter' => 'jwt']);

// Tagihan Lain
$routes->get('admin-tagihan-lain', 'Admin\\Tagihan_lain::index', ['filter' => 'jwt']);
$routes->get('home/api/v1/tagihan-lain', 'Admin\\Tagihan_lain::apiDaftar', ['filter' => 'jwt']);
$routes->get('home/api/v1/tagihan-lain/pelanggan-aktif', 'Admin\\Tagihan_lain::apiPelangganAktif', ['filter' => 'jwt']);
$routes->post('home/api/v1/tagihan-lain', 'Admin\\Tagihan_lain::apiSimpan', ['filter' => 'jwt']);
$routes->put('home/api/v1/tagihan-lain/(:segment)', 'Admin\\Tagihan_lain::apiUbah/$1', ['filter' => 'jwt']);
$routes->delete('home/api/v1/tagihan-lain/(:segment)', 'Admin\\Tagihan_lain::apiHapus/$1', ['filter' => 'jwt']);


// Pengeluaran
$routes->get('admin-pengeluaran', 'Admin\\Pengeluaran::index', ['filter' => 'jwt']);
$routes->get('home/api/v1/pengeluaran', 'Admin\\Pengeluaran::apiDaftar', ['filter' => 'jwt']);
$routes->get('home/api/v1/pengeluaran/(:segment)', 'Admin\\Pengeluaran::apiDetail/$1', ['filter' => 'jwt']);
$routes->post('home/api/v1/pengeluaran', 'Admin\\Pengeluaran::apiSimpan', ['filter' => 'jwt']);
$routes->put('home/api/v1/pengeluaran/(:segment)', 'Admin\\Pengeluaran::apiUbah/$1', ['filter' => 'jwt']);
$routes->delete('home/api/v1/pengeluaran/(:segment)', 'Admin\\Pengeluaran::apiHapus/$1', ['filter' => 'jwt']);

//laporan Keuangan
$routes->get('admin-laporan', 'Admin\Laporan::index');

//Informasi
$routes->get('admin-informasi', 'Admin\\Informasi::index', ['filter' => 'jwt']);
$routes->get('home/api/v1/informasi', 'Admin\\Informasi::apiList', ['filter' => 'jwt']);
$routes->get('home/api/v1/informasi/(:segment)', 'Admin\\Informasi::apiDetail/$1', ['filter' => 'jwt']);
$routes->post('home/api/v1/informasi', 'Admin\\Informasi::apiCreate', ['filter' => 'jwt']);
$routes->put('home/api/v1/informasi/(:segment)', 'Admin\\Informasi::apiUpdate/$1', ['filter' => 'jwt']);
$routes->post('home/api/v1/informasi/(:segment)/upload', 'Admin\\Informasi::apiUpload/$1', ['filter' => 'jwt']);
$routes->delete('home/api/v1/informasi/(:segment)/file', 'Admin\\Informasi::apiHapusFile/$1', ['filter' => 'jwt']);
$routes->delete('home/api/v1/informasi/(:segment)', 'Admin\\Informasi::apiDelete/$1', ['filter' => 'jwt']);

// Feedback
$routes->get('admin-feedback', 'Admin\\Feedback::index', ['filter' => 'jwt']);
$routes->get('home/api/v1/feedback', 'Admin\\Feedback::apiDaftar', ['filter' => 'jwt']);
$routes->get('home/api/v1/feedback/(:segment)', 'Admin\\Feedback::apiDetail/$1', ['filter' => 'jwt']);
$routes->post('home/api/v1/feedback', 'Admin\\Feedback::apiSimpan', ['filter' => 'jwt']);
$routes->put('home/api/v1/feedback/(:segment)', 'Admin\\Feedback::apiUbah/$1', ['filter' => 'jwt']);
$routes->delete('home/api/v1/feedback/(:segment)', 'Admin\\Feedback::apiHapus/$1', ['filter' => 'jwt']);

// Email
$routes->get('admin-email', 'Admin\\Email::index', ['filter' => 'jwt']);
$routes->get('admin-email-kirimemail_plg', 'Admin\\Email::kirimemail_plg', ['filter' => 'jwt']);
$routes->get('admin-email-kirimemail_semua', 'Admin\\Email::kirimemail_semua', ['filter' => 'jwt']);
$routes->get('admin-email-kirimemail_semua/(:segment)', 'Admin\\Email::kirimemail_semua/$1', ['filter' => 'jwt']);
$routes->get('admin-email-kirimemail_umum', 'Admin\\Email::kirimemail_umum', ['filter' => 'jwt']);
$routes->get('home/api/v1/email', 'Admin\\Email::apiDaftar', ['filter' => 'jwt']);
$routes->get('home/api/v1/email/(:segment)', 'Admin\\Email::apiDetail/$1', ['filter' => 'jwt']);
$routes->post('home/api/v1/email', 'Admin\\Email::apiSimpan', ['filter' => 'jwt']);
$routes->put('home/api/v1/email/(:segment)', 'Admin\\Email::apiUbah/$1', ['filter' => 'jwt']);
$routes->delete('home/api/v1/email/(:segment)', 'Admin\\Email::apiHapus/$1', ['filter' => 'jwt']);
$routes->post('home/api/v1/email/kirim-pelanggan', 'Admin\\Email::apiKirimPelanggan', ['filter' => 'jwt']);
$routes->post('home/api/v1/email/kirim-umum', 'Admin\\Email::apiKirimUmum', ['filter' => 'jwt']);
$routes->post('home/api/v1/email/(:segment)/kirim-semua', 'Admin\\Email::apiKirimSemua/$1', ['filter' => 'jwt']);

//Akun Admin
$routes->get('admin-akun-admin','Admin\\AkunAdmin::index',['filter'=>'jwt']);
$routes->get('home/api/v1/akun-admin','Admin\\AkunAdmin::apiDaftar',['filter'=>'jwt']);
$routes->get('home/api/v1/akun-admin/(:segment)','Admin\\AkunAdmin::apiDetail/$1',['filter'=>'jwt']);
$routes->post('home/api/v1/akun-admin','Admin\\AkunAdmin::apiSimpan',['filter'=>'jwt']);
$routes->put('home/api/v1/akun-admin/(:segment)','Admin\\AkunAdmin::apiUbah/$1',['filter'=>'jwt']);
$routes->delete('home/api/v1/akun-admin/(:segment)','Admin\\AkunAdmin::apiHapus/$1',['filter'=>'jwt']);

// Backup Database
$routes->get('admin-backup-database','Admin\\BackupDatabase::index',['filter'=>'jwt']);
$routes->get('home/api/v1/backup-database','Admin\\BackupDatabase::apiDaftar',['filter'=>'jwt']);
$routes->post('home/api/v1/backup-database','Admin\\BackupDatabase::apiBuat',['filter'=>'jwt']);
$routes->get('home/api/v1/backup-database/download/(:segment)','Admin\\BackupDatabase::apiUnduh/$1',['filter'=>'jwt']);
$routes->delete('home/api/v1/backup-database/(:segment)','Admin\\BackupDatabase::apiHapus/$1',['filter'=>'jwt']);

// Struk
$routes->get('admin-struk', 'Struk::index', ['filter' => 'jwt']);
$routes->get('home/api/v1/struk/bulanan/(:num)', 'Struk::apiBulanan/$1', ['filter' => 'jwt']);
$routes->get('home/api/v1/struk/tagihan-lain/(:segment)', 'Struk::apiTagihanLain/$1', ['filter' => 'jwt']);



/*
|--------------------------------------------------------------------------
| PELANGGAN INTERNET - DASHBOARD
|--------------------------------------------------------------------------
*/
$routes->get('pelanggan/home', 'Pelanggan\\Dashboard::index', ['filter' => 'jwt']);

/*
|--------------------------------------------------------------------------
| PELANGGAN INTERNET - TAGIHAN
|--------------------------------------------------------------------------
*/
$routes->get('internet/pelanggan/tagihan', 'Pelanggan\\Tagihan::index', ['filter' => 'jwt']);
$routes->get('home/api/v1/pelanggan/tagihan', 'Pelanggan\\TagihanApi::index', ['filter' => 'jwt']);
$routes->get('home/api/v1/pelanggan/tagihan/(:num)', 'Pelanggan\\TagihanApi::show/$1', ['filter' => 'jwt']);

/*
|--------------------------------------------------------------------------
| TEKNISI INTERNET - DASHBOARD
|--------------------------------------------------------------------------
*/
$routes->get('teknisi/home', 'Teknisi\\Dashboard::index', ['filter' => 'jwt']);

/*
|--------------------------------------------------------------------------
| INTERNET - STRUK & PEMBAYARAN API
|--------------------------------------------------------------------------
*/
$routes->get('home/api/v1/struk/tagihan/(:segment)', 'Internet\\StrukApi::tagihan/$1', ['filter' => 'jwt']);
$routes->get('home/api/v1/struk/qris/(:segment)', 'Internet\\StrukApi::qris/$1', ['filter' => 'jwt']);
$routes->get('home/api/v1/struk/qris-file/(:segment)', 'Internet\\StrukApi::qrisImage/$1', ['filter' => 'jwt']);
$routes->post('home/api/v1/struk/konfirmasi/(:segment)', 'Internet\\StrukApi::konfirmasi/$1', ['filter' => 'jwt']);
$routes->get('home/api/v1/struk/bukti-bayar/(:segment)', 'Internet\\StrukApi::bukti/$1', ['filter' => 'jwt']);