<?= $this->extend('templates/laporan') ?>

<?= $this->section('content') ?>

<style>
    /* ... Style Anda tetap sama, tidak perlu diubah ... */
    body {
        font-family: Arial, sans-serif;
        font-size: 13px;
        color: #000;
    }
    .header {
        text-align: center;
        margin-bottom: 20px;
    }
    .header img {
        width: 90px;
        display: block;
        margin: 0 auto 10px auto;
    }
    .header h2, .header h4 {
        margin: 2px 0;
    }
    .info-bar {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        font-size: 13px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }
    th, td {
        border: 1px solid #000;
        padding: 6px;
        text-align: center;
        font-size: 12px;
        color: #000;
    }
    th {
        background-color: rgb(255, 225, 0);
    }
    tfoot th {
        background-color: #f2f2f2;
    }
    .text-left {
        text-align: left;
    }
    .summary-table {
        margin-top: 20px;
        width: 300px;
    }
    .summary-table td {
        border: none;
        padding: 4px 8px;
        font-size: 13px;
    }
    .attendance-cell-h { background-color: #c8e6c9; } /* Hadir */
    .attendance-cell-s { background-color: #fff9c4; } /* Sakit */
    .attendance-cell-i { background-color: #ffe0b2; } /* Izin */
    .attendance-cell-a { background-color: #ffcdd2; } /* Alpha */
</style>

<div class="header">
    <img src="<?= base_url('public/assets/img/logo_sekolah.png'); ?>" alt="Logo Sekolah">
    <h2>DAFTAR HADIR SISWA</h2>
    <h4>SMK PERKASA 2 Cimanggung</h4>
    <?php $tahun_akhir = $tahun_awal + 1; ?>
    <h4>TAHUN PELAJARAN <?= $tahun_awal ?>/<?= $tahun_akhir ?></h4>
</div>

<div class="info-bar">
    <span><strong>Bulan:</strong> <?= $bulan; ?></span>
    <span><strong>Kelas:</strong> <?= "{$kelas['kelas']} {$kelas['jurusan']}"; ?></span>
</div>

<table>
    <thead>
        <tr>
            <th rowspan="3">No</th>
            <th rowspan="3" class="text-left">Nama Siswa</th>
            <th colspan="4">Rekapitulasi</th>
            <th colspan="<?= count($tanggal); ?>">Hari / Tanggal</th>
        </tr>
        <tr>
            <th rowspan="2">H</th>
            <th rowspan="2">S</th>
            <th rowspan="2">I</th>
            <th rowspan="2">A</th>
            <?php foreach ($tanggal as $value) : ?>
                <th><?= $value->format('D'); ?></th>
            <?php endforeach; ?>
        </tr>
        <tr>
            <?php foreach ($tanggal as $value) : ?>
                <th><?= $value->format('d'); ?></th>
            <?php endforeach; ?>
        </tr>
    </thead>
    <tbody>
        <?php
        $dataAbsensi = [];
        foreach ($listAbsen as $absen) {
            $dataAbsensi[$absen['id_siswa']][$absen['tanggal']] = $absen['id_kehadiran'];
        }

        $totalHadirKeseluruhan = 0;
        $totalSakitKeseluruhan = 0;
        $totalIzinKeseluruhan = 0;
        $totalAlphaKeseluruhan = 0;
        $totalHadirPerTanggal = array_fill_keys(array_map(fn($t) => $t->format('Y-m-d'), $tanggal), 0);
        
        $hariIni = new DateTime('now', new DateTimeZone('Asia/Jakarta'));
        ?>

        <?php foreach ($listSiswa as $index => $siswa) : ?>
            <?php
            $rekapSiswa = ['H' => 0, 'S' => 0, 'I' => 0, 'A' => 0];
            $htmlSelHarian = '';
            ?>
            
            <tr>
                <td><?= $index + 1; ?></td>
                <td class="text-left"><?= $siswa['nama_siswa']; ?></td>

                <?php
                foreach ($tanggal as $tgl) {
                    $tanggalFormatted = $tgl->format('Y-m-d');
                    $id_siswa = $siswa['id_siswa'];
                    $idKehadiran = null;

                    // =================================================================
                    // [PERUBAHAN UTAMA ADA DI SINI]
                    // =================================================================
                    if (isset($dataAbsensi[$id_siswa][$tanggalFormatted])) {
                        // 1. Jika ada data absen, gunakan data tersebut.
                        $idKehadiran = $dataAbsensi[$id_siswa][$tanggalFormatted];
                    } else {
                        // 2. Jika tidak ada data, cek apakah tanggalnya sudah atau telah lewat.
                        if ($tgl <= $hariIni) {
                            // Jika tanggal adalah hari ini atau sebelumnya, anggap Alpha.
                            $idKehadiran = 4; // 4 = Alpha
                        } else {
                            // Jika tanggal adalah hari esok atau setelahnya, kosongkan.
                            $idKehadiran = 5; // 5 = Sel Kosong
                        }
                    }
                    
                    switch ($idKehadiran) {
                        case 1: $rekapSiswa['H']++; $totalHadirPerTanggal[$tanggalFormatted]++; break;
                        case 2: $rekapSiswa['S']++; break;
                        case 3: $rekapSiswa['I']++; break;
                        case 4: $rekapSiswa['A']++; break;
                    }
                    
                    $htmlSelHarian .= kehadiran($idKehadiran);
                }
                
                $totalHadirKeseluruhan += $rekapSiswa['H'];
                $totalSakitKeseluruhan += $rekapSiswa['S'];
                $totalIzinKeseluruhan += $rekapSiswa['I'];
                $totalAlphaKeseluruhan += $rekapSiswa['A'];
                ?>

                <td><?= $rekapSiswa['H']; ?></td>
                <td><?= $rekapSiswa['S']; ?></td>
                <td><?= $rekapSiswa['I']; ?></td>
                <td><?= $rekapSiswa['A']; ?></td>

                <?= $htmlSelHarian; ?>
            </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr>
            <th colspan="2" class="text-left">Total Kehadiran</th>
            <th><?= $totalHadirKeseluruhan; ?></th>
            <th><?= $totalSakitKeseluruhan; ?></th>
            <th><?= $totalIzinKeseluruhan; ?></th>
            <th><?= $totalAlphaKeseluruhan; ?></th>
            
            <?php foreach ($totalHadirPerTanggal as $total) : ?>
                <th><?= $total; ?></th>
            <?php endforeach; ?>
        </tr>
    </tfoot>
</table>

<table class="summary-table">
    <tr>
        <td>Jumlah Siswa</td>
        <td>: <?= count($listSiswa); ?></td>
    </tr>
    <tr>
        <td>Laki-laki</td>
        <td>: <?= $jumlahSiswa['laki']; ?></td>
    </tr>
    <tr>
        <td>Perempuan</td>
        <td>: <?= $jumlahSiswa['perempuan']; ?></td>
    </tr>
</table>

<?php
function kehadiran($id_kehadiran)
{
    switch ($id_kehadiran) {
        case 1:
            return "<td class='attendance-cell-h'>H</td>";
        case 2:
            return "<td class='attendance-cell-s'>S</td>";
        case 3:
            return "<td class='attendance-cell-i'>I</td>";
        case 4:
            return "<td class='attendance-cell-a'>A</td>";
        case 5:
        default:
            return "<td></td>"; 
    }
}
?>

<?= $this->endSection() ?>