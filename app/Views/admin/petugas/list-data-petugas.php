<div class="card-body table-responsive">
   <?php if (!$empty) : ?>
      <table class="table table-hover">
         <thead class="text-info">
            <tr>
               <th><b>No</b></th>
               <th><b>Username</b></th>
               <th><b>Email</b></th>
               <th><b>Role</b></th>
               <th><b>Aksi</b></th>
            </tr>
         </thead>
         <tbody>
            <?php 
            $i = 1; 
            // Array mapping role ID ke nama role, bisa kamu definisikan di controller
             $dataPetugas = [
      1 => "Petugas",
      2 => "Wali Kelas",
      3 => "Kepala Sekolah",
      4 => "Orang Tua"
   ];
            foreach ($data as $value) : ?>
               <tr>
                  <td><?= $i++; ?></td>
                  <td><?= esc($value['username']); ?></td>
                  <td><b><?= esc($value['email']); ?></b></td>
                  <td>
                     <?= isset($dataPetugas[$value['is_superadmin']]) ? esc($dataPetugas[$value['is_superadmin']]) : 'Tidak Diketahui'; ?>
                  </td>
                  <td>
                     <?php if ($value['username'] == 'superadmin') : ?>
                        <button disabled class="btn btn-disabled p-2" id="<?= esc($value['username']); ?>">
                           <i class="material-icons">edit</i> Edit
                        </button>
                        <button disabled class="btn btn-disabled p-2" id="<?= esc($value['username']); ?>">
                           <i class="material-icons">delete_forever</i> Delete
                        </button>
                     <?php else : ?>
                        <a href="<?= base_url('admin/petugas/edit/' . $value['id']); ?>" class="btn btn-info p-2" id="<?= esc($value['username']); ?>">
                           <i class="material-icons">edit</i> Edit
                        </a>
                        <form action="<?= base_url('admin/petugas/delete/' . $value['id']); ?>" method="post" class="d-inline" onsubmit="return confirm('Konfirmasi untuk menghapus data');">
                           <?= csrf_field(); ?>
                           <input type="hidden" name="_method" value="DELETE">
                           <button type="submit" class="btn btn-danger p-2" id="<?= esc($value['username']); ?>">
                              <i class="material-icons">delete_forever</i> Delete
                           </button>
                        </form>
                     <?php endif; ?>
                  </td>
               </tr>
            <?php endforeach; ?>
         </tbody>
      </table>
   <?php else : ?>
      <div class="row">
         <div class="col">
            <h4 class="text-center text-danger">Data tidak ditemukan</h4>
         </div>
      </div>
   <?php endif; ?>
</div>
