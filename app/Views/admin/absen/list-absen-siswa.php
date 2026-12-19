<!-- Tambahkan di bagian <head> layout utama -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="card-body">
    <div class="row">
        <div class="col-auto me-auto">
            <div class="pt-3 ps-3">
                <h4><strong>list data Siswa</strong></h4>
                <p>data siswa muncul di sini</p>
            </div>
        </div>
        <div class="col">
            <a href="#" class="btn btn-primary ps-3 me-3 mt-3" onclick="kelas = onDateChange()" data-toggle="tab">
                <i class="fas fa-sync-alt me-2"></i> Refresh
            </a>
        </div>
        <div class="col-auto">
            <div class="px-4">
                <h3 class="text-end">
                    <strong class="text-primary"><?= $kelas; ?></strong>
                </h3>
            </div>
        </div>
    </div>

    <div id="dataSiswa" class="card-body table-responsive pb-5">
        <?php if (!empty($data)) : ?>
            <table class="table table-hover">
                <thead class="text-primary">
                    <tr>
                        <th>No.</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kehadiran</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php foreach ($data as $value) : ?>
                        <?php
                        $lewat = $lewat ?? false; // default jika belum diset
                        $idKehadiran = intval($value['id_kehadiran'] ?? ($lewat ? 5 : 4));
                        $kehadiran = kehadiran($idKehadiran);
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $value['nis']; ?></td>
                            <td><strong><?= $value['nama_siswa']; ?></strong></td>
                            <td>
                                <p class="p-2 w-100 btn btn-<?= $kehadiran['color']; ?> text-center">
                                    <strong><?= $kehadiran['text']; ?></strong>
                                </p>
                            </td>
                            <td><strong><?= $value['jam_masuk'] ?? '-'; ?></strong></td>
                            <td><strong><?= $value['jam_keluar'] ?? '-'; ?></strong></td>
                            <td><?= $value['keterangan'] ?? '-'; ?></td>
                            <td>
                                <?php if (!$lewat) : ?>
                                    <button 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#ubahModal" 
                                        onclick="getDataKehadiran(<?= $value['id_presensi'] ?? -1; ?>, <?= $value['id_siswa']; ?>)" 
                                        class="btn btn-info p-2 mb-1"
                                        id="<?= $value['nis']; ?>"
                                    >
                                        <i class="fas fa-edit"></i> Edit
                                    </button>

                                   <?php
// Tombol akan muncul untuk status Hadir, Sakit, Izin, dan Tanpa Keterangan
if (in_array($idKehadiran, [ 2, 3, 4]) && !empty($value['no_hp'])) :
    $kelas = $value['kelas'] ?? '-';
    $jurusan = $value['jurusan'] ?? '-';
    $statusKehadiran = kehadiran($idKehadiran)['text'];

    $pesan = "Assalamualaikum warahmatullahi wabarakatuh,\n\n"
        . "Kami informasikan bahwa putra/putri Bapak/Ibu, *{$value['nama_siswa']}* (NIS: {$value['nis']}),\n"
        . "dari kelas *{$kelas}* jurusan *{$jurusan}* pada hari ini tercatat *{$statusKehadiran}*.\n\n"
        . "Terima kasih atas perhatian dan kerja samanya.\n\n"
        . "Wassalamualaikum warahmatullahi wabarakatuh.";

    $linkWa = "https://wa.me/" . preg_replace('/[^0-9]/', '', $value['no_hp']) . "?text=" . urlencode($pesan);
?>
    <a href="<?= $linkWa; ?>" target="_blank" class="btn btn-success p-2" title="Hubungi via WhatsApp">
        <i class="fab fa-whatsapp"></i> Notifikasi
    </a>
<?php endif; ?>

                                <?php else : ?>
                                    <button class="btn btn-secondary p-2" disabled>Tidak tersedia</button>
                                <?php endif; ?>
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
</div>

<?php
function kehadiran($kehadiran): array
{
    $map = [
        1 => ['text' => 'Hadir', 'color' => 'success'],
        2 => ['text' => 'Sakit', 'color' => 'warning'],
        3 => ['text' => 'Izin', 'color' => 'info'],
        4 => ['text' => 'Tanpa keterangan', 'color' => 'danger'],
        5 => ['text' => 'Belum tersedia', 'color' => 'secondary']
    ];
    return $map[$kehadiran] ?? ['text' => 'Tidak diketahui', 'color' => 'dark'];
}
?>
