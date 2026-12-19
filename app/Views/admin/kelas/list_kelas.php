<?= $this->extend('templates/admin_page_layout') ?>
<?= $this->section('content') ?>

<div class="content">
   <div class="container-fluid">
      <div class="d-flex justify-content-between align-items-center my-4 px-2">
         <div>
            <h3 class="mb-1 font-weight-bold">📚 Daftar Kelas</h3>
            <p class="text-muted mb-0">Berikut adalah daftar kelas yang terdaftar.</p>
         </div>
         <button data-bs-toggle="modal" data-bs-target="#modalTambahKelas" class="btn btn-primary d-flex align-items-center shadow-sm">
            <i class="material-icons mr-2">add</i> Tambah Kelas
         </button>
      </div>

      <!-- Flash message -->
      <?php if (session()->getFlashdata('success')) : ?>
         <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
      <?php endif; ?>
      <?php if (session()->getFlashdata('error')) : ?>
         <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
      <?php endif; ?>

      <div class="row">
         <?php foreach ($kelas as $value) : ?>
            <?php
               $idKelas = $value['id_kelas'];
               $namaKelas =  $value['kelas'] . ' ' . $value['jurusan'];
            ?>
            <div class="col-md-4 mb-4">
               <div class="card border-0 shadow h-100">
                  <div class="card-body text-center d-flex flex-column justify-content-center">
                     <h5 class="card-title text-primary font-weight-bold mb-3"><?= esc($namaKelas); ?></h5>
                     <div class="d-flex justify-content-center">
                        <a href="<?= base_url('admin/absen-siswa/edit-kelas/' . $idKelas); ?>" class="btn btn-outline-warning btn-sm mx-1">
                           <i class="material-icons mr-1">edit</i> Edit
                        </a>
                        <a href="<?= base_url('admin/absen-siswa/hapus-kelas/' . $idKelas); ?>"
                           onclick="return confirm('Apakah Anda yakin ingin menghapus kelas <?= esc($namaKelas); ?>?')"
                           class="btn btn-outline-danger btn-sm mx-1">
                           <i class="material-icons mr-1">delete</i> Hapus
                        </a>
                     </div>
                  </div>
               </div>
            </div>
         <?php endforeach; ?>
      </div>
   </div>

   <!-- Modal Tambah Kelas -->
   <?= view('admin/absen/form-tambah-kelas') ?>
</div>

<?= $this->endSection() ?>
