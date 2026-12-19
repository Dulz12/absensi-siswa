<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PetugasModel;
use App\Models\OrangtuaModel;
use App\Models\SiswaModel;
use App\Models\KelasModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Orangtua extends BaseController
{
    protected PetugasModel $userModel;
    protected OrangtuaModel $orangtuaModel;
    protected SiswaModel $siswaModel;
    protected KelasModel $kelasModel;

    public function __construct()
    {
        $this->userModel = new PetugasModel();
        $this->orangtuaModel = new OrangtuaModel();
        $this->siswaModel = new SiswaModel();
        $this->kelasModel = new KelasModel();
    }

    // ... (fungsi lain tidak perlu diubah) ...
    public function index()
    {
        $kelas = $this->kelasModel->select('kelas')->distinct()->orderBy('kelas')->findAll();

        return view('admin/orangtua/kelola-orangtua', [
            'title' => 'Data Orangtua',
            'kelas' => $kelas
        ]);
    }

    public function getData()
    {
        if (!$this->request->isAJAX()) {
            return redirect()->to('/admin/orangtua');
        }

        $kelas = $this->request->getPost('kelas');

        $orangtuaList = $this->orangtuaModel
            ->select('tb_orangtua.id, tb_orangtua.id_user, tb_orangtua.nama_orangtua, tb_orangtua.nik, users.email, users.username')
            ->join('users', 'users.id = tb_orangtua.id_user')
            ->findAll();

        $siswaBuilder = $this->siswaModel
            ->select('tb_siswa.*, tb_kelas.kelas, tb_kelas.jurusan')
            ->join('tb_kelas', 'tb_kelas.id_kelas = tb_siswa.id_kelas', 'left')
            ->where('tb_siswa.id_orangtua IS NOT NULL');

        if (!empty($kelas)) {
            $siswaBuilder->where('tb_kelas.kelas', $kelas);
        }

        $siswaList = $siswaBuilder->findAll();

        $siswaPerOrtu = [];
        foreach ($siswaList as $siswa) {
            $idOrtu = $siswa['id_orangtua'];
            $siswaPerOrtu[$idOrtu][] = $siswa;
        }

        $data['orangtua'] = array_map(function ($ortu) use ($siswaPerOrtu) {
            $ortu['siswa'] = $siswaPerOrtu[$ortu['id']] ?? [];
            return $ortu;
        }, $orangtuaList);

        return view('admin/orangtua/data-orangtua', $data);
    }

    public function tambah()
    {
        $siswa = $this->siswaModel
            ->select('tb_siswa.*, tb_kelas.kelas, tb_kelas.jurusan')
            ->join('tb_kelas', 'tb_kelas.id_kelas = tb_siswa.id_kelas')
            ->findAll();

        return view('admin/orangtua/tambah', [
            'title' => 'Tambah Orangtua',
            'siswa' => $siswa
        ]);
    }

    public function simpan()
    {
        $rules = $this->getValidationRules();

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $passwordHash = \Myth\Auth\Password::hash($this->request->getPost('password'));

            $this->userModel->insert([
                'email'         => $this->request->getPost('email'),
                'username'      => $this->request->getPost('username'),
                'password_hash' => $passwordHash,
                'is_superadmin' => 4,
                'status'        => 'active',
                'active'        => 1,
            ]);

            $idUser = $this->userModel->getInsertID();

            $this->orangtuaModel->insert([
                'nama_orangtua' => $this->request->getPost('nama_orangtua'),
                'nik'           => $this->request->getPost('nik'),
                'id_user'       => $idUser
            ]);

            $idOrtu = $this->orangtuaModel->getInsertID();
            $siswaIds = $this->request->getPost('id_siswa');

            if ($siswaIds && is_array($siswaIds)) {
                foreach ($siswaIds as $idSiswa) {
                    $this->siswaModel->update($idSiswa, ['id_orangtua' => $idOrtu]);
                }
            }

            return redirect()->to('/admin/orangtua')->with('success', 'Data orangtua berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('errors', ['Gagal menyimpan data: ' . $e->getMessage()]);
        }
    }

    public function edit($id)
    {
        $orangtua = $this->orangtuaModel
            ->select('tb_orangtua.*, users.email, users.username')
            ->join('users', 'users.id = tb_orangtua.id_user')
            ->where('tb_orangtua.id_user', $id)
            ->first();

        if (!$orangtua) {
            throw new PageNotFoundException("Data tidak ditemukan");
        }

        $siswa = $this->siswaModel
            ->select('tb_siswa.*, tb_kelas.kelas, tb_kelas.jurusan')
            ->join('tb_kelas', 'tb_kelas.id_kelas = tb_siswa.id_kelas')
            ->findAll();

        $siswaOrtu = $this->siswaModel
            ->where('id_orangtua', $orangtua['id'])
            ->findAll();

        $orangtua['siswa'] = $siswaOrtu;

        return view('admin/orangtua/form-edit-orangtua', [
            'title'    => 'Edit Data Orangtua',
            'orangtua' => $orangtua,
            'siswa'    => $siswa
        ]);
    }

    public function update($id)
    {
        // PERBAIKAN: Menambahkan 'tb_orangtua.nik' ke dalam select
        $orangtuaLama = $this->orangtuaModel
            ->select('tb_orangtua.id, tb_orangtua.nama_orangtua, tb_orangtua.nik, tb_orangtua.id_user, users.email, users.username')
            ->join('users', 'users.id = tb_orangtua.id_user')
            ->where('tb_orangtua.id_user', $id)
            ->first();

        if (!$orangtuaLama) {
            throw new PageNotFoundException('Data tidak ditemukan');
        }

        $rules = $this->getValidationRules($orangtuaLama['id'], $orangtuaLama);

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userUpdate = [
            'email'    => $this->request->getVar('email'),
            'username' => $this->request->getVar('username'),
        ];

        if ($this->request->getVar('password')) {
            $userUpdate['password_hash'] = \Myth\Auth\Password::hash($this->request->getVar('password'));
        }

        $this->userModel->update($id, $userUpdate);

        $dataOrtuUpdate = [];
        if (trim($this->request->getVar('nama_orangtua')) !== trim($orangtuaLama['nama_orangtua'])) {
            $dataOrtuUpdate['nama_orangtua'] = $this->request->getVar('nama_orangtua');
        }
        // Baris ini sekarang aman karena $orangtuaLama['nik'] sudah ada
        if ($this->request->getVar('nik') !== $orangtuaLama['nik']) {
            $dataOrtuUpdate['nik'] = $this->request->getVar('nik');
        }

        if (!empty($dataOrtuUpdate)) {
            $this->orangtuaModel->update($orangtuaLama['id'], $dataOrtuUpdate);
        }

        $idOrtu = $orangtuaLama['id'];
        
        $siswaTerkait = $this->siswaModel->where('id_orangtua', $idOrtu)->countAllResults();
        if ($siswaTerkait > 0) {
            $this->siswaModel->where('id_orangtua', $idOrtu)->set('id_orangtua', null)->update();
        }

        $siswaBaru = $this->request->getPost('id_siswa');
        if (is_array($siswaBaru)) {
            foreach ($siswaBaru as $idSiswa) {
                $this->siswaModel->update($idSiswa, ['id_orangtua' => $idOrtu]);
            }
        }

        return redirect()->to('/admin/orangtua')->with('msg', 'Data orangtua berhasil diperbarui');
    }

    public function delete($id)
    {
        $orangtua = $this->orangtuaModel->where('id_user', $id)->first();

        if ($orangtua) {
            $siswaTerkait = $this->siswaModel->where('id_orangtua', $orangtua['id'])->countAllResults();
            if ($siswaTerkait > 0) {
                $this->siswaModel->where('id_orangtua', $orangtua['id'])->set('id_orangtua', null)->update();
            }
            $this->orangtuaModel->delete($orangtua['id']);
        }

        $this->userModel->delete($id);

        return redirect()->to('/admin/orangtua')->with('msg', 'Data orangtua berhasil dihapus');
    }

    protected function getValidationRules($ortuId = null, $old = [])
    {
        $emailRule = 'required|valid_email';
        $usernameRule = 'required|min_length[3]';
        $nikRule = 'required|numeric|min_length[16]|max_length[16]';

        if ($ortuId === null) {
            $emailRule .= '|is_unique[users.email]';
            $usernameRule .= '|is_unique[users.username]';
            $nikRule .= '|is_unique[tb_orangtua.nik]';
        } else {
            // PERBAIKAN: Menggunakan pengecekan yang lebih aman untuk mencegah error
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
            'nama_orangtua' => 'required',
            'nik'           => $nikRule,
            'email'         => $emailRule,
            'username'      => $usernameRule,
            'password' => [
                'rules' => $ortuId ? 'permit_empty|min_length[6]' : 'required|min_length[6]',
                'errors' => [
                    'min_length' => 'Password minimal 6 karakter',
                    'required'   => 'Password wajib diisi'
                ]
            ],
            'confirm_password' => [
                'rules' => $ortuId ? 'matches[password]' : 'required|matches[password]',
                'errors' => [
                    'matches' => 'Konfirmasi password tidak sesuai',
                    'required' => 'Konfirmasi password wajib diisi'
                ]
            ]
        ];
    }
}
