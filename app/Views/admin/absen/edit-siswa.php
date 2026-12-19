<?= $this->extend('templates/admin_page_layout') ?>
<?= $this->section('content') ?>

<div class="container mt-5">
   <div class="row justify-content-center">
      <div class="col-md-8">
         <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
               <h5 class="mb-0"><i class="fas fa-edit mr-2"></i> Edit Data Kelas</h5>
               <a href="<?= base_url('/admin/absen-siswa') ?>" class="btn btn-sm btn-light">
                  <i class="fas fa-arrow-left"></i> Kembali
               </a>
            </div>
            <form id="formTambahKelas" action="<?= base_url('/admin/absen-siswa/edit-aksi/' . $kelas["id_kelas"]); ?>" method="POST">
               <div class="card-body">
                  <div class="form-group">
                     <label for="kelas"><strong>Kelas</strong></label>
                     <select class="form-control" id="kelas" name="kelas" required>
                        <?php foreach ($kelasDump as $item): ?>
                           <option value="<?= $item ?>" <?= ($kelas["kelas"] == $item) ? 'selected' : '' ?>>
                              <?= $item ?>
                           </option>
                        <?php endforeach; ?>
                     </select>
                  </div>

                  <div class="form-group mt-3">
                     <label for="jurusan"><strong>Jurusan</strong></label>
                     <input type="text" id="jurusan" class="form-control" name="jurusan" value="<?= $kelas["jurusan"]?>" placeholder="Nama jurusan" required>
                  </div>
               </div>
               <div class="card-footer bg-white text-right">
                  <button type="submit" class="btn btn-success">
                     <i class="fas fa-save mr-1"></i> Simpan
                  </button>
                  <a href="<?= base_url('/admin/absen-siswa') ?>" class="btn btn-secondary ml-2">
                     <i class="fas fa-times"></i> Batal
                  </a>
               </div>
            </form>
         </div>
      </div>
   </div>
</div>

<?= $this->endSection() ?>

