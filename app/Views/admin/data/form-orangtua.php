<form action="<?= $action; ?>" method="post">
    <?= csrf_field(); ?>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="nama_orangtua" class="form-label">Nama Orang Tua</label>
            <input type="text" name="nama_orangtua" class="form-control" value="<?= old('nama_orangtua', $orangtua['nama_orangtua'] ?? '') ?>" required>
        </div>
        <div class="col-md-6 mb-3">
            <label for="nik" class="form-label">NIK</label>
            <input type="text" name="nik" class="form-control" value="<?= old('nik', $orangtua['nik'] ?? '') ?>" required>
        </div>
    </div>
    <hr>
    <h5 class="mb-3">Informasi Akun Login</h5>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= old('email', $orangtua['email'] ?? '') ?>" required>
        </div>
        <div class="col-md-6 mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" class="form-control" value="<?= old('username', $orangtua['username'] ?? '') ?>" required>
        </div>
        <div class="col-md-6 mb-3">
            <label for="password" class="form-label">Password <?= $orangtua ? '(Kosongkan jika tidak diubah)' : '' ?></label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="col-md-6 mb-3">
            <label for="confirm_password" class="form-label">Konfirmasi Password</label>
            <input type="password" name="confirm_password" class="form-control">
        </div>
    </div>
    <div class="text-end mt-3">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
</form>
