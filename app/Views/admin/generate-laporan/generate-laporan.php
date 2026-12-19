<?= $this->extend('templates/admin_page_layout') ?>
<?= $this->section('content') ?>

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 col-md-12">

                <?php if (session()->getFlashdata('msg')) : ?>
                    <div class="pb-2 px-3">
                        <div class="alert alert-<?= session()->getFlashdata('error') == true ? 'danger' : 'success' ?>">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <i class="material-icons">close</i>
                            </button>
                            <?= session()->getFlashdata('msg') ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header card-header-tabs card-header-info">
                        <div class="nav-tabs-navigation">
                            <div class="row">
                                <div class="col">
                                    <h4 class="card-title"><b>Generate Laporan</b></h4>
                                    <p class="card-category">Laporan absen</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card h-100">
                                   <form action="<?= base_url('admin/laporan/siswa'); ?>" method="post" class="card-body d-flex flex-column">
    <h4 class="text-primary"><b>Laporan Absen Siswa</b></h4>

    <div class="row align-items-center">
        <div class="col-auto">
            <p class="d-inline"><b>Bulan :</b></p>
        </div>
        <div class="col-5">
            <input type="month" name="tanggalSiswa" class="form-control" value="<?= old('tanggalSiswa', date('Y-m')); ?>">
        </div>
    </div>

    <?php if (isset($role) && $role == 'petugas') : ?>
        
        <p class="mt-3 mb-1"><b>Pilih Kelas:</b></p>
        <select name="kelas" class="custom-select" required>
            <option value="">-- Pilih kelas --</option>
            <?php foreach ($kelas as $value) : ?>
                <?php
                $idKelas = $value['id_kelas'];
                $namaKelas = "{$value['kelas']} {$value['jurusan']}";
                $jumlahSiswa = isset($siswaPerKelas[$idKelas]) ? count($siswaPerKelas[$idKelas]) : 0;
                ?>
                <option value="<?= $idKelas; ?>" <?= old('kelas') == $idKelas ? 'selected' : ''; ?>>
                    <?= "$namaKelas - {$jumlahSiswa} siswa"; ?>
                </option>
            <?php endforeach; ?>
        </select>

    <?php elseif (isset($role) && $role == 'orangtua') : ?>
        
        <p class="mt-3 mb-1"><b>Pilih Nama Anak:</b></p>
        <select name="id_siswa" class="custom-select" required>
            <option value="">-- Pilih anak Anda --</option>
            <?php if (!empty($anak_siswa)) : ?>
                <?php foreach ($anak_siswa as $anak) : ?>
                    <option value="<?= $anak['id_siswa']; ?>" <?= old('id_siswa') == $anak['id_siswa'] ? 'selected' : ''; ?>>
                        <?= esc($anak['nama_siswa']); ?>
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
        
        <?php if (empty($anak_siswa)) : ?>
            <small class="text-danger mt-1">
                Tidak ada data anak yang terhubung dengan akun Anda.
            </small>
        <?php endif; ?>

    <?php endif; ?>

    <div class="errMsg">
        <?php if (session()->has('errors')) : ?>
            <div class="alert alert-danger mt-3 pb-0">
                <ul class="my-0">
                    <?php foreach (session('errors') as $error) : ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
        <?php endif ?>
    </div>

    <div class="mt-auto d-flex flex-column gap-2 pt-3">
        <button type="submit" name="type" value="pdf" class="btn btn-danger pl-3 mb-2">
            <div class="row align-items-center">
                <div class="col-auto">
                    <i class="material-icons" style="font-size: 32px;">print</i>
                </div>
                <div class="col">
                    <div class="text-start">
                        <h4 class="d-inline"><b>Generate PDF</b></h4>
                    </div>
                </div>
            </div>
        </button>

        <button type="submit" name="type" value="doc" class="btn btn-info pl-3">
            <div class="row align-items-center">
                <div class="col-auto">
                    <i class="material-icons" style="font-size: 32px;">description</i>
                </div>
                <div class="col">
                    <div class="text-start">
                        <h4 class="d-inline"><b>Generate DOC</b></h4>
                    </div>
                </div>
            </div>
        </button>
    </div>
</form>
                                </div>
                            </div>
                        </div>
                        <br><br>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>