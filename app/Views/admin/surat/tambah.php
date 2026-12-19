<?= $this->extend('templates/admin_page_layout') ?>
<?= $this->section('content'); ?>

<div class="container py-4">
    <div class="card border-0 rounded-4 shadow-lg overflow-hidden">
        <div class="bg-gradient text-white px-4 py-4" style="background: linear-gradient(135deg, #198754, #157347);">
            <h4 class="mb-0 d-flex align-items-center">
                <i class="bi bi-envelope-paper-fill me-2 fs-4"></i> Formulir Surat Perizinan Siswa
            </h4>
        </div>
        <div class="card-body px-5 py-4 bg-light-subtle">
            <form action="<?= base_url('admin/surat-perizinan/simpan'); ?>" method="post" enctype="multipart/form-data">
                <div class="row row-cols-1 row-cols-md-2 g-4">

                  <!-- Nama Siswa -->
<div class="col">
    <label class="form-label fw-semibold">
        <i class="bi bi-person-fill me-2 text-success"></i> Nama Siswa
    </label>
    <select name="id_siswa" class="form-select form-select-lg rounded-3 shadow-sm border-success" required>
        <option value="">-- Pilih Siswa --</option>
        <?php if (!empty($siswa)): ?>
            <?php foreach ($siswa as $s): ?>
                <option value="<?= esc($s['id_siswa']) ?>">
                    <?= esc($s['nama_siswa']) ?> - <?= esc($s['kelas']) ?> - <?= esc($s['jurusan']) ?>
                </option>
            <?php endforeach; ?>
        <?php else: ?>
            <option disabled>Tidak ada data siswa yang terhubung dengan akun Anda.</option>
        <?php endif; ?>
    </select>
</div>
                            
                    <!-- Hidden Inputs -->
                    <input type="hidden" name="kelas" id="kelasInput">
                    <input type="hidden" name="jurusan" id="jurusanInput">

                    <!-- Tanggal Mulai -->
                    <div class="col">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-calendar-event-fill me-2 text-success"></i> Tanggal Mulai Izin
                        </label>
                        <input type="date" name="tanggal_mulai" class="form-control form-control-lg rounded-3 shadow-sm border-success" required>
                    </div>

                    <!-- Tanggal Selesai -->
                    <div class="col">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-calendar-event me-2 text-success"></i> Tanggal Selesai Izin
                        </label>
                        <input type="date" name="tanggal_selesai" class="form-control form-control-lg rounded-3 shadow-sm border-success" required>
                    </div>

                    <!-- Upload Surat -->
                    <div class="col">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-upload me-2 text-success"></i> Upload Surat
                        </label>
                        <input type="file" name="file_surat" class="form-control form-control-lg rounded-3 shadow-sm border-secondary">
                    </div>

                    <!-- Alasan -->
                    <div class="col-12">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-card-text me-2 text-success"></i> Keterangan / Alasan
                        </label>
                        <textarea name="alasan" class="form-control form-control-lg rounded-3 shadow-sm border-success" rows="4" placeholder="Tuliskan alasan perizinan secara jelas..." required></textarea>
                    </div>

                    <!-- Tombol Submit -->
                    <div class="col-12 text-end mt-4">
                        <button type="submit" class="btn btn-lg btn-success rounded-3 shadow px-5 transition">
                            <i class="bi bi-send-check-fill me-2"></i> Simpan Izin
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Script Auto Isi Kelas & Jurusan -->
<script>
    const selectSiswa = document.querySelector('select[name="nama_siswa"]');
    const kelasInput = document.getElementById('kelasInput');
    const jurusanInput = document.getElementById('jurusanInput');

    if (selectSiswa) {
        selectSiswa.addEventListener('change', function () {
            const selected = this.options[this.selectedIndex];
            kelasInput.value = selected.getAttribute('data-kelas');
            jurusanInput.value = selected.getAttribute('data-jurusan');
        });
    }
</script>

<!-- Tambahan Style -->
<style>
    .transition {
        transition: all 0.3s ease-in-out;
    }

    .transition:hover {
        background-color: #146c43 !important;
        transform: scale(1.03);
    }

    .form-select:focus,
    .form-control:focus {
        border-color: #157347;
        box-shadow: 0 0 0 0.2rem rgba(21, 115, 71, 0.25);
    }
</style>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<?= $this->endSection(); ?>
