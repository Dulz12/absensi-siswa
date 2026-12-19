<?php if (empty($orangtua)) : ?>
    <div class="card-body text-center">
        <p class="mt-3 text-muted">Tidak ada data orang tua yang terdaftar di sistem.</p>
        <button type="button" class="btn btn-success mt-2" onclick="tambahOrangtua()">
            <i class="material-icons mr-1">person_add</i> Tambah
        </button>
    </div>
<?php else : ?>
    <div class="card-header card-header-info">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div class="mb-2 mb-md-0">
                <h4 class="card-title mb-1"><b>Daftar Orang Tua</b></h4>
                <p class="card-category mb-0">Semua orang tua yang terdaftar di sistem.</p>
            </div>
            <div>
                <button type="button" class="btn btn-success" onclick="tambahOrangtua()">
                    <i class="material-icons mr-1">person_add</i> Tambah
                </button>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <div class="form-group">
    <input type="text" id="searchOrangtua" class="form-control" placeholder="Cari orang tua dengan nama siswa, kelas, jurusan, ..." onkeyup="searchOrangtuaTable()">
</div>
            <table class="table table-hover table-striped mb-0">
                <thead class="text-primary">
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Nama Orangtua</th>
                        <th scope="col">NIK</th>
                        <th scope="col">Nama Siswa</th>
                        <th scope="col">Kelas</th>
                        <th scope="col">Jurusan</th>
                        <th scope="col">Nomor HP Orangtua</th>
                        <th scope="col">Email</th>
                        <th scope="col">Username</th>
                        <th scope="col" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php foreach ($orangtua as $o) : ?>
                        <tr>
                            <td class="text-nowrap"><?= $no++; ?></td>
                            <td><?= esc($o['nama_orangtua'] ?? '—'); ?></td>
                            <td><?= esc($o['nik'] ?? '—'); ?></td>
                            <td>
                                <?php if (!empty($o['siswa'])) : ?>
                                    <?= esc(implode(', ', array_column($o['siswa'], 'nama_siswa'))); ?>
                                <?php else : ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($o['siswa'])) : ?>
                                    <?php
                                    $kelasList = array_unique(array_column($o['siswa'], 'kelas'));
                                    echo esc(implode(', ', $kelasList));
                                    ?>
                                <?php else : ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($o['siswa'])) : ?>
                                    <?php
                                    $jurusanList = array_unique(array_column($o['siswa'], 'jurusan'));
                                    echo esc(implode(', ', $jurusanList));
                                    ?>
                                <?php else : ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($o['siswa'])) : ?>
                                    <?php
                                    $hpList = array_column($o['siswa'], 'no_hp');
                                    echo esc(implode(', ', $hpList));
                                    ?>
                                <?php else : ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td><?= esc($o['email'] ?? '—'); ?></td>
                            <td><?= esc($o['username'] ?? '—'); ?></td>
                            <td class="text-center">
                                <button type="button" onclick="editOrangtua(<?= $o['id_user'] ?? 0 ?>)" class="btn btn-sm btn-warning" aria-label="Edit data orang tua" title="Edit Data Orang Tua">
                                    <i class="material-icons">edit</i>
                                </button>
                                <form action="<?= base_url('admin/siswa/orangtua/hapus/' . ($o['id_user'] ?? '')); ?>" method="post" class="d-inline form-hapus-orangtua" aria-label="Hapus orang tua">
                                    <?= csrf_field(); ?>
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus Data Orang Tua" onclick="return confirm('Yakin ingin menghapus data orang tua ini?');">
                                        <i class="material-icons">delete</i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
<script>
function searchOrangtuaTable() {
    const filter = document.getElementById("searchOrangtua").value.toLowerCase();
    document.querySelectorAll("table tbody tr").forEach(tr => {
        let found = false;
        tr.querySelectorAll("td").forEach((cell, i) => {
            // Batasi pencarian hanya di kolom 1-8 (tanpa kolom aksi)
            if (i > 0 && i < 9 && cell.textContent.toLowerCase().includes(filter)) {
                found = true;
            }
        });
        tr.style.display = found ? "" : "none";
    });
}
</script>
