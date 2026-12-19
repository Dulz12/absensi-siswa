<?= $this->extend('templates/admin_page_layout') ?>
<?= $this->section('content') ?>

<div class="content">
    <div class="container-fluid">

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center my-4 px-2">
            <div>
                <h3 class="mb-1 font-weight-bold">📚 Daftar Kelas</h3>
                <p class="text-muted mb-0">Silakan pilih kelas untuk melihat data absensi siswa.</p>
            </div>
            <button id="toggleSuratBtn" onclick="toggleSurat()" class="btn btn-outline-primary rounded-pill px-4 mb-3">
                <i class="bi bi-journals me-2"></i>Lihat Surat Perizinan
            </button>
        </div>

        <!-- KARTU KELAS -->
        <div class="row">
            <?php foreach ($kelas as $value): ?>
                <?php $namaKelas = $value['kelas'] . ' ' . $value['jurusan']; ?>
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow h-100">
                        <div class="card-body text-center d-flex flex-column justify-content-center">
                            <h5 class="card-title text-primary font-weight-bold mb-3"><?= $namaKelas; ?></h5>
                            <div class="d-flex justify-content-center">
                                <button onclick="getSiswa('<?= $value['id_kelas']; ?>', '<?= $namaKelas; ?>')" class="btn btn-outline-primary btn-sm">
                                    <i class="material-icons mr-1">visibility</i> Lihat
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- INPUT TANGGAL -->
        <div class="row mt-3">
            <div class="col-md-4">
                <label for="tanggal" class="font-weight-bold">📅 Tanggal Absensi</label>
                <input type="date" id="tanggal" class="form-control shadow-sm" value="<?= date('Y-m-d'); ?>" onchange="onDateChange()">
            </div>
        </div>

        <!-- DATA SISWA DINAMIS -->
        <div id="kontainer-siswa-kelas"></div>

    <!-- SECTION SURAT -->
    <div class="card shadow-lg rounded-4 border-0 mt-5" id="section-surat-perizinan" style="display: none;">
        <div class="card-header bg-gradient text-white rounded-top-4 py-3 px-4 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #0d6efd, #0a58ca);">
            <h4 class="mb-0"><i class="bi bi-journal-check me-2"></i> Daftar Surat Perizinan</h4>
        </div>
        <div class="card-body p-4 bg-light-subtle">
            <input type="text" id="searchSurat" onkeyup="searchSuratTable()" class="form-control w-50 shadow-sm mb-3" placeholder="🔍 Cari surat berdasarkan nama, kelas, jurusan, atau keterangan...">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle shadow-sm rounded-3 overflow-hidden">
                    <thead class="table-primary text-white text-center">
                        <tr>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Jurusan</th>
                            <th>Tgl Mulai</th>
                            <th>Tgl Selesai</th>
                            <th>Keterangan</th>
                            <th>File</th>
                            <th>Pengirim</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="table-light text-center">
                        <?php if (!empty($dataSurat)): ?>
                            <?php foreach ($dataSurat as $surat): ?>
                                <tr class="<?= $surat['status'] === 'disetujui' ? 'table-success' : ($surat['status'] === 'ditolak' ? 'table-danger' : '') ?>">
                                    <td><?= esc($surat['nama_siswa'] ?? 'Tidak diketahui'); ?></td>
                                    <td><?= esc($surat['kelas'] ?? '-'); ?></td>
                                    <td><?= esc($surat['jurusan'] ?? '-'); ?></td>
                                    <td><?= date('d M Y', strtotime($surat['tanggal_mulai'])); ?></td>
                                    <td><?= date('d M Y', strtotime($surat['tanggal_selesai'])); ?></td>
                                    <td style="text-align: justify;"><?= esc($surat['alasan']); ?></td>
                                    <td>
                                        <?php if (!empty($surat['file_surat'])): ?>
                                            <a href="<?= base_url('uploads/surat/' . $surat['file_surat']); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3" target="_blank">
                                                <i class="bi bi-file-earmark-text me-1"></i> Lihat
                                            </a>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Tidak Ada</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= esc($surat['nama_orangtua'] ?? 'Tidak diketahui'); ?></td>
                                    <td>
                                        <!-- PERBAIKAN: Mengembalikan URL ke 'edit' agar sesuai dengan pesan error -->
                                        <a href="<?= base_url('admin/surat-perizinan/edit/' . $surat['id']); ?>" class="btn btn-sm btn-primary rounded-pill mb-1">
                                            <i class="bi bi-pencil-square me-1"></i> Edit
                                        </a><br>
                                        <?php if ($surat['status'] === 'disetujui'): ?>
                                            <span class="badge bg-success mb-1">Disetujui</span><br>
                                        <?php elseif ($surat['status'] === 'ditolak'): ?>
                                            <span class="badge bg-danger mb-1">Ditolak</span><br>
                                        <?php else: ?>
                                            <a href="<?= base_url('admin/surat-perizinan/setujui/' . $surat['id']); ?>" class="btn btn-sm btn-success rounded-pill mb-1">Setujui</a><br>
                                            <a href="<?= base_url('admin/surat-perizinan/tolak/' . $surat['id']); ?>" class="btn btn-sm btn-warning rounded-pill mb-1">Tolak</a><br>
                                        <?php endif; ?>
                                      <form action="<?= base_url('admin/surat-perizinan/hapus/' . $surat['id']); ?>" method="post" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus surat ini?');">
    <?= csrf_field(); ?>
    <button type="submit" class="btn btn-sm btn-danger rounded-pill mt-1">
        <i class="bi bi-trash-fill"></i> Hapus
    </button>
</form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox-fill fs-4"></i><br>Belum ada data surat perizinan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

        <!-- MODAL UBAH KEHADIRAN -->
        <div class="modal fade" id="ubahModal" tabindex="-1" aria-labelledby="modalUbahKehadiran" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content shadow">
                    <div class="modal-header">
                        <h5 class="modal-title font-weight-bold">✏️ Ubah Kehadiran</h5>
                        <button type="button" class="close" data-bs-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div id="modalFormUbahSiswa"></div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- SCRIPT UTAMA -->
<script>
    let lastIdKelas = null, lastKelas = null;

    function onDateChange() {
        if (lastIdKelas && lastKelas) getSiswa(lastIdKelas, lastKelas);
    }

    function getSiswa(idKelas, kelas) {
        const tanggal = $('#tanggal').val();
        const wrapper = $('#kontainer-siswa-kelas');
        const containerId = 'kontainer-' + idKelas;

        if (lastIdKelas === idKelas) {
            $('#' + containerId).remove(); lastIdKelas = null; lastKelas = null; return;
        }

        if (lastIdKelas !== null) $('#kontainer-' + lastIdKelas).remove();

        const card = $(`<div class="card shadow-sm mt-4" id="${containerId}"><div class="card-body"><h5 class="font-weight-bold mb-3">🧑‍🎓 Data Siswa - ${kelas}</h5><div class="text-center text-muted py-3">⏳ Memuat data siswa...</div></div></div>`);
        wrapper.append(card);

        $.post("<?= base_url('/admin/absen-siswa'); ?>", { id_kelas: idKelas, tanggal: tanggal }, function(response) {
            card.find('.card-body').html(response);
            $('html, body').animate({ scrollTop: card.offset().top }, 400);
        }).fail((_, __, error) => {
            card.find('.card-body').html(`<div class="p-3 text-danger">❌ Gagal memuat data siswa: ${error}</div>`);
        });

        lastIdKelas = idKelas;
        lastKelas = kelas;
    }

    function getDataKehadiran(idPresensi, idSiswa) {
        $.post("<?= base_url('/admin/absen-siswa/kehadiran'); ?>", {
            id_presensi: idPresensi,
            id_siswa: idSiswa
        }, function(response) {
            $('#modalFormUbahSiswa').html(response);
            $('#ubahModal').modal('show');
        });
    }

    function ubahKehadiran() {
        const form = $('#formUbah').serializeArray();
        form.push({ name: 'tanggal', value: $('#tanggal').val() });

        $.post("<?= base_url('/admin/absen-siswa/edit'); ?>", form, function(response) {
            if (response.status) {
                getSiswa(lastIdKelas, lastKelas);
                alert('Berhasil mengubah kehadiran: ' + response.nama_siswa);
            } else {
                alert('Gagal mengubah kehadiran: ' + response.nama_siswa);
            }
            $('#ubahModal').modal('hide');
        }).fail((_, __, error) => alert('Gagal mengubah kehadiran\n' + error));
    }

    function toggleSurat() {
        const section = document.getElementById("section-surat-perizinan");
        const button = document.getElementById("toggleSuratBtn");
        section.style.display === "none" ? (section.style.display = "block", button.innerHTML = '🔽 Sembunyikan Surat', section.scrollIntoView({ behavior: 'smooth' })) : (section.style.display = "none", button.innerHTML = '📄 Lihat Surat Perizinan');
    }

    function searchSuratTable() {
        const filter = document.getElementById("searchSurat").value.toLowerCase();
        document.querySelectorAll("#section-surat-perizinan tbody tr").forEach(tr => {
            let found = false;
            tr.querySelectorAll("td").forEach((cell, i) => {
                if (i < 6 && cell.textContent.toLowerCase().includes(filter)) found = true;
            });
            tr.style.display = found ? "" : "none";
        });
    }
</script>

<?= $this->endSection() ?>
