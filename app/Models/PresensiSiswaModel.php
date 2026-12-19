<?php

namespace App\Models;

use App\Models\PresensiBaseModel;
use CodeIgniter\I18n\Time;

class PresensiSiswaModel extends PresensiBaseModel implements PresensiInterface
{
   protected $allowedFields = [
      'id_siswa',
      'id_kelas',
      'tanggal',
      'jam_masuk',
      'jam_keluar',
      'id_kehadiran',
      'keterangan'
   ];

   protected $table = 'tb_presensi_siswa';

   public function cekAbsen(string|int $id, string|Time $date)
   {
      $result = $this->where(['id_siswa' => $id, 'tanggal' => $date])->first();
      return empty($result) ? false : $result[$this->primaryKey];
   }

   public function absenMasuk(string $id, $date, $time, $idKelas = '')
   {
      $hasil = ($time > '08:00') ? 'Terlambat' : 'Tepat Waktu';

      $this->save([
         'id_siswa' => $id,
         'id_kelas' => $idKelas,
         'tanggal' => $date,
         'jam_masuk' => $time,
         'id_kehadiran' => Kehadiran::Hadir->value,
         'keterangan' => $hasil
      ]);
   }

   public function absenKeluar(string $id, $time)
   {
      $hasil = ($time > '16:00') ? 'Tepat Waktu' : 'Pulang Cepat';

      $this->update($id, [
         'jam_keluar' => $time,
         'keterangan' => $hasil
      ]);
   }

   public function getPresensiByIdSiswaTanggal($idSiswa, $date)
   {
      return $this->where(['id_siswa' => $idSiswa, 'tanggal' => $date])->first();
   }

   public function getPresensiById($idPresensi)
   {
      return $this->where([$this->primaryKey => $idPresensi])->first();
   }

   public function getPresensiByKelasTanggal($idKelas, $tanggal)
   {
      return $this->db->table('tb_siswa')
         ->select('
            tb_siswa.id_siswa,
            tb_siswa.nama_siswa,
            tb_siswa.nis,
            tb_siswa.no_hp,
            tb_kelas.kelas,
            tb_kelas.jurusan,
            tb_presensi_siswa.id_presensi,
            tb_presensi_siswa.tanggal,
            tb_presensi_siswa.jam_masuk,
            tb_presensi_siswa.jam_keluar,
            tb_presensi_siswa.id_kehadiran,
            tb_presensi_siswa.keterangan
         ')
         ->join('tb_kelas', 'tb_siswa.id_kelas = tb_kelas.id_kelas')
         ->join('tb_presensi_siswa', "tb_siswa.id_siswa = tb_presensi_siswa.id_siswa AND tb_presensi_siswa.tanggal = '$tanggal'", 'left')
         ->where('tb_siswa.id_kelas', $idKelas)
         ->orderBy('tb_siswa.nama_siswa', 'ASC')
         ->get()
         ->getResultArray();
   }

   public function getPresensiByKehadiran(string $idKehadiran, $tanggal)
   {
      $this->join(
         'tb_siswa',
         "tb_presensi_siswa.id_siswa = tb_siswa.id_siswa AND tb_presensi_siswa.tanggal = '$tanggal'",
         'right'
      );

      if ($idKehadiran == '4') {
         $result = $this->findAll();
         $filteredResult = [];

         foreach ($result as $value) {
            if (!in_array($value['id_kehadiran'], ['1', '2', '3'])) {
               $filteredResult[] = $value;
            }
         }

         return $filteredResult;
      } else {
         return $this->where(['tb_presensi_siswa.id_kehadiran' => $idKehadiran])->findAll();
      }
   }

   public function updatePresensi($idPresensi = NULL, $idSiswa, $idKelas, $tanggal, $idKehadiran, $jamMasuk = NULL, $jamKeluar = NULL, $keterangan = NULL, $ket = NULL)
   {
      $presensi = $this->getPresensiByIdSiswaTanggal($idSiswa, $tanggal);

      $data = [
         'id_siswa' => $idSiswa,
         'id_kelas' => $idKelas,
         'tanggal' => $tanggal,
         'id_kehadiran' => $idKehadiran,
         'keterangan' => $keterangan ?? $presensi['keterangan'] ?? ''
      ];

      if ($idPresensi !== null) {
         $data[$this->primaryKey] = $idPresensi;
      }

      if ($jamMasuk !== null) {
         $data['jam_masuk'] = $jamMasuk;
      }

      if ($jamKeluar !== null) {
         $data['jam_keluar'] = $jamKeluar;
      }

      return $this->save($data);
   }
}
