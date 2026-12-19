<?php

namespace App\Models;

use CodeIgniter\Model;

class KelasModel extends Model
{
   protected $table = 'tb_kelas';
   protected $primaryKey = 'id_kelas';
   protected $allowedFields = ['kelas', 'jurusan']; // Diperbaiki

   public function getAllKelas()
   {
      return $this->findAll();
   }

   public function findOneBy( $value)
{
    return $this->where('id_kelas', $value)->first(); // SELECT * FROM table WHERE $column = $value LIMIT 1
}

   public function tambahKelas($kelas, $jurusan)
   {
      return $this->insert([
         'kelas' => $kelas,
         'jurusan' => $jurusan
      ]);
   }

   public function editKelas($kelas, $jurusan, $id) 
   {
      return $this->update($id, [
        'kelas' => $kelas,
        'jurusan' => $jurusan
    ]);
   }


   public function hapusKelas($idKelas)
   {
      return $this->delete($idKelas);
   }
}
