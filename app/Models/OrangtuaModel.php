<?php

namespace App\Models;

use CodeIgniter\Model;

class OrangtuaModel extends Model
{
    protected $table            = 'tb_orangtua';
    protected $primaryKey       = 'id';
    
    // Menyesuaikan kolom yang diizinkan, menambahkan 'nik' dan menghapus 'id_siswa'
    protected $allowedFields    = ['nama_orangtua', 'id_user', 'nik'];
    
    protected $useTimestamps    = false;

    /**
     * Mengambil satu data orang tua berdasarkan ID user login.
     * @param int $id_user
     * @return array|object|null
     */
    public function getOrangtuaByUserId($id_user)
    {
        return $this->where('id_user', $id_user)->first();
    }

    /**
     * Menghapus data orang tua berdasarkan ID user login.
     * @param int $id_user
     * @return bool|\CodeIgniter\Database\ResultInterface
     */
    public function deleteByUserId($id_user)
    {
        return $this->where('id_user', $id_user)->delete();
    }
}