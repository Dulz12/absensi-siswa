
<form id="formOrangtua" action="<?= base_url('admin/siswa/orangtua/update/' . ($orangtua['id_user'] ?? '')) ?>" method="post">
    <?= csrf_field() ?>
    <div class="modal-header">
        <h5 class="modal-title" id="orangtuaModalLabel">Edit Data Orang Tua</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
        <div class="form-group">
            <label for="nama_orangtua">Nama Lengkap Orang Tua</label>
            <input type="text" class="form-control" id="nama_orangtua" name="nama_orangtua" value="<?= esc($orangtua['nama_orangtua'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="nik">NIK</label>
            <input type="text" class="form-control" id="nik" name="nik" value="<?= esc($orangtua['nik'] ?? '') ?>" required minlength="16" maxlength="16">
        </div>
        <hr>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= esc($orangtua['email'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" class="form-control" id="username" name="username" value="<?= esc($orangtua['username'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="password">Password Baru (Opsional)</label>
            <input type="password" class="form-control" id="password" name="password">
            <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah password.</small>
        </div>
        <!-- PERUBAHAN: Menambahkan input konfirmasi password -->
        <div class="form-group">
            <label for="confirm_password">Konfirmasi Password Baru</label>
            <input type="password" class="form-control" id="confirm_password" name="confirm_password">
        </div>
        <hr>
        <div class="form-group">
            <label for="id_siswa">Hubungkan dengan Siswa</label>
            <select id="id_siswa" name="id_siswa[]" class="form-control select2-siswa" multiple="multiple" style="width: 100%;">
                <?php if (!empty($siswa)) : ?>
                    <?php foreach ($siswa as $s) : ?>
                        <?php
                        // Cek apakah ID siswa ini ada di dalam array siswa yang sudah terhubung
                        $isSelected = in_array($s['id_siswa'], $siswaTerkaitIds ?? []);
                        ?>
                        <option value="<?= $s['id_siswa'] ?>" <?= $isSelected ? 'selected' : '' ?>>
                            <?= esc($s['nama_siswa']) ?> (<?= esc($s['kelas'] ?? 'N/A') ?> - <?= esc($s['jurusan'] ?? 'N/A') ?>)
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
            <small class="form-text text-muted">Pilih satu atau lebih siswa untuk dihubungkan dengan orang tua ini.</small>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </div>
</form>
<script>
    // Inisialisasi Select2 untuk dropdown siswa
    $(document).ready(function() {
        $('.select2-siswa').select2({
            placeholder: "Cari dan pilih siswa",
            width: '100%',
            // Baris ini penting agar dropdown muncul di atas modal
            dropdownParent: $('#orangtuaModal')
        });
    });
</script>
