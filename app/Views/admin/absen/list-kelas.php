<?= $this->extend('templates/admin_page_layout') ?>
<?= $this->section('content') ?>

<div class="content">
   <div class="container-fluid">
      <div class="d-flex justify-content-between align-items-center my-4 px-2">
         <div>
            <h3 class="mb-1 font-weight-bold">📚 Daftar Kelas</h3>
            <p class="text-muted mb-0">Berikut adalah daftar kelas yang terdaftar.</p>
         </div>
         <!-- Tombol Tambah Kelas -->
         <button data-bs-toggle="modal" data-bs-target="#tambahKelasModal" class="btn btn-primary d-flex align-items-center shadow-sm">
            <i class="material-icons mr-2">add</i> Tambah Kelas
         </button>
      </div>

      <!-- Flash Message -->
      <?php if (session()->getFlashdata('success')) : ?>
         <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
      <?php endif; ?>
      <?php if (session()->getFlashdata('error')) : ?>
         <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
      <?php endif; ?>

      <!-- List Kelas -->
      <div class="row">
         <?php foreach ($kelas as $value) : ?>
            <?php
               $idKelas = $value['id_kelas'];
               $namaKelas = $value['kelas'] . ' ' . $value['jurusan'];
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

   <!-- Modal: Tambah Kelas -->
   <div class="modal fade" id="tambahKelasModal" tabindex="-1" aria-labelledby="tambahKelasModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
         <div class="modal-content shadow">
            <form id="formTambahKelas" action="javascript:void(0);">
               <div class="modal-header">
                  <h5 class="modal-title font-weight-bold">➕ Tambah Data Kelas</h5>
                  <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                     <span aria-hidden="true">&times;</span>
                  </button>
               </div>
               <div class="modal-body">
                  <div class="form-group">
                     <label for="kelas">Tingkat Kelas</label>
                     <select class="custom-select" id="kelas" name="kelas" required>
                        <option value="">-- Pilih Kelas --</option>
                        <option value="X">X</option>
                        <option value="XI">XI</option>
                        <option value="XII">XII</option>
                     </select>
                  </div>
                  <div class="form-group mt-3">
                     <label for="jurusan">Nama Jurusan</label>
                     <input type="text" id="jurusan" class="form-control" name="jurusan" placeholder="Contoh: TPM, TKR, TKJ" required>
                  </div>
               </div>
               <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                  <button type="submit" class="btn btn-primary">Simpan</button>
               </div>
            </form>
         </div>
      </div>
   </div>
</div>

<!-- Script Ajax Tambah Kelas -->
<script>
   $(document).ready(function () {
      $('#formTambahKelas').submit(function (e) {
         e.preventDefault();

         const formData = $(this).serialize();

         $.post("<?= base_url('admin/tambah-kelas'); ?>", formData, function (response) {
            if (response.status) {
               alert('Berhasil menambahkan kelas: ' + response.kelas);
               location.reload();
            } else {
               alert('Gagal menambahkan kelas: ' + response.kelas);
            }
         }).fail(function (xhr, status, error) {
            alert('Terjadi kesalahan: ' + error);
         });
      });
   });
</script>

<?= $this->endSection() ?>
