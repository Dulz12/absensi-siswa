<?php

namespace App\Models;

use CodeIgniter\Model;

class PetugasModel extends Model
{
   protected $table = 'users';
   protected $primaryKey = 'id';
   protected $useTimestamps = true; // Aktifkan otomatis isi created_at dan updated_at

   // Kolom yang boleh diisi (untuk insert/save/update)
   protected $allowedFields = [
      'email',
      'username',
      'password_hash',
      'is_superadmin',
      'active',
      'status',
      'status_message',
      'created_at',
      'updated_at',
   ];

   // Ambil semua data petugas
   public function getAllPetugas()
   {
      return $this->findAll();
   }

   // Ambil data petugas berdasarkan ID
   public function getPetugasById($id)
   {
      return $this->where([$this->primaryKey => $id])->first();
   }

   // Update data petugas
   public function savePetugas($idPetugas, $email, $username, $passwordHash, $role)
   {
      return $this->save([
         $this->primaryKey => $idPetugas,
         'email'           => $email,
         'username'        => $username,
         'password_hash'   => $passwordHash,
         'is_superadmin'   => $role ?? '0',
         'status'          => 'active',
         'active'          => 1,
      ]);
   }

   // Insert data petugas baru (aktif otomatis)
   public function insertPetugasBaru($email, $username, $passwordHash, $role)
   {
      return $this->insert([
         'email'           => $email,
         'username'        => $username,
         'password_hash'   => $passwordHash,
         'is_superadmin'   => $role ?? '0',
         'status'          => 'active',
         'active'          => 1,
         'created_at'      => date('Y-m-d H:i:s'),
         'updated_at'      => date('Y-m-d H:i:s'),
      ]);
   }
}
