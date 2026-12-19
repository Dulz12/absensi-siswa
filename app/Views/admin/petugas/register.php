<?= $this->extend('templates/admin_page_layout') ?>
<?= $this->section('content') ?>

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header card-header-info mb-48">
                        <h4 class="card-title"><?= lang('Auth.register') ?></h4>
                        <p class="card-category">Buat akun petugas</p>
                    </div>
                    <div class="card-body mx-5 my-3">

                        <?= view('Myth\Auth\Views\_message_block') ?>

                        <form action="<?= base_url('admin/petugas/register') ?>" method="post">
                            <?= csrf_field() ?>

                            <div class="form-group mt-4">
                                <label for="email"><?= lang('Auth.email') ?></label>
                                <input type="email" id="email" name="email" class="form-control <?= isset($validation) && $validation->getError('email') ? 'is-invalid' : '' ?>" placeholder="example@email.com" value="<?= old('email') ?>">
                                <?php if (isset($validation) && $validation->getError('email')) : ?>
                                    <div class="invalid-feedback">
                                        <?= $validation->getError('email') ?>
                                    </div>
                                <?php endif ?>
                            </div>

                            <div class="form-group mt-4">
                                <label for="username"><?= lang('Auth.username') ?></label>
                                <input type="text" id="username" name="username" class="form-control <?= isset($validation) && $validation->getError('username') ? 'is-invalid' : '' ?>" placeholder="yourusername" value="<?= old('username') ?>">
                                <?php if (isset($validation) && $validation->getError('username')) : ?>
                                    <div class="invalid-feedback">
                                        <?= $validation->getError('username') ?>
                                    </div>
                                <?php endif ?>
                            </div>

                            <div class="form-group mt-4">
                                <label for="password"><?= lang('Auth.password') ?></label>
                                <input type="password" id="password" name="password" class="form-control <?= isset($validation) && $validation->getError('password') ? 'is-invalid' : '' ?>" autocomplete="off">
                                <?php if (isset($validation) && $validation->getError('password')) : ?>
                                    <div class="invalid-feedback">
                                        <?= $validation->getError('password') ?>
                                    </div>
                                <?php endif ?>
                            </div>

                            <div class="form-group mt-4">
                                <label for="pass_confirm"><?= lang('Auth.repeatPassword') ?></label>
                                <input type="password" id="pass_confirm" name="pass_confirm" class="form-control <?= isset($validation) && $validation->getError('pass_confirm') ? 'is-invalid' : '' ?>" autocomplete="off">
                                <?php if (isset($validation) && $validation->getError('pass_confirm')) : ?>
                                    <div class="invalid-feedback">
                                        <?= $validation->getError('pass_confirm') ?>
                                    </div>
                                <?php endif ?>
                            </div>

                            <div class="form-group mt-4">
                                <label for="role">Role</label>
                                <select class="custom-select <?= isset($validation) && $validation->getError('role') ? 'is-invalid' : '' ?>" id="role" name="role">
                                    <option value="">-- Pilih role --</option>
                                    <?php foreach ($dataPetugas as $value => $text) : ?>
                                        <option value="<?= $value; ?>" <?= old('role') == $value ? 'selected' : ''; ?>>
                                            <?= $text; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (isset($validation) && $validation->getError('role')) : ?>
                                    <div class="invalid-feedback">
                                        <?= $validation->getError('role') ?>
                                    </div>
                                <?php endif ?>
                            </div>

                            <button type="submit" class="btn btn-info btn-block mt-4"><?= lang('Auth.register') ?></button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
