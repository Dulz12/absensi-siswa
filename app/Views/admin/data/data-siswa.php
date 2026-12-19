<?= $this->extend('templates/admin_page_layout') ?>
<?= $this->section('content') ?>
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <?php if (session()->getFlashdata('msg')) : ?>
                    <div class="alert alert-success alert-dismissible fade show px-3" role="alert">
                        <i class="material-icons mr-2">check_circle</i>
                        <?= session()->getFlashdata('msg') ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <a class="btn btn-primary" href="<?= base_url('admin/siswa/create'); ?>">
                            <i class="material-icons mr-2">add</i> Tambah Data Siswa
                        </a>
                    </div>
                    <button id="toggleOrangtuaBtn" class="btn btn-info">
                        <i class="material-icons mr-2">group</i> Kelola Data Orang Tua
                    </button>
                </div>

                <div class="card">
                    <div class="card-header card-header-tabs card-header-primary">
                        <div class="nav-tabs-navigation">
                            <div class="row">
                                <div class="col-md-2">
                                    <h4 class="card-title"><b>Daftar Siswa</b></h4>
                                    <p class="card-category">Angkatan 2023/2024</p>
                                </div>
                                <div class="col-md-4">
                                    <div class="nav-tabs-wrapper">
                                        <span class="nav-tabs-title">Kelas:</span>
                                        <ul class="nav nav-tabs" data-tabs="tabs">
<li class="nav-item">
    <a href="#" class="nav-link active filter-kelas" data-kelas="">Semua</a>
</li>
<li class="nav-item">
    <a href="#" class="nav-link filter-kelas" data-kelas="X">X</a>
</li>
<li class="nav-item">
    <a href="#" class="nav-link filter-kelas" data-kelas="XI">XI</a>
</li>
<li class="nav-item">
    <a href="#" class="nav-link filter-kelas" data-kelas="XII">XII</a>
</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="nav-tabs-wrapper">
                                        <span class="nav-tabs-title">Jurusan:</span>
                                        <ul class="nav nav-tabs" data-tabs="tabs">
                                           <li class="nav-item">
    <a href="#" class="nav-link active filter-jurusan" data-jurusan="">Semua</a>
</li>
<li class="nav-item">
    <a href="#" class="nav-link filter-jurusan" data-jurusan="TKJ">TKJ</a>
</li>
<li class="nav-item">
    <a href="#" class="nav-link filter-jurusan" data-jurusan="TPM">TPM</a>
</li>
<li class="nav-item">
    <a href="#" class="nav-link filter-jurusan" data-jurusan="TKR">TKR</a>
</li>

                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="dataSiswa" class="card-body">
                        <p class="text-center mt-3">Memuat data siswa...</p>
                    </div>
                </div>

                <!-- Wadah untuk Tabel Orang Tua -->
                <div id="list-orangtua" class="card mt-5" style="display: none;">
                    <!-- Konten tabel orang tua akan dimuat di sini oleh AJAX -->
                </div>

            </div>
        </div>
    </div>
</div>

<!-- ======================================================================= -->
<!-- == BAGIAN YANG DITAMBAHKAN DAN DIPERBARUI ADA DI BAWAH INI == -->
<!-- ======================================================================= -->

<!-- 1. WADAH MODAL (POP-UP) UNTUK FORM ORANG TUA -->
<div class="modal fade" id="orangtuaModal" tabindex="-1" role="dialog" aria-labelledby="orangtuaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <!-- Konten dinamis (form tambah/edit) dari AJAX akan dimuat di sini -->
        </div>
    </div>
</div>

<!-- 2. BLOK SCRIPT LENGKAP -->
<script>
    // Variabel global untuk filter
    var kelas = null;
    var jurusan = null;

    // Fungsi untuk memuat data siswa (sudah ada)
    function getDataSiswa(_kelas = null, _jurusan = null) {
        $.ajax({
            url: "<?= base_url('/admin/siswa') ?>",
            type: 'post',
            data: {
                'kelas': _kelas,
                'jurusan': _jurusan
            },
            success: function(response) {
                $('#dataSiswa').html(response);
            },
            error: function(xhr) {
                $('#dataSiswa').html('<p class="text-danger text-center">Gagal memuat data siswa.</p>');
            }
        });
    }

    // Panggil fungsi saat halaman dimuat
    getDataSiswa(kelas, jurusan);

    // Fungsi untuk memuat data orang tua (sudah ada, sedikit disempurnakan)
    function loadOrangtuaList() {
        var container = $('#list-orangtua');
        var button = $('#toggleOrangtuaBtn');
        
        button.html('⏳ Memuat...');
        $.ajax({
            url: "<?= base_url('admin/siswa/orangtua') ?>",
            method: "POST",
            success: function(response) {
                container.html(response).slideDown(); // Langsung isi dengan response HTML
                button.html('<i class="material-icons mr-2">visibility_off</i> Sembunyikan Data Orang Tua');
            },
            error: function() {
                container.html('<div class="card-body"><p class="text-danger">Gagal memuat data.</p></div>').slideDown();
                button.html('<i class="material-icons mr-2">group</i> Kelola Data Orang Tua');
            }
        });
    }

    // Event handler untuk tombol "Kelola Data Orang Tua"
    $('#toggleOrangtuaBtn').on('click', function() {
        var container = $('#list-orangtua');
        if (container.is(':visible')) {
            container.slideUp();
            $(this).html('<i class="material-icons mr-2">group</i> Kelola Data Orang Tua');
        } else {
            loadOrangtuaList();
        }
    });

    // =============================================================
    // == FUNGSI BARU UNTUK TAMBAH, EDIT, SIMPAN, DAN HAPUS ORANG TUA ==
    // =============================================================

    // Fungsi untuk memuat form TAMBAH orang tua ke dalam modal
    function tambahOrangtua() {
        $.ajax({
            url: "<?= base_url('admin/siswa/orangtua/tambah') ?>",
            success: function(response) {
                $('.modal-content').html(response);
                $('#orangtuaModal').modal('show');
            },
            error: function() {
                alert('Gagal memuat form tambah.');
            }
        });
    }

    // Fungsi untuk memuat form EDIT orang tua ke dalam modal
    function editOrangtua(id) {
        if (!id) {
            alert('ID User tidak valid.');
            return;
        }
        $.ajax({
            url: "<?= base_url('admin/siswa/orangtua/edit/') ?>" + id,
            success: function(response) {
                $('.modal-content').html(response);
                $('#orangtuaModal').modal('show');
            },
            error: function() {
                alert('Gagal memuat form edit.');
            }
        });
    }

    // Fungsi untuk menangani SEMUA form submission (Tambah dan Edit) di dalam modal
    $(document).on('submit', '#formOrangtua', function(e) {
        e.preventDefault();
        var form = $(this);
        var url = form.attr('action');

        $.ajax({
            type: 'POST',
            url: url,
            data: form.serialize(),
            dataType: 'json', // Penting: memberitahu jQuery untuk mengharapkan JSON
            beforeSend: function() {
                form.find('button[type="submit"]').prop('disabled', true).html('Menyimpan...');
            },
            success: function(response) {
                if (response.success) {
                    $('#orangtuaModal').modal('hide');
                    loadOrangtuaList(); // Muat ulang daftar orang tua
                    // Tampilkan notifikasi yang lebih baik jika Anda menggunakan library seperti SweetAlert atau Noty
                    alert(response.message);
                } else {
                    // Tampilkan error validasi
                    let errorString = 'Terdapat kesalahan:\n';
                    $.each(response.errors, function(key, value) {
                        errorString += '- ' + value + '\n';
                    });
                    alert(errorString);
                }
            },
            error: function() {
                alert('Terjadi kesalahan saat mengirim data. Periksa koneksi Anda.');
            },
            complete: function() {
                form.find('button[type="submit"]').prop('disabled', false).html('Simpan');
            }
        });
    });

    // Fungsi untuk menangani HAPUS data menggunakan AJAX
    $(document).on('submit', '.form-hapus-orangtua', function(e) {
        e.preventDefault();

        if (!confirm('Apakah Anda yakin ingin menghapus data orang tua ini?')) {
            return;
        }

        var form = $(this);
        var url = form.attr('action');

        $.ajax({
            type: 'POST',
            url: url,
            data: form.serialize(),
            dataType: 'json', // Penting
            success: function(response) {
                if (response.success) {
                    loadOrangtuaList(); // Muat ulang daftar orang tua
                    alert(response.message);
                } else {
                    alert('Gagal menghapus: ' + (response.message || 'Error tidak diketahui'));
                }
            },
            error: function() {
                alert('Terjadi kesalahan koneksi saat mencoba menghapus.');
            }
        });
    });

    // Event filter kelas
$(document).on('click', '.filter-kelas', function (e) {
    e.preventDefault();
    kelas = $(this).data('kelas');

    $('.filter-kelas').removeClass('active');
    $(this).addClass('active');

    getDataSiswa(kelas, jurusan);
});

// Event filter jurusan
$(document).on('click', '.filter-jurusan', function (e) {
    e.preventDefault();
    jurusan = $(this).data('jurusan');

    $('.filter-jurusan').removeClass('active');
    $(this).addClass('active');

    getDataSiswa(kelas, jurusan);
});

</script>
<?= $this->endSection() ?>