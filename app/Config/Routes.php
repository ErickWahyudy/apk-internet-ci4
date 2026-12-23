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
| ROOT & AUTHENTICATION
|--------------------------------------------------------------------------
*/
$routes->get('/', 'Auth::index');
$routes->get('login', 'Auth::index');
$routes->post('auth/login', 'Auth::login', ['filter' => 'noauthmw']);
$routes->get('logout', 'Auth::logout');

/*
|--------------------------------------------------------------------------
| LANDINGPAGE
|--------------------------------------------------------------------------
*/
$routes->get('landingpage', 'Landingpage::index', ['filter' => 'noauthmw']);
$routes->get('kalender_umpo', 'Landingpage::kalender', ['filter' => 'noauthmw']);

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

/*
|--------------------------------------------------------------------------
| ADMIN INTERNET - DASHBOARD
|--------------------------------------------------------------------------
*/
$routes->get('admin/home', 'Admin\\Dashboard::index', ['filter' => 'jwt']);

// Master Paket Internet
$routes->get('internet/admin/paket', 'Admin\\Paket::index', ['filter' => 'jwt']);
$routes->get('home/api/v1/paket', 'Admin\\Paket::apiDaftar', ['filter' => 'jwt']);
$routes->get('home/api/v1/paket/(:segment)', 'Admin\\Paket::apiDetail/$1', ['filter' => 'jwt']);
$routes->post('home/api/v1/paket', 'Admin\\Paket::apiSimpan', ['filter' => 'jwt']);
$routes->put('home/api/v1/paket/(:segment)', 'Admin\\Paket::apiUbah/$1', ['filter' => 'jwt']);
$routes->post('home/api/v1/paket/(:segment)/qris', 'Admin\\Paket::apiUploadQris/$1', ['filter' => 'jwt']);
$routes->delete('home/api/v1/paket/(:segment)/qris', 'Admin\\Paket::apiHapusQris/$1', ['filter' => 'jwt']);
$routes->delete('home/api/v1/paket/(:segment)', 'Admin\\Paket::apiHapus/$1', ['filter' => 'jwt']);

// Master Pelanggan Internet
$routes->get('internet/admin/pelanggan', 'Admin\\Pelanggan::index', ['filter' => 'jwt']);
$routes->get('home/api/v1/pelanggan', 'Admin\\Pelanggan::apiDaftar', ['filter' => 'jwt']);
$routes->get('home/api/v1/pelanggan/(:segment)', 'Admin\\Pelanggan::apiDetail/$1', ['filter' => 'jwt']);
$routes->post('home/api/v1/pelanggan', 'Admin\\Pelanggan::apiSimpan', ['filter' => 'jwt']);
$routes->put('home/api/v1/pelanggan/(:segment)', 'Admin\\Pelanggan::apiUbah/$1', ['filter' => 'jwt']);

// Update koordinat Maps dan kirim gambar Maps ke Telegram
$routes->post('home/api/v1/pelanggan/(:segment)/maps', 'Admin\\Pelanggan::apiUbahMaps/$1', ['filter' => 'jwt']);

$routes->patch('home/api/v1/pelanggan/(:segment)/status', 'Admin\\Pelanggan::apiUbahStatus/$1', ['filter' => 'jwt']);
$routes->delete('home/api/v1/pelanggan/(:segment)', 'Admin\\Pelanggan::apiHapus/$1', ['filter' => 'jwt']);

// Buat Tagihan Bulanan
$routes->get('internet/admin/tagihan/buat', 'Admin\\Tagihan::buat', ['filter' => 'jwt']);
$routes->post('home/api/v1/tagihan/buat', 'Admin\\Tagihan::apiBuat', ['filter' => 'jwt']);
// Tagihan Bulanan
$routes->get('internet/admin/tagihan-bulanan', 'Admin\\TagihanBulanan::index', ['filter' => 'jwt']);
$routes->get('home/api/v1/tagihan-bulanan', 'Admin\\TagihanBulanan::apiDaftar', ['filter' => 'jwt']);
$routes->get('home/api/v1/tagihan-bulanan/(:num)', 'Admin\\TagihanBulanan::apiDetail/$1', ['filter' => 'jwt']);
$routes->post('home/api/v1/tagihan-bulanan/(:num)/bayar', 'Admin\\TagihanBulanan::apiBayar/$1', ['filter' => 'jwt']);
$routes->put('home/api/v1/tagihan-bulanan/(:num)', 'Admin\\TagihanBulanan::apiUbah/$1', ['filter' => 'jwt']);
$routes->delete('home/api/v1/tagihan-bulanan/(:num)', 'Admin\\TagihanBulanan::apiHapus/$1', ['filter' => 'jwt']);
// Tagihan Lunas
$routes->get('internet/admin/tagihan-lunas', 'Admin\\TagihanLunas::index', ['filter' => 'jwt']);
$routes->get('home/api/v1/tagihan-lunas', 'Admin\\TagihanLunas::apiDaftar', ['filter' => 'jwt']);
$routes->get('home/api/v1/tagihan-lunas/(:num)', 'Admin\\TagihanLunas::apiDetail/$1', ['filter' => 'jwt']);
$routes->put('home/api/v1/tagihan-lunas/(:num)', 'Admin\\TagihanLunas::apiUbah/$1', ['filter' => 'jwt']);
$routes->delete('home/api/v1/tagihan-lunas/(:num)', 'Admin\\TagihanLunas::apiHapus/$1', ['filter' => 'jwt']);

// Tagihan Lain
$routes->get('internet/admin/tagihan-lain', 'Admin\\Tagihan_lain::index', ['filter' => 'jwt']);
$routes->get('home/api/v1/tagihan-lain', 'Admin\\Tagihan_lain::apiDaftar', ['filter' => 'jwt']);
$routes->get('home/api/v1/tagihan-lain/pelanggan-aktif', 'Admin\\Tagihan_lain::apiPelangganAktif', ['filter' => 'jwt']);
$routes->post('home/api/v1/tagihan-lain', 'Admin\\Tagihan_lain::apiSimpan', ['filter' => 'jwt']);
$routes->put('home/api/v1/tagihan-lain/(:segment)', 'Admin\\Tagihan_lain::apiUbah/$1', ['filter' => 'jwt']);
$routes->delete('home/api/v1/tagihan-lain/(:segment)', 'Admin\\Tagihan_lain::apiHapus/$1', ['filter' => 'jwt']);


// Pengeluaran
$routes->get('internet/admin/pengeluaran', 'Admin\\Pengeluaran::index', ['filter' => 'jwt']);
$routes->get('home/api/v1/pengeluaran', 'Admin\\Pengeluaran::apiDaftar', ['filter' => 'jwt']);
$routes->get('home/api/v1/pengeluaran/(:segment)', 'Admin\\Pengeluaran::apiDetail/$1', ['filter' => 'jwt']);
$routes->post('home/api/v1/pengeluaran', 'Admin\\Pengeluaran::apiSimpan', ['filter' => 'jwt']);
$routes->put('home/api/v1/pengeluaran/(:segment)', 'Admin\\Pengeluaran::apiUbah/$1', ['filter' => 'jwt']);
$routes->delete('home/api/v1/pengeluaran/(:segment)', 'Admin\\Pengeluaran::apiHapus/$1', ['filter' => 'jwt']);

//laporan Keuangan
$routes->get('internet/admin/laporan', 'Admin\Laporan::index');

//Informasi
$routes->get('internet/admin/informasi', 'Admin\\Informasi::index', ['filter' => 'jwt']);
$routes->get('home/api/v1/informasi', 'Admin\\Informasi::apiList', ['filter' => 'jwt']);
$routes->get('home/api/v1/informasi/(:segment)', 'Admin\\Informasi::apiDetail/$1', ['filter' => 'jwt']);
$routes->post('home/api/v1/informasi', 'Admin\\Informasi::apiCreate', ['filter' => 'jwt']);
$routes->put('home/api/v1/informasi/(:segment)', 'Admin\\Informasi::apiUpdate/$1', ['filter' => 'jwt']);
$routes->post('home/api/v1/informasi/(:segment)/upload', 'Admin\\Informasi::apiUpload/$1', ['filter' => 'jwt']);
$routes->delete('home/api/v1/informasi/(:segment)/file', 'Admin\\Informasi::apiHapusFile/$1', ['filter' => 'jwt']);
$routes->delete('home/api/v1/informasi/(:segment)', 'Admin\\Informasi::apiDelete/$1', ['filter' => 'jwt']);

// Feedback
$routes->get('internet/admin/feedback', 'Admin\\Feedback::index', ['filter' => 'jwt']);
$routes->get('home/api/v1/feedback', 'Admin\\Feedback::apiDaftar', ['filter' => 'jwt']);
$routes->get('home/api/v1/feedback/(:segment)', 'Admin\\Feedback::apiDetail/$1', ['filter' => 'jwt']);
$routes->post('home/api/v1/feedback', 'Admin\\Feedback::apiSimpan', ['filter' => 'jwt']);
$routes->put('home/api/v1/feedback/(:segment)', 'Admin\\Feedback::apiUbah/$1', ['filter' => 'jwt']);
$routes->delete('home/api/v1/feedback/(:segment)', 'Admin\\Feedback::apiHapus/$1', ['filter' => 'jwt']);

// Email
$routes->get('internet/admin/email', 'Admin\\Email::index', ['filter' => 'jwt']);
$routes->get('internet/admin/email/kirimemail_plg', 'Admin\\Email::kirimemail_plg', ['filter' => 'jwt']);
$routes->get('internet/admin/email/kirimemail_semua', 'Admin\\Email::kirimemail_semua', ['filter' => 'jwt']);
$routes->get('internet/admin/email/kirimemail_semua/(:segment)', 'Admin\\Email::kirimemail_semua/$1', ['filter' => 'jwt']);
$routes->get('internet/admin/email/kirimemail_umum', 'Admin\\Email::kirimemail_umum', ['filter' => 'jwt']);
$routes->get('home/api/v1/email', 'Admin\\Email::apiDaftar', ['filter' => 'jwt']);
$routes->get('home/api/v1/email/(:segment)', 'Admin\\Email::apiDetail/$1', ['filter' => 'jwt']);
$routes->post('home/api/v1/email', 'Admin\\Email::apiSimpan', ['filter' => 'jwt']);
$routes->put('home/api/v1/email/(:segment)', 'Admin\\Email::apiUbah/$1', ['filter' => 'jwt']);
$routes->delete('home/api/v1/email/(:segment)', 'Admin\\Email::apiHapus/$1', ['filter' => 'jwt']);
$routes->post('home/api/v1/email/kirim-pelanggan', 'Admin\\Email::apiKirimPelanggan', ['filter' => 'jwt']);
$routes->post('home/api/v1/email/kirim-umum', 'Admin\\Email::apiKirimUmum', ['filter' => 'jwt']);
$routes->post('home/api/v1/email/(:segment)/kirim-semua', 'Admin\\Email::apiKirimSemua/$1', ['filter' => 'jwt']);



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

/*
|--------------------------------------------------------------------------
| ROUTE LAMA - ADMIN PELANGGAN
|--------------------------------------------------------------------------
*/
$routes->post('internet/admin/pelanggan/store', 'Admin\\Pelanggan::apiSimpan', ['filter' => 'jwt']);
$routes->post('internet/admin/pelanggan/status/(:segment)', 'Admin\\Pelanggan::apiUbahStatus/$1', ['filter' => 'jwt']);

/*
|--------------------------------------------------------------------------
| ROUTE LAMA - ADMIN TAGIHAN LAIN
|--------------------------------------------------------------------------
*/
$routes->post('internet/admin/tagihan-lain/store', 'Admin\\TagihanLain::store', ['filter' => 'jwt']);
$routes->post('internet/admin/tagihan-lain/bayar/(:segment)', 'Admin\\TagihanLain::bayar/$1', ['filter' => 'jwt']);
$routes->post('internet/admin/tagihan-lain/delete/(:segment)', 'Admin\\TagihanLain::delete/$1', ['filter' => 'jwt']);

/*
|--------------------------------------------------------------------------
| ROUTE LAMA - ADMIN PENGELUARAN
|--------------------------------------------------------------------------
*/
$routes->post('internet/admin/pengeluaran/store', 'Admin\\Pengeluaran::store', ['filter' => 'jwt']);
$routes->post('internet/admin/pengeluaran/delete/(:segment)', 'Admin\\Pengeluaran::delete/$1', ['filter' => 'jwt']);

/*
|--------------------------------------------------------------------------
| ROUTE LAMA - ADMIN TAGIHAN
|--------------------------------------------------------------------------
*/
$routes->post('internet/admin/tagihan/store', 'Admin\\Tagihan::store', ['filter' => 'jwt']);
$routes->post('internet/admin/tagihan/bayar/(:num)', 'Admin\\Tagihan::bayar/$1', ['filter' => 'jwt']);
$routes->post('internet/admin/tagihan/delete/(:num)', 'Admin\\Tagihan::delete/$1', ['filter' => 'jwt']);

/*
|--------------------------------------------------------------------------
| ROUTE LAMA - STRUK
|--------------------------------------------------------------------------
*/
$routes->get('internet/struk/tagihan/(:segment)', 'Internet\\Struk::tagihan/$1', ['filter' => 'jwt']);
$routes->get('internet/struk/qris/(:segment)', 'Internet\\Struk::qris/$1', ['filter' => 'jwt']);
$routes->get('internet/qris-file/(:segment)', 'Internet\\Struk::qrisImage/$1', ['filter' => 'jwt']);
$routes->post('internet/struk/konfirmasi/(:segment)', 'Internet\\Struk::konfirmasi/$1', ['filter' => 'jwt']);
$routes->get('internet/bukti-bayar/(:segment)', 'Internet\\Struk::bukti/$1', ['filter' => 'jwt']);