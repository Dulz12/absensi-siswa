<div class="card-body table-responsive">
    <?php if (!$empty) : ?>
        <table class="table table-hover">
            <thead class="text-primary">
                <tr>
                    <th><b>No</b></th>
                    <th><b>NIS</b></th>
                    <th><b>Nama Siswa</b></th>
                    <th><b>NIK Orang Tua</b></th>
                    <th><b>Jenis Kelamin</b></th>
                    <th><b>Kelas</b></th>
                    <th><b>Jurusan</b></th>
                    <th><b>No HP Orangtua</b></th>
                    <th><b>Aksi</b></th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1;
                foreach ($data as $value) : ?>
                    <tr>
                        <td class="text-nowrap"><?= $i++; ?></td>
                        <td class="text-nowrap"><?= esc($value['nis']); ?></td>
                        <td><b><?= esc($value['nama_siswa']); ?></b></td>
                        
                        <!-- PERBAIKAN: Menggunakan variabel $value, bukan $item -->
                        <td><?= esc($value['nik_orangtua'] ?? '-'); ?></td>
                        
                        <td><?= esc($value['jenis_kelamin']); ?></td>
                        <td><?= esc($value['kelas']); ?></td>
                        <td><?= esc($value['jurusan']); ?></td>
                        <td><?= esc($value['no_hp']); ?></td>
                        <td class="text-nowrap">
                            <a href="<?= base_url('admin/siswa/edit/' . $value['id_siswa']); ?>" class="btn btn-primary btn-sm">
                                <i class="material-icons">edit</i> Edit
                            </a>
                            <form action="<?= base_url('admin/siswa/delete/' . $value['id_siswa']); ?>" method="post" class="d-inline">
                                <?= csrf_field(); ?>
                                <input type="hidden" name="_method" value="DELETE">
                                <button onclick="return confirm('Konfirmasi untuk menghapus data');" type="submit" class="btn btn-danger btn-sm">
                                    <i class="material-icons">delete_forever</i> Delete
                                </button>
                            </form>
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


