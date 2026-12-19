<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KelasModel;
use App\Models\SiswaModel;
use App\Models\KehadiranModel;
use App\Models\OrangtuaModel;
use App\Models\PresensiSiswaModel;
use App\Models\SuratModel;
use CodeIgniter\I18n\Time;

class DataAbsenSiswa extends BaseController
{
    protected KelasModel $kelasModel;
    protected SiswaModel $siswaModel;
    protected KehadiranModel $kehadiranModel;
    protected PresensiSiswaModel $presensiSiswa;
    protected SuratModel $suratModel;
    protected OrangtuaModel $orangtuaModel;
    protected string $currentDate;

    public function __construct()
    {
        $this->currentDate = Time::today()->toDateString();
        $this->siswaModel = new SiswaModel();
        $this->kehadiranModel = new KehadiranModel();
        $this->kelasModel = new KelasModel();
        $this->presensiSiswa = new PresensiSiswaModel();
        $this->suratModel = new SuratModel();
        $this->orangtuaModel = new OrangtuaModel();
    }

    // ... (fungsi lain tidak perlu diubah) ...
    public function index()
    {
        $kelas = $this->kelasModel->getAllKelas();

        $db = \Config\Database::connect();
        $builder = $db->table('tb_surat');
        $builder->select('tb_surat.*, tb_orangtua.nama_orangtua, tb_orangtua.nik as nik_orangtua, tb_siswa.nama_siswa, tb_kelas.kelas, tb_kelas.jurusan');
        $builder->join('tb_orangtua', 'tb_orangtua.id = tb_surat.id_orangtua', 'left');
        $builder->join('tb_siswa', 'tb_siswa.id_siswa = tb_surat.id_siswa', 'left');
        $builder->join('tb_kelas', 'tb_kelas.id_kelas = tb_siswa.id_kelas', 'left');
        $dataSurat = $builder->get()->getResultArray();

        $data = [
            'title' => 'Data Absensi Siswa',
            'ctx' => 'absen-siswa',
            'kelas' => $kelas,
            'dataSurat' => $dataSurat
        ];

        return view('admin/absen/absen-siswa', $data);
    }


    public function ambilDataSiswa()
    {
        $kelas = $this->request->getVar('kelas');
        $idKelas = $this->request->getVar('id_kelas');
        $tanggal = $this->request->getVar('tanggal') ?? Time::today()->toDateString();

        $lewat = Time::parse($tanggal)->isAfter(Time::today());

        $db = \Config\Database::connect();
        
        // PERBAIKAN: Query dimulai dari tabel siswa (tb_siswa)
        $builder = $db->table('tb_siswa');
        $builder->select('
            tb_siswa.id_siswa,
            tb_siswa.nama_siswa,
            tb_siswa.nis,
            tb_siswa.no_hp,
            tb_kelas.kelas,
            tb_kelas.jurusan,
            tb_presensi_siswa.id_presensi,
            tb_presensi_siswa.jam_masuk,
            tb_presensi_siswa.jam_keluar,
            tb_presensi_siswa.keterangan,
            tb_kehadiran.kehadiran,
            tb_kehadiran.id_kehadiran,
            tb_orangtua.nik as nik_orangtua
        ');
        
        // Filter siswa berdasarkan kelas yang dipilih
        $builder->where('tb_siswa.id_kelas', $idKelas);
        
        $builder->join('tb_kelas', 'tb_kelas.id_kelas = tb_siswa.id_kelas');
        
        // PERBAIKAN: Menggunakan LEFT JOIN ke tb_presensi_siswa dengan filter tanggal
        $builder->join('tb_presensi_siswa', "tb_presensi_siswa.id_siswa = tb_siswa.id_siswa AND tb_presensi_siswa.tanggal = '{$tanggal}'", 'left');
        
        $builder->join('tb_kehadiran', 'tb_kehadiran.id_kehadiran = tb_presensi_siswa.id_kehadiran', 'left');
        $builder->join('tb_orangtua', 'tb_orangtua.id = tb_siswa.id_orangtua', 'left');
        
        $builder->orderBy('tb_siswa.nama_siswa', 'ASC');
        
        $result = $builder->get()->getResultArray();

        $data = [
            'kelas' => $kelas,
            'id_kelas' => $idKelas,
            'tanggal' => $tanggal,
            'data' => $result,
            'listKehadiran' => $this->kehadiranModel->getAllKehadiran(),
            'lewat' => $lewat
        ];

        return view('admin/absen/list-absen-siswa', $data);
    }
    
    // ... sisa controller tidak berubah ...
    public function ambilKehadiran()
    {
        $idPresensi = $this->request->getVar('id_presensi');
        $idSiswa = $this->request->getVar('id_siswa');

        $data = [
            'presensi' => $this->presensiSiswa->getPresensiById($idPresensi),
            'listKehadiran' => $this->kehadiranModel->getAllKehadiran(),
            'data' => $this->siswaModel->getSiswaById($idSiswa)
        ];

        return view('admin/absen/ubah-kehadiran-modal', $data);
    }

    public function ubahKehadiran()
    {
        $idKehadiran = $this->request->getVar('id_kehadiran');
        $idSiswa = $this->request->getVar('id_siswa');
        $idKelas = $this->request->getVar('id_kelas');
        $tanggal = $this->request->getVar('tanggal');
        $jamMasuk = $this->request->getVar('jam_masuk');
        $jamKeluar = $this->request->getVar('jam_keluar');
        $keterangan = $this->request->getVar('keterangan');

        $cek = $this->presensiSiswa->cekAbsen($idSiswa, $tanggal);

        $result = $this->presensiSiswa->updatePresensi(
            $cek == false ? NULL : $cek,
            $idSiswa,
            $idKelas,
            $tanggal,
            $idKehadiran,
            $jamMasuk ?? NULL,
            $jamKeluar ?? NULL,
            $keterangan
        );

        $response['nama_siswa'] = $this->siswaModel->getSiswaById($idSiswa)['nama_siswa'];
        $response['status'] = $result ? TRUE : FALSE;

        return $this->response->setJSON($response);
    }

    // =================== MANAJEMEN KELAS ===================

   public function tambahKelas()
{
    // 1. Ambil data dari request
    $kelas = $this->request->getVar('kelas');
    $jurusan = $this->request->getVar('jurusan');

    /* * Blok kode untuk ALTER TABLE ENUM dihapus karena kolom 'jurusan' 
     * sekarang bertipe VARCHAR dan bisa menerima nilai apa pun.
     * Tidak perlu lagi mengubah struktur tabel setiap kali ada jurusan baru.
     */

    // 2. Langsung panggil model untuk menyimpan data
    $result = $this->kelasModel->tambahKelas($kelas, $jurusan);

    // 3. Kembalikan response JSON
    return $this->response->setJSON([
        'kelas' => "$kelas $jurusan",
        'status' => $result ? TRUE : FALSE
    ]);
}

    public function editKelas($id)
    {
        $kelas = $this->kelasModel->findOneBy($id);
        $kelasDump = ['X', 'XI', 'XII'];

        $data = [
            'title' => 'Edit Data Kelas',
            'ctx' => 'edit-siswa',
            'kelas' => $kelas,
            'kelasDump' => $kelasDump
        ];

        return view('admin/absen/edit-siswa', $data);
    }

    public function editKelasAksi($id)
    {
        $kelas = $this->request->getVar('kelas');
        $jurusan = $this->request->getVar('jurusan');

        $this->kelasModel->editKelas($kelas, $jurusan, $id);

        return redirect()->to('/admin/absen-siswa');
    }

    public function listKelas()
    {
        $kelas = $this->kelasModel->getAllKelas();

        $data = [
            'title' => 'List Kelas',
            'ctx' => 'list-kelas',
            'kelas' => $kelas
        ];

        return view('admin/absen/list-kelas', $data);
    }

    public function hapusKelas($idKelas)
    {
        $kelas = $this->kelasModel->find($idKelas);

        if (!$kelas) {
            return redirect()->to(base_url('admin/list-kelas'))->with('error', 'Kelas tidak ditemukan.');
        }

        $jumlahSiswa = $this->siswaModel->where('id_kelas', $idKelas)->countAllResults();

        if ($jumlahSiswa > 0) {
            return redirect()->to(base_url('admin/list-kelas'))->with('error', 'Tidak dapat menghapus kelas karena masih terdapat siswa di dalamnya.');
        }

        $this->kelasModel->delete($idKelas);

        return redirect()->to(base_url('admin/list-kelas'))->with('success', 'Kelas berhasil dihapus.');
    }


    // =================== SURAT PERIZINAN ===================

    public function tambahSurat()
    {
        $idUserLogin = user_id();
        if (!$idUserLogin) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $orangtua = $this->orangtuaModel->where('id_user', $idUserLogin)->first();
        $siswaList = [];

        if ($orangtua) {
            $db = \Config\Database::connect();
            $builder = $db->table('tb_siswa');
            $builder->select('tb_siswa.id_siswa, tb_siswa.nama_siswa, tb_kelas.kelas, tb_kelas.jurusan');
            $builder->join('tb_kelas', 'tb_kelas.id_kelas = tb_siswa.id_kelas', 'left');
            $builder->where('tb_siswa.id_orangtua', $orangtua['id']);
            $siswaList = $builder->get()->getResultArray();
        }

        return view('admin/surat/tambah', [
            'title' => 'Tambah Surat Perizinan',
            'ctx'   => 'surat-perizinan',
            'siswa' => $siswaList
        ]);
    }

    public function simpanSurat()
    {
        $file = $this->request->getFile('file_surat');
        $namaFile = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $namaFile = $file->getRandomName();
            $file->move('uploads/surat', $namaFile);
        }

        $idUserLogin = user_id();
        $orangtua = $this->orangtuaModel->where('id_user', $idUserLogin)->first();

        if (!$orangtua) {
            return redirect()->back()->with('error', 'Anda tidak terdaftar sebagai orangtua.');
        }

        $this->suratModel->save([
            'id_siswa'        => $this->request->getPost('id_siswa'),
            'id_orangtua'     => $orangtua['id'],
            'tanggal_mulai'   => $this->request->getPost('tanggal_mulai'),
            'tanggal_selesai' => $this->request->getPost('tanggal_selesai'),
            'alasan'          => $this->request->getPost('alasan'),
            'file_surat'      => $namaFile,
            'status'          => 'pending'
        ]);

        return redirect()->to(base_url('admin/surat-perizinan/tambah'))->with('success', 'Surat berhasil dikirim.');
    }

    public function editSurat($id)
    {
        $db = \Config\Database::connect();
        
        $suratBuilder = $db->table('tb_surat');
        $suratBuilder->select('tb_surat.*, tb_siswa.nama_siswa, tb_kelas.kelas, tb_kelas.jurusan');
        $suratBuilder->join('tb_siswa', 'tb_siswa.id_siswa = tb_surat.id_siswa', 'left');
        $suratBuilder->join('tb_kelas', 'tb_kelas.id_kelas = tb_siswa.id_kelas', 'left');
        $suratBuilder->where('tb_surat.id', $id);
        $surat = $suratBuilder->get()->getRowArray();

        if (!$surat) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Data surat tidak ditemukan.");
        }

        $siswaBuilder = $db->table('tb_siswa');
        $siswaBuilder->select('tb_siswa.id_siswa, tb_siswa.nama_siswa, tb_kelas.kelas, tb_kelas.jurusan');
        $siswaBuilder->join('tb_kelas', 'tb_kelas.id_kelas = tb_siswa.id_kelas', 'left');
        $siswa = $siswaBuilder->get()->getResultArray();

        return view('admin/surat/surat_perizinan_edit', [
            'title' => 'Edit Surat',
            'ctx'   => 'surat-perizinan',
            'surat' => $surat,
            'siswa' => $siswa ?? []
        ]);
    }

    public function updateSurat($id)
    {
        // Ambil data surat yang ada untuk referensi file lama
        $suratLama = $this->suratModel->find($id);
        if (!$suratLama) {
            return redirect()->back()->with('error', 'Data surat tidak ditemukan.');
        }

        // Siapkan data yang akan diupdate, dimulai dengan status
        $dataToUpdate = [
            'status' => $this->request->getPost('status') ?? 'pending'
        ];

        // Logika untuk menangani upload file (jika ada file baru)
        $file = $this->request->getFile('file_surat');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $namaFile = $file->getRandomName();
            $file->move('uploads/surat', $namaFile);

            // Hapus file lama jika ada
            $fileLama = $suratLama['file_surat'];
            if ($fileLama && file_exists('uploads/surat/' . $fileLama)) {
                unlink('uploads/surat/' . $fileLama);
            }
            
            // Tambahkan file baru ke data yang akan diupdate
            $dataToUpdate['file_surat'] = $namaFile;
        }
        
        // Jalankan update hanya dengan data yang diubah
        $this->suratModel->update($id, $dataToUpdate);

        return redirect()->to(base_url('admin/absen-siswa'))->with('success', 'Data surat berhasil diperbarui.');
    }

    public function hapusSurat($id)
    {
        $data = $this->suratModel->find($id);

        if ($data && !empty($data['file_surat']) && file_exists('uploads/surat/' . $data['file_surat'])) {
            unlink('uploads/surat/' . $data['file_surat']);
        }

        $this->suratModel->delete($id);
        return redirect()->to(base_url('admin/absen-siswa'))->with('success', 'Surat berhasil dihapus.');
    }

    public function setujui($id)
    {
        $this->suratModel->update($id, ['status' => 'disetujui']);
        return redirect()->back()->with('success', 'Surat telah disetujui.');
    }

    public function tolak($id)
    {
        $this->suratModel->update($id, ['status' => 'ditolak']);
        return redirect()->back()->with('success', 'Surat telah ditolak.');
    }
}