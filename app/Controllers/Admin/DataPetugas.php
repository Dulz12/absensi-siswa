<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PetugasModel;
use App\Models\OrangtuaModel;
use CodeIgniter\Exceptions\PageNotFoundException;


class DataAbsenSiswa extends BaseController
{
    protected $orangtuaModel;

    public function __construct()
    {
        $this->orangtuaModel = new OrangtuaModel();
    }
   }

class DataPetugas extends BaseController
{
   protected PetugasModel $petugasModel;

   protected array $dataPetugas = [
      1 => "Petugas",
      2 => "Wali Kelas",
      3 => "Kepala Sekolah",
      4 => "Orang Tua"
   ];

   public function __construct()
   {
      $this->petugasModel = new PetugasModel();
   }

   public function index()
   {
      if (user()->toArray()['is_superadmin'] != '1') {
         return redirect()->to('admin');
      }

      return view('admin/petugas/data-petugas', [
         'title' => 'Data Petugas',
         'ctx' => 'petugas'
      ]);
   }

   public function ambilDataPetugas()
   {
      $petugas = $this->petugasModel->getAllPetugas();

      return view('admin/petugas/list-data-petugas', [
         'data' => $petugas,
         'empty' => empty($petugas),
         'dataPetugas' => $this->dataPetugas,
      ]);
   }

   public function registerPetugas()
   {
      if (user()->toArray()['is_superadmin'] != '1') {
         return redirect()->to('admin');
      }

      return view('admin/petugas/register', [
         'ctx' => 'petugas',
         'title' => 'Tambah Data Petugas',
         'dataPetugas' => $this->dataPetugas,
      ]);
   }

   public function saveRegisterPetugas()
   {
      if (user()->toArray()['is_superadmin'] != '1') {
         return redirect()->to('admin');
      }

      $rules = $this->getValidationRules();

      if (!$this->validate($rules)) {
         return view('admin/petugas/register', [
            'ctx' => 'petugas',
            'title' => 'Tambah Data Petugas',
            'validation' => $this->validator,
            'dataPetugas' => $this->dataPetugas
         ]);
      }

      $email = $this->request->getVar('email');
      $username = $this->request->getVar('username');
      $password = $this->request->getVar('password');
      $role = $this->request->getVar('role');
      $passwordHash = \Myth\Auth\Password::hash($password);

      // Tambahkan status dan active
      $result = $this->petugasModel->insert([
         'email'         => $email,
         'username'      => $username,
         'password_hash' => $passwordHash,
         'is_superadmin' => $role ?? '0',
         
         'active'        => 1,
      ]);

      if ($result) {
         session()->setFlashdata([
            'msg' => 'Data petugas berhasil ditambahkan.',
            'error' => false
         ]);
         return redirect()->to('/admin/petugas');
      }

      session()->setFlashdata([
         'msg' => 'Gagal menambahkan data petugas.',
         'error' => true
      ]);
      return redirect()->back()->withInput();
   }

   public function formEditPetugas($id)
   {
      $petugas = $this->petugasModel->getPetugasById($id);

      if (empty($petugas)) {
         throw new PageNotFoundException('Data petugas dengan id ' . $id . ' tidak ditemukan');
      }

      return view('admin/petugas/edit-data-petugas', [
         'data' => $petugas,
         'ctx' => 'petugas',
         'title' => 'Edit Data Petugas',
         'dataPetugas' => $this->dataPetugas,
      ]);
   }

   public function updatePetugas()
   {
      $idPetugas = $this->request->getVar('id');
      $petugasLama = $this->petugasModel->getPetugasById($idPetugas);

      $rules = $this->getValidationRules($idPetugas, $petugasLama);

      if (!$this->validate($rules)) {
         return view('admin/petugas/edit-data-petugas', [
            'data' => $petugasLama,
            'ctx' => 'petugas',
            'title' => 'Edit Data Petugas',
            'validation' => $this->validator,
            'oldInput' => $this->request->getVar(),
            'dataPetugas' => $this->dataPetugas,
         ]);
      }

      $email = $this->request->getVar('email');
      $username = $this->request->getVar('username');
      $password = $this->request->getVar('password');
      $role = $this->request->getVar('role');

      $passwordHash = $password ? \Myth\Auth\Password::hash($password) : $petugasLama['password_hash'];

      $result = $this->petugasModel->save([
         'id'             => $idPetugas,
         'email'          => $email,
         'username'       => $username,
         'password_hash'  => $passwordHash,
         'is_superadmin'  => $role ?? '0',
         'status'         => 'active',
         'active'         => 1,
      ]);

      if ($result) {
         session()->setFlashdata([
            'msg' => 'Edit data berhasil',
            'error' => false
         ]);
         return redirect()->to('/admin/petugas');
      }

      session()->setFlashdata([
         'msg' => 'Gagal mengubah data',
         'error' => true
      ]);
      return redirect()->to('/admin/petugas/edit/' . $idPetugas);
   }

   public function delete($id)
   {
      $result = $this->petugasModel->delete($id);

      session()->setFlashdata([
         'msg' => $result ? 'Data berhasil dihapus' : 'Gagal menghapus data',
         'error' => !$result
      ]);
      return redirect()->to('/admin/petugas');
   }

   // VALIDASI: Tambah/Edit
   protected function getValidationRules($id = null, $oldData = [])
   {
      $emailRule = 'required|valid_email';
      $usernameRule = 'required|min_length[2]';

      if ($id === null) {
         $emailRule .= '|is_unique[users.email]';
         $usernameRule .= '|is_unique[users.username]';
      } else {
         if ($oldData['email'] != $this->request->getVar('email')) {
            $emailRule .= '|is_unique[users.email]';
         }
         if ($oldData['username'] != $this->request->getVar('username')) {
            $usernameRule .= '|is_unique[users.username]';
         }
      }

      return [
         'email' => [
            'rules' => $emailRule,
            'errors' => [
               'required' => 'Email harus diisi.',
               'valid_email' => 'Format email tidak valid.',
               'is_unique' => 'Email ini telah digunakan.'
            ]
         ],
         'username' => [
            'rules' => $usernameRule,
            'errors' => [
               'required' => 'Username harus diisi.',
               'min_length' => 'Minimal 2 karakter.',
               'is_unique' => 'Username ini telah digunakan.'
            ]
         ],
         'password' => [
            'rules' => $id ? 'permit_empty|min_length[2]' : 'required|min_length[2]',
            'errors' => [
               'required' => 'Password harus diisi.',
               'min_length' => 'Minimal 2 karakter.'
            ]
         ],
         'role' => [
            'rules' => 'required',
            'errors' => [
               'required' => 'Role wajib diisi.'
            ]
         ]
      ];
   }
}
