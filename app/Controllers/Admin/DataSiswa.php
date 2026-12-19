<?php

namespace App\Controllers\Admin;

use App\Models\SiswaModel;
use App\Models\KelasModel;
use App\Models\OrangtuaModel;
use App\Models\PetugasModel; // Pastikan nama model ini sesuai dengan model user Anda
use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;

class DataSiswa extends BaseController
{
    protected SiswaModel $siswaModel;
    protected KelasModel $kelasModel;
    protected OrangtuaModel $orangtuaModel;
    protected PetugasModel $userModel;

    protected $siswaValidationRules = [
        'nis' => [
            'rules' => 'required|max_length[20]|min_length[4]',
            'errors' => [
                'required' => 'NIS harus diisi.',
                'is_unique' => 'NIS ini telah terdaftar.',
                'min_length[4]' => 'Panjang NIS minimal 4 karakter'
            ]
        ],
        'nama' => [
            'rules' => 'required|min_length[3]',
            'errors' => [
                'required' => 'Nama harus diisi'
            ]
        ],
        'id_kelas' => [
            'rules' => 'required',
            'errors' => [
                'required' => 'Kelas harus diisi'
            ]
        ],
        'jk' => ['rules' => 'required', 'errors' => ['required' => 'Jenis kelamin wajib diisi']],
        'no_hp' => 'required|numeric|max_length[20]|min_length[5]'
    ];

    public function __construct()
    {
        $this->siswaModel = new SiswaModel();
        $this->kelasModel = new KelasModel();
        $this->orangtuaModel = new OrangtuaModel();
        $this->userModel = new PetugasModel(); // Pastikan nama model ini sesuai
    }

    public function index()
    {
        $data = [
            'title' => 'Data Siswa',
            'ctx' => 'siswa',
            'kelas' => $this->kelasModel->getAllKelas()
        ];

        return view('admin/data/data-siswa', $data);
    }

    // =================== FUNGSI-FUNGSI PENGELOLAAN SISWA ===================

    public function ambilDataSiswa()
    {
        $kelas = $this->request->getVar('kelas') ?? null;
        $jurusan = $this->request->getVar('jurusan') ?? null;

        $builder = $this->siswaModel->select('tb_siswa.*, tb_kelas.kelas, tb_kelas.jurusan, tb_orangtua.nama_orangtua, tb_orangtua.nik as nik_orangtua');
        $builder->join('tb_kelas', 'tb_kelas.id_kelas = tb_siswa.id_kelas', 'left');
        $builder->join('tb_orangtua', 'tb_orangtua.id = tb_siswa.id_orangtua', 'left');

        if ($kelas) {
            $builder->where('tb_kelas.kelas', $kelas);
        }
        if ($jurusan) {
            $builder->where('tb_kelas.jurusan', $jurusan);
        }

        $result = $builder->orderBy('nama_siswa', 'ASC')->findAll();

        $data = [
            'data' => $result,
            'empty' => empty($result)
        ];

        return view('admin/data/list-data-siswa', $data);
    }

    public function formTambahSiswa()
    {
        $kelas = $this->kelasModel->getAllKelas();
        $data = [
            'ctx' => 'siswa',
            'kelas' => $kelas,
            'title' => 'Tambah Data Siswa'
        ];
        return view('admin/data/create/create-data-siswa', $data);
    }

    public function saveSiswa()
    {
        if (!$this->validate($this->siswaValidationRules)) {
            // ... (kode jika validasi gagal) ...
        }

        $this->siswaModel->save([
            'nis' => $this->request->getVar('nis'),
            'nama_siswa' => $this->request->getVar('nama'),
            'id_kelas' => intval($this->request->getVar('id_kelas')),
            'jenis_kelamin' => $this->request->getVar('jk'),
            'no_hp' => $this->request->getVar('no_hp'),
            'unique_code' => sha1($this->request->getVar('nama') . md5($this->request->getVar('nis'))) // Contoh unique code
        ]);

        session()->setFlashdata(['msg' => 'Tambah data berhasil', 'error' => false]);
        return redirect()->to('/admin/siswa');
    }

    public function formEditSiswa($id)
    {
        $siswa = $this->siswaModel->getSiswaById($id);
        $kelas = $this->kelasModel->getAllKelas();
        $orangtua = $this->orangtuaModel->findAll();

        if (empty($siswa) || empty($kelas)) {
            throw new PageNotFoundException('Data siswa dengan id ' . $id . ' tidak ditemukan');
        }

        $data = [
            'data' => $siswa,
            'kelas' => $kelas,
            'orangtua' => $orangtua,
            'ctx' => 'siswa',
            'title' => 'Edit Siswa',
        ];

        return view('admin/data/edit/edit-data-siswa', $data);
    }

    public function updateSiswa()
    {
        $idSiswa = $this->request->getVar('id');
        $siswaLama = $this->siswaModel->getSiswaById($idSiswa);

        if ($siswaLama['nis'] != $this->request->getVar('nis')) {
            $this->siswaValidationRules['nis']['rules'] .= '|is_unique[tb_siswa.nis,id_siswa,' . $idSiswa . ']';
        }

        if (!$this->validate($this->siswaValidationRules)) {
            // ... (kode jika validasi gagal) ...
        }

        $idOrangtua = $this->request->getVar('id_orangtua');
        $dataSiswa = [
            'nis' => $this->request->getVar('nis'),
            'nama_siswa' => $this->request->getVar('nama'),
            'id_kelas' => intval($this->request->getVar('id_kelas')),
            'jenis_kelamin' => $this->request->getVar('jk'),
            'no_hp' => $this->request->getVar('no_hp'),
            'id_orangtua' => ($idOrangtua == '0' || empty($idOrangtua)) ? null : $idOrangtua,
        ];

        $this->siswaModel->update($idSiswa, $dataSiswa);

        session()->setFlashdata(['msg' => 'Edit data berhasil', 'error' => false]);
        return redirect()->to('/admin/siswa');
    }

    public function delete($id)
    {
        $this->siswaModel->delete($id);
        session()->setFlashdata(['msg' => 'Data berhasil dihapus', 'error' => false]);
        return redirect()->to('/admin/siswa');
    }

   // =================== FUNGSI-FUNGSI PENGELOLAAN ORANG TUA (DIREVISI) ===================

    // Fungsi ini untuk menampilkan daftar, tidak perlu diubah.
    public function ambilDataOrangtua()
    {
        if (!$this->request->isAJAX()) {
            return redirect()->to('/admin/siswa');
        }

        $orangtuaList = $this->orangtuaModel
            ->select('tb_orangtua.id, tb_orangtua.id_user, tb_orangtua.nama_orangtua, tb_orangtua.nik, users.email, users.username')
            ->join('users', 'users.id = tb_orangtua.id_user')
            ->findAll();

        $siswaList = $this->siswaModel
            ->select('tb_siswa.id_siswa, tb_siswa.nama_siswa, tb_siswa.id_orangtua, tb_siswa.no_hp, tb_kelas.kelas, tb_kelas.jurusan')
            ->join('tb_kelas', 'tb_kelas.id_kelas = tb_siswa.id_kelas', 'left')
            ->where('tb_siswa.id_orangtua IS NOT NULL')
            ->findAll();

        $siswaPerOrtu = [];
        foreach ($siswaList as $siswa) {
            $idOrtu = $siswa['id_orangtua'];
            $siswaPerOrtu[$idOrtu][] = $siswa;
        }

        $data['orangtua'] = array_map(function ($ortu) use ($siswaPerOrtu) {
            $ortu['siswa'] = $siswaPerOrtu[$ortu['id']] ?? [];
            return $ortu;
        }, $orangtuaList);

        return view('admin/data/list-data-orangtua', $data);
    }

    // --- PERUBAHAN 1: Mengambil daftar siswa untuk form tambah ---
    public function formTambahOrangtua()
    {
        // Ambil hanya siswa yang belum memiliki orang tua, beserta kelas dan jurusan
        $siswaTersedia = $this->siswaModel
                               ->select('tb_siswa.id_siswa, tb_siswa.nama_siswa, tb_kelas.kelas, tb_kelas.jurusan')
                               ->join('tb_kelas', 'tb_kelas.id_kelas = tb_siswa.id_kelas', 'left')
                               ->where('tb_siswa.id_orangtua IS NULL')
                               ->orderBy('tb_siswa.nama_siswa', 'ASC')
                               ->findAll();

        $data = [
            'siswa' => $siswaTersedia
        ];
        return view('admin/data/create/create-data-orangtua', $data);
    }

    // --- PERUBAHAN 2: Menangani penyimpanan siswa yang dipilih dan mengembalikan JSON ---
    public function simpanOrangtua()
    {
        $rules = $this->getValidationRulesOrangtua();
        if (!$this->validate($rules)) {
            // Jika validasi gagal, kirim error sebagai JSON
            return $this->response->setJSON(['success' => false, 'errors' => $this->validator->getErrors()]);
        }

        // Simpan data user
        $this->userModel->insert([
            'email'           => $this->request->getPost('email'),
            'username'        => $this->request->getPost('username'),
            'password_hash'   => \Myth\Auth\Password::hash($this->request->getPost('password')),
            'is_superadmin'   => 4, 'active' => 1,
        ]);
        
        // Simpan data orang tua dan dapatkan ID barunya
        $idUserBaru = $this->userModel->getInsertID();
        $this->orangtuaModel->insert([
            'nama_orangtua' => $this->request->getPost('nama_orangtua'),
            'nik'           => $this->request->getPost('nik'),
            'id_user'       => $idUserBaru
        ]);
        $idOrtuBaru = $this->orangtuaModel->getInsertID();

        // Hubungkan siswa yang dipilih dari dropdown
        $siswaIds = $this->request->getPost('id_siswa');
        if (!empty($siswaIds) && is_array($siswaIds)) {
            $this->siswaModel->whereIn('id_siswa', $siswaIds)->set(['id_orangtua' => $idOrtuBaru])->update();
        }

        return $this->response->setJSON(['success' => true, 'message' => 'Data orang tua berhasil ditambahkan.']);
    }

    // --- PERUBAHAN 3: Mengambil daftar siswa untuk form edit, beserta kelas dan jurusan ---
    public function formEditOrangtua($id)
    {
        $orangtua = $this->orangtuaModel
            ->select('tb_orangtua.*, users.email, users.username')
            ->join('users', 'users.id = tb_orangtua.id_user')
            ->where('tb_orangtua.id_user', $id)->first();
        if (!$orangtua) {
            throw new PageNotFoundException("Data tidak ditemukan");
        }
        
        // Ambil siswa yang belum punya orang tua ATAU yang sudah terhubung dengan orang tua ini, beserta kelas dan jurusan
        $siswaTersedia = $this->siswaModel
                               ->select('tb_siswa.id_siswa, tb_siswa.nama_siswa, tb_kelas.kelas, tb_kelas.jurusan')
                               ->join('tb_kelas', 'tb_kelas.id_kelas = tb_siswa.id_kelas', 'left')
                               ->where('tb_siswa.id_orangtua IS NULL')
                               ->orWhere('tb_siswa.id_orangtua', $orangtua['id'])
                               ->orderBy('tb_siswa.nama_siswa', 'ASC')
                               ->findAll();

        // Ambil ID siswa yang saat ini sudah terhubung
        $siswaTerkaitIds = array_column(
            $this->siswaModel->where('id_orangtua', $orangtua['id'])->select('id_siswa')->findAll(),
            'id_siswa'
        );

        $data = [
            'orangtua'        => $orangtua,
            'siswa'           => $siswaTersedia,
            'siswaTerkaitIds' => $siswaTerkaitIds
        ];
        return view('admin/data/edit/edit-data-orangtua', $data);
    }

    // --- PERUBAHAN 4: Menangani update siswa yang terhubung dan mengembalikan JSON ---
    public function updateOrangtua($id)
    {
        $orangtuaLama = $this->orangtuaModel->where('id_user', $id)->first();
        if (!$orangtuaLama) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data orang tua tidak ditemukan.']);
        }

        $rules = $this->getValidationRulesOrangtua($orangtuaLama['id'], $orangtuaLama);
        if (!$this->validate($rules)) {
            return $this->response->setJSON(['success' => false, 'errors' => $this->validator->getErrors()]);
        }

        // Logika update user & orang tua
        $userUpdate = ['email' => $this->request->getVar('email'), 'username' => $this->request->getVar('username')];
        if ($this->request->getVar('password')) {
            $userUpdate['password_hash'] = \Myth\Auth\Password::hash($this->request->getVar('password'));
        }
        $this->userModel->update($id, $userUpdate);
        $dataOrtuUpdate = [];
        if (trim($this->request->getVar('nama_orangtua')) !== trim($orangtuaLama['nama_orangtua'])) {
            $dataOrtuUpdate['nama_orangtua'] = $this->request->getVar('nama_orangtua');
        }
        if ($this->request->getVar('nik') !== $orangtuaLama['nik']) {
            $dataOrtuUpdate['nik'] = $this->request->getVar('nik');
        }
        if (!empty($dataOrtuUpdate)) {
            $this->orangtuaModel->update($orangtuaLama['id'], $dataOrtuUpdate);
        }

        // Logika baru untuk update hubungan siswa
        $idOrtu = $orangtuaLama['id'];
        
        // 1. Lepaskan semua siswa yang sebelumnya terhubung dengan orang tua ini
        $this->siswaModel->where('id_orangtua', $idOrtu)->set(['id_orangtua' => null])->update();

        // 2. Hubungkan siswa yang baru dipilih dari form
        $siswaIdsBaru = $this->request->getPost('id_siswa');
        if (!empty($siswaIdsBaru) && is_array($siswaIdsBaru)) {
            $this->siswaModel->whereIn('id_siswa', $siswaIdsBaru)->set(['id_orangtua' => $idOrtu])->update();
        }

        return $this->response->setJSON(['success' => true, 'message' => 'Data orang tua berhasil diperbarui.']);
    }

    // Fungsi ini sudah benar, tidak perlu diubah.
    public function deleteOrangtua($id)
    {
        $orangtua = $this->orangtuaModel->where('id_user', $id)->first();
        if ($orangtua) {
            $this->siswaModel->where('id_orangtua', $orangtua['id'])->set('id_orangtua', null)->update();
            $this->orangtuaModel->delete($orangtua['id']);
            $this->userModel->delete($id);
            return $this->response->setJSON(['success' => true, 'message' => 'Data orang tua berhasil dihapus.']);
        }
        return $this->response->setJSON(['success' => false, 'message' => 'Gagal menghapus, data tidak ditemukan.']);
    }

    // Fungsi ini sudah benar, tidak perlu diubah.
    protected function getValidationRulesOrangtua($ortuId = null, $old = [])
    {
        $emailRule = 'required|valid_email';
        $usernameRule = 'required|min_length[3]';
        $nikRule = 'required|numeric|min_length[16]|max_length[16]';

        if ($ortuId === null) {
            $emailRule .= '|is_unique[users.email]';
            $usernameRule .= '|is_unique[users.username]';
            $nikRule .= '|is_unique[tb_orangtua.nik]';
        } else {
            if (($old['email'] ?? null) != $this->request->getVar('email')) {
                $emailRule .= '|is_unique[users.email,id,' . $old['id_user'] . ']';
            }
            if (($old['username'] ?? null) != $this->request->getVar('username')) {
                $usernameRule .= '|is_unique[users.username,id,' . $old['id_user'] . ']';
            }
            if (($old['nik'] ?? null) != $this->request->getVar('nik')) {
                $nikRule .= '|is_unique[tb_orangtua.nik,id,' . $ortuId . ']';
            }
        }

        return [
            'nama_orangtua' => 'required', 'nik' => $nikRule, 'email' => $emailRule, 'username' => $usernameRule,
            'password' => ['rules' => $ortuId ? 'permit_empty|min_length[6]' : 'required|min_length[6]'],
            'confirm_password' => ['rules' => $ortuId ? 'matches[password]' : 'required|matches[password]']
        ];
    }

}
