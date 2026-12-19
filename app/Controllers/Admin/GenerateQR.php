<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;


use App\Models\KelasModel;
use App\Models\SiswaModel;

class GenerateQR extends BaseController
{
   protected SiswaModel $siswaModel;
   protected KelasModel $kelasModel;



   public function __construct()
   {
      $this->siswaModel = new SiswaModel();
      $this->kelasModel = new KelasModel();


   }

   public function index()
   {
     // 1. Ambil semua data siswa & kelas (kode yang sudah ada)
    $siswa = $this->siswaModel->getAllSiswaWithKelas();
    $kelas = $this->kelasModel->getAllKelas();

    // 2. Siapkan logic untuk menghitung jumlah siswa per kelas
    // Gunakan foreach dengan reference (&) agar array $kelas bisa langsung diubah
    foreach ($kelas as &$k) {
        // Hitung siswa berdasarkan id_kelas dari setiap perulangan
        $jumlahSiswa = $this->siswaModel->where('id_kelas', $k['id_kelas'])->countAllResults();
        
        // 3. Tambahkan hasil hitungan ke dalam array kelas
        $k['jumlah_siswa'] = $jumlahSiswa;
    }


      $data = [
         'title' => 'Generate QR Code',
         'ctx' => 'qr',
         'siswa' => $siswa,
         'kelas' => $kelas,
      ];

      return view('admin/generate-qr/generate-qr', $data);
   }

   public function getSiswaByKelas()
   {
      $idKelas = $this->request->getVar('idKelas');

      $siswa = $this->siswaModel->getSiswaByKelas($idKelas);

      return $this->response->setJSON($siswa);
   }
}
