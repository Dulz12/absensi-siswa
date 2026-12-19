
<form id="formOrangtua" action="<?= base_url('admin/siswa/orangtua/simpan') ?>" method="post">
    <?= csrf_field() ?>
    <div class="modal-header">
        <h5 class="modal-title" id="orangtuaModalLabel">Tambah Data Orang Tua</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
        <div class="form-group">
            <label for="nama_orangtua">Nama Lengkap Orang Tua</label>
            <input type="text" class="form-control" id="nama_orangtua" name="nama_orangtua" required>
        </div>
        <div class="form-group">
            <label for="nik">NIK</label>
            <input type="text" class="form-control" id="nik" name="nik" required minlength="16" maxlength="16">
        </div>
        <hr>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" class="form-control" id="username" name="username" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <!-- PERUBAHAN: Menambahkan input konfirmasi password -->
        <div class="form-group">
            <label for="confirm_password">Konfirmasi Password</label>
            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
        </div>
        <hr>
        <div class="form-group">
            <label for="id_siswa">Hubungkan dengan Siswa</label>
            <select id="id_siswa" name="id_siswa[]" class="form-control select2-siswa" multiple="multiple" style="width: 100%;">
                <?php if (!empty($siswa)) : ?>
                    <?php foreach ($siswa as $s) : ?>
                        <option value="<?= $s['id_siswa'] ?>">
                            <?= esc($s['nama_siswa']) ?> (<?= esc($s['kelas'] ?? 'N/A') ?> - <?= esc($s['jurusan'] ?? 'N/A') ?>)
                        </option>
                    <?php endforeach; ?>
                <?php else : ?>
                    <option disabled>Tidak ada siswa yang bisa dihubungkan.</option>
                <?php endif; ?>
            </select>
            <small class="form-text text-muted">Pilih satu atau lebih siswa yang belum memiliki orang tua.</small>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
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
