<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KelasModel;
use App\Models\OrangtuaModel;
use App\Models\PresensiSiswaModel;
use App\Models\SiswaModel;
use CodeIgniter\I18n\Time;
use DateTime;
use DateInterval;
use DatePeriod;

class GenerateLaporan extends BaseController
{
    protected SiswaModel $siswaModel;
    protected KelasModel $kelasModel;
    protected PresensiSiswaModel $presensiSiswaModel;
    protected OrangtuaModel $orangtuaModel;

    public function __construct()
    {
        // Pola dari DataPetugas: Muat semua helper dan model yang dibutuhkan.
        helper('auth');
        $this->siswaModel = new SiswaModel();
        $this->kelasModel = new KelasModel();
        $this->presensiSiswaModel = new PresensiSiswaModel();
        $this->orangtuaModel = new OrangtuaModel();
    }

    /**
     * Menampilkan halaman form untuk generate laporan.
     * Logika disesuaikan berdasarkan peran pengguna.
     */
    public function index()
    {
        // Pola dari DataPetugas: Batasi akses berdasarkan peran.
        $userRole = user()->is_superadmin;
        if (!in_array($userRole, ['1', '4'])) { // Hanya Petugas (1) dan Orang Tua (4) yang boleh akses
            return redirect()->to('admin');
        }

        $data = [
            'title' => 'Generate Laporan',
            'ctx' => 'laporan',
            'role' => ($userRole == '1') ? 'petugas' : 'orangtua',
        ];

        if ($data['role'] == 'petugas') {
            // Jika Petugas, siapkan data semua kelas
            $data['kelas'] = $this->kelasModel->findAll();
            $allSiswa = $this->siswaModel->findAll();
            $siswaPerKelas = [];
            foreach ($allSiswa as $siswa) {
                $siswaPerKelas[$siswa['id_kelas']][] = $siswa;
            }
            $data['siswaPerKelas'] = $siswaPerKelas;
        } else {
            // Jika Orang Tua, siapkan data anak-anaknya
            $orangtua = $this->orangtuaModel->where('id_user', user()->id)->first();
            $data['anak_siswa'] = $orangtua ? $this->siswaModel->where('id_orangtua', $orangtua['id'])->findAll() : [];
        }

        return view('admin/generate-laporan/generate-laporan', $data);
    }

    /**
     * Memproses form, memvalidasi input, dan menghasilkan laporan.
     */
    public function generateLaporanSiswa()
    {
        // Pola dari DataPetugas: Batasi akses berdasarkan peran.
        $userRole = user()->is_superadmin;
        if (!in_array($userRole, ['1', '4'])) {
            return redirect()->to('admin');
        }

        // Pola dari DataPetugas: Validasi input sebelum diproses.
        $rules = [
            'tanggalSiswa' => 'required',
        ];
        if ($userRole == '1') { // Aturan untuk Petugas
            $rules['kelas'] = 'required';
        } else { // Aturan untuk Orang Tua
            $rules['id_siswa'] = 'required';
        }

        if (!$this->validate($rules)) {
            session()->setFlashdata(['msg' => 'Input tidak lengkap. Silakan periksa kembali.', 'error' => true]);
            return redirect()->back()->withInput();
        }
        
        // Ambil data yang sudah divalidasi
        $bulanTahun = $this->request->getVar('tanggalSiswa');
        $type = $this->request->getVar('type');

        $listSiswa = [];
        $kelas = null;
        $bulanAngka = date('m', strtotime($bulanTahun));
        $tahunAngka = date('Y', strtotime($bulanTahun));

        if ($userRole == '1') { // Logika untuk Petugas
            $idKelas = $this->request->getVar('kelas');
            $listSiswa = $this->siswaModel->getSiswaByKelas($idKelas);
            $kelas = $this->kelasModel->find($idKelas);
            $presensiQuery = $this->presensiSiswaModel->where('id_kelas', $idKelas);
        } else { // Logika untuk Orang Tua
            $idSiswa = $this->request->getVar('id_siswa');
            $siswaData = $this->siswaModel->find($idSiswa);
            if ($siswaData) {
                $listSiswa = [$siswaData];
                $kelas = $this->kelasModel->find($siswaData['id_kelas']);
            }
            $presensiQuery = $this->presensiSiswaModel->where('id_siswa', $idSiswa);
        }

        // Pola dari DataPetugas: Cek jika data kosong setelah query
        if (empty($listSiswa)) {
            session()->setFlashdata(['msg' => 'Data siswa tidak ditemukan untuk periode ini.', 'error' => true]);
            return redirect()->back();
        }

        $listAbsen = $presensiQuery
            ->where('MONTH(tanggal)', $bulanAngka)
            ->where('YEAR(tanggal)', $tahunAngka)
            ->findAll();

        // --- Persiapan Data untuk View (Logika Bersama) ---
        $begin = new DateTime($bulanTahun . '-01');
        $arrayTanggal = [];
        $period = new DatePeriod($begin, new DateInterval('P1D'), (new DateTime($begin->format('Y-m-t')))->modify('+1 day'));
        foreach ($period as $value) {
            if ($value->format('D') !== 'Sun') $arrayTanggal[] = $value;
        }

        $laki = 0;
        foreach ($listSiswa as $value) {
            if ($value['jenis_kelamin'] != 'Perempuan') $laki++;
        }

        $tahun_awal = ((int)$bulanAngka < 7) ? ((int)$tahunAngka - 1) : (int)$tahunAngka;

        $data = [
            'tanggal' => $arrayTanggal,
            'bulan' => $begin->format('F'),
            'listAbsen' => $listAbsen,
            'listSiswa' => $listSiswa,
            'jumlahSiswa' => ['laki' => $laki, 'perempuan' => count($listSiswa) - $laki],
            'kelas' => $kelas,
            'grup' => "Kelas " . ($kelas['kelas'] ?? '') . " " . ($kelas['jurusan'] ?? ''),
            'tahun_awal' => $tahun_awal
        ];

        // --- Generate File & Tampilkan View ---
        if ($type == 'doc') {
            $filename = 'laporan_absen_' . str_replace(' ', '_', $data['grup']) . '_' . $begin->format('F-Y') . '.doc';
            $this->response->setHeader('Content-type', 'application/vnd.ms-word');
            $this->response->setHeader('Content-Disposition', 'attachment;Filename=' . $filename);
        }
        
        return view('admin/generate-laporan/laporan-siswa', $data);
    }
}