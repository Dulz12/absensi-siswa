<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
// The Auto Routing (Legacy) is very dangerous. It is easy to create vulnerable apps
// where controller filters or CSRF protection are bypassed.
// If you don't want to define all routes, please use the Auto Routing (Improved).
// Set `$autoRoutesImproved` to true in `app/Config/Feature.php` and set the following to true.
// $routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.

// Scan
$routes->get('/', 'Scan::index');

$routes->group('scan', function (RouteCollection $routes) {
    $routes->get('', 'Scan::index');
    $routes->get('masuk', 'Scan::index/Masuk');
    $routes->get('pulang', 'Scan::index/Pulang');


    $routes->post('cek', 'Scan::cekKode');
});

// Admin
$routes->group('admin', function (RouteCollection $routes) {
    
    // Admin dashboard
    $routes->get('', 'Admin\Dashboard::index');
    $routes->get('dashboard', 'Admin\Dashboard::index');

    // admin lihat data siswa
    $routes->get('siswa', 'Admin\DataSiswa::index');
    $routes->post('siswa', 'Admin\DataSiswa::ambilDataSiswa');
    // admin tambah data siswa
    $routes->get('siswa/create', 'Admin\DataSiswa::formTambahSiswa');
    $routes->post('siswa/create', 'Admin\DataSiswa::saveSiswa');
    // admin edit data siswa
    $routes->get('siswa/edit/(:any)', 'Admin\DataSiswa::formEditSiswa/$1');
    $routes->post('siswa/edit', 'Admin\DataSiswa::updateSiswa');
    // admin hapus data siswa
    $routes->delete('siswa/delete/(:any)', 'Admin\DataSiswa::delete/$1');

    
    
    // Rute untuk Surat Perizinan
    $routes->get('surat-perizinan', 'Admin\DataAbsenSiswa::index');
    $routes->get('surat-perizinan/tambah', 'Admin\DataAbsenSiswa::tambahSurat');
    $routes->post('surat-perizinan/simpan', 'Admin\DataAbsenSiswa::simpanSurat');
    
    // PERBAIKAN: Mengubah ::edit menjadi ::editSurat
    $routes->get('surat-perizinan/edit/(:num)', 'Admin\DataAbsenSiswa::editSurat/$1');
    
    // PERBAIKAN: Mengubah ::update menjadi ::updateSurat
    $routes->post('surat-perizinan/update/(:num)', 'Admin\DataAbsenSiswa::updateSurat/$1');
    
    $routes->post('surat-perizinan/hapus/(:num)', 'Admin\DataAbsenSiswa::hapusSurat/$1');
    $routes->get('surat-perizinan/setujui/(:num)', 'Admin\DataAbsenSiswa::setujui/$1');
    $routes->get('surat-perizinan/tolak/(:num)', 'Admin\DataAbsenSiswa::tolak/$1');


    


    
    // --- Rute BARU untuk Manajemen Orang Tua di dalam Siswa ---
    $routes->post('siswa/orangtua', 'Admin\DataSiswa::ambilDataOrangtua');
    $routes->get('siswa/orangtua/tambah', 'Admin\DataSiswa::formTambahOrangtua');
    $routes->post('siswa/orangtua/simpan', 'Admin\DataSiswa::simpanOrangtua');
    $routes->get('siswa/orangtua/edit/(:num)', 'Admin\DataSiswa::formEditOrangtua/$1');
    $routes->post('siswa/orangtua/update/(:num)', 'Admin\DataSiswa::updateOrangtua/$1');
    $routes->post('siswa/orangtua/hapus/(:num)', 'Admin\DataSiswa::deleteOrangtua/$1');


    // admin lihat data absen siswa
    $routes->get('absen-siswa', 'Admin\DataAbsenSiswa::index');
    $routes->get('list-kelas', 'Admin\DataAbsenSiswa::listKelas');
    $routes->get('absen-siswa/hapus-kelas/(:num)', 'Admin\DataAbsenSiswa::hapusKelas/$1');
    $routes->post('absen-siswa', 'Admin\DataAbsenSiswa::ambilDataSiswa'); // ambil siswa berdasarkan kelas dan tanggal
    $routes->post('absen-siswa/kehadiran', 'Admin\DataAbsenSiswa::ambilKehadiran'); // ambil kehadiran siswa
    $routes->post('absen-siswa/edit', 'Admin\DataAbsenSiswa::ubahKehadiran'); // ubah kehadiran siswa
    $routes->get('absen-siswa/edit-kelas/(:num)', 'Admin\DataAbsenSiswa::editKelas/$1'); // ubah kehadiran siswa
    $routes->post('absen-siswa/edit-aksi/(:num)', 'Admin\DataAbsenSiswa::editKelasAksi/$1'); // ubah kehadiran siswa

    $routes->post('tambah-kelas', 'Admin\DataAbsenSiswa::tambahKelas'); // tambah data kelas

 

    // admin generate QR
    $routes->get('generate', 'Admin\GenerateQR::index');
    $routes->post('generate/siswa-by-kelas', 'Admin\GenerateQR::getSiswaByKelas');

    $routes->post('generate/siswa', 'Admin\QRGenerator::generateQrSiswa');


    // admin buat laporan
    $routes->get('laporan', 'Admin\GenerateLaporan::index');
    $routes->post('laporan/siswa', 'Admin\GenerateLaporan::generateLaporanSiswa');

    // superadmin lihat data petugas
    $routes->get('petugas', 'Admin\DataPetugas::index');
    $routes->post('petugas', 'Admin\DataPetugas::ambilDataPetugas');
    // superadmin tambah data petugas
    $routes->get('petugas/register', 'Admin\DataPetugas::registerPetugas');
    $routes->post('petugas/register', 'Admin\DataPetugas::saveRegisterPetugas');
    // superadmin edit data petugas
    $routes->get('petugas/edit/(:any)', 'Admin\DataPetugas::formEditPetugas/$1');
    $routes->post('petugas/edit', 'Admin\DataPetugas::updatePetugas');
    // superadmin hapus data petugas
    $routes->delete('petugas/delete/(:any)', 'Admin\DataPetugas::delete/$1');
});


/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
