<?= $this->extend('templates/admin_page_layout') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <div class="card shadow rounded-4">
        <div class="card-body p-5">
            <h3 class="mb-4"><i class="bi bi-pencil-square me-2"></i>Edit Surat Perizinan</h3>

            <form action="<?= base_url('admin/surat-perizinan/update/' . $surat['id']) ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field(); ?>
                <input type="hidden" name="file_lama" value="<?= esc($surat['file_surat']); ?>">
                <!-- PERBAIKAN: Menambahkan input tersembunyi untuk id_siswa -->
                <input type="hidden" name="id_siswa" value="<?= esc($surat['id_siswa']); ?>">

                <div class="row g-3">

                    <div class="col-md-12">
                        <label for="nama_siswa" class="form-label">👤 Nama Siswa</label>
                        <!-- Mengembalikan ke input readonly -->
                        <input type="text" class="form-control form-control-lg" value="<?= esc($surat['nama_siswa']) ?> - <?= esc($surat['kelas']) ?> <?= esc($surat['jurusan']) ?>" readonly>
                    </div>

                    <div class="col-md-6">
                        <label for="tanggal_mulai" class="form-label">📅 Tanggal Mulai</label>
                        <!-- Mengembalikan ke input readonly -->
                        <input type="date" name="tanggal_mulai" class="form-control form-control-lg" value="<?= esc($surat['tanggal_mulai']) ?>" readonly>
                    </div>

                    <div class="col-md-6">
                        <label for="tanggal_selesai" class="form-label">📅 Tanggal Selesai</label>
                        <!-- Mengembalikan ke input readonly -->
                        <input type="date" name="tanggal_selesai" class="form-control form-control-lg" value="<?= esc($surat['tanggal_selesai']) ?>" readonly>
                    </div>

                    <div class="col-12">
                        <label for="alasan" class="form-label">📝 Keterangan / Alasan</label>
                        <!-- Mengembalikan ke textarea readonly -->
                        <textarea name="alasan" class="form-control form-control-lg" rows="4" readonly><?= esc($surat['alasan']) ?></textarea>
                    </div>

                    <div class="col-md-6">
                        <label for="status" class="form-label">📌 Status</label>
                        <!-- Hanya status yang bisa diubah -->
                        <select name="status" class="form-select form-select-lg">
                            <option value="pending" <?= $surat['status'] === 'pending' ? 'selected' : '' ?>>Belum Diproses</option>
                            <option value="disetujui" <?= $surat['status'] === 'disetujui' ? 'selected' : '' ?>>Disetujui</option>
                            <option value="ditolak" <?= $surat['status'] === 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="file_surat" class="form-label">📄 Ganti File Surat </label>
                        <input type="file" name="file_surat" class="form-control form-control-lg">
                        <?php if ($surat['file_surat']): ?>
                            <small class="text-muted d-block mt-2">
                                File saat ini: <a href="<?= base_url('uploads/surat/' . $surat['file_surat']) ?>" target="_blank"><?= esc($surat['file_surat']) ?></a>
                            </small>
                        <?php endif; ?>
                    </div>

                    <div class="col-12 text-end mt-4">
                        <a href="<?= base_url('admin/absen-siswa') ?>" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-x-circle me-2"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-save me-2"></i>Simpan Perubahan
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>