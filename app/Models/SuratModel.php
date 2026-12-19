<?php
namespace App\Models;

use CodeIgniter\Model;

class SuratModel extends Model
{
    protected $table            = 'tb_surat';
    protected $primaryKey       = 'id';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    protected $allowedFields    = [
       'id_siswa',
        'id_orangtua', // <-- TAMBAHKAN INI JIKA BELUM ADA
        'tanggal_mulai',
        'tanggal_selesai',
        'alasan',
        'file_surat',
        'status'
    ];

   public function getSuratWithRelasi()
{
    return $this->select('
            tb_surat.*, 
            tb_siswa.nama_siswa, 
            tb_kelas.kelas, 
            tb_kelas.jurusan, 
            tb_orangtua.nama_orangtua
        ')
        ->join('tb_siswa', 'tb_siswa.id_siswa = tb_surat.id_siswa')
        ->join('tb_kelas', 'tb_kelas.id_kelas = tb_siswa.id_kelas') // penting!
        ->join('tb_orangtua', 'tb_orangtua.id = tb_surat.id_orangtua', 'left')
        ->orderBy('tb_surat.created_at', 'DESC')
        ->findAll();
}
}
