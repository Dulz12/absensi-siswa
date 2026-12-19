<!DOCTYPE html>
<html lang="id">
<head>
   <meta charset="UTF-8">
   <title>Rekap Absen <?= $grup ?></title>
   <style>
      body {
         
         font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
         margin: 40px;
         background: linear-gradient(to right, #eef2f3, #f9f9f9);
         color: #333;
      }

      h1 {
         text-align: center;
         font-size: 32px;
         color: #34495e;
         margin-bottom: 40px;
         border-bottom: 3px solid #2980b9;
         display: inline-block;
         padding-bottom: 10px;
      }

      .table-container {
         max-width: 100%;
         overflow-x: auto;
         background-color: #fff;
         padding: 20px;
         border-radius: 12px;
         box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
      }

      table {
         width: 100%;
         border-collapse: collapse;
         min-width: 800px;
      }

      th, td {
         border: 1px solid #e1e1e1;
         padding: 14px 18px;
         text-align: left;
         font-size: 14px;
      }

      th {
         background: #2980b9;
         color: #fff;
         text-transform: uppercase;
         letter-spacing: 0.6px;
      }

      tr:nth-child(even) {
         background-color: #f4f8fb;
      }

      tr:hover {
         background-color: #dff3ff;
         transition: all 0.3s ease-in-out;
      }

      .signature {
         text-align: right;
         margin-top: 100px;
         font-size: 14px;
         line-height: 1.8;
      }

      .signature p {
         margin: 0 0 10px 0;
      }

      .signature-name {
         margin-top: 80px;
         font-weight: bold;
         font-size: 16px;
         text-decoration: underline;
         color: #2c3e50;
      }

      .signature-nip {
         font-size: 13px;
         color: #555;
      }

      @media (max-width: 768px) {
         h1 {
            font-size: 24px;
         }

         table, th, td {
            font-size: 12px;
         }
      }
   </style>
</head>
<body>

   <h1>Rekapitulasi: <?= $grup ?></h1>

   <div class="table-container">
      <?= $this->renderSection('content') ?>
   </div>

  <?php
    // 1. Muat model yang menangani tabel 'users' Anda
    // Biasanya UserModel dari Myth\Auth atau PetugasModel yang sudah Anda buat.
    use App\Models\PetugasModel; 
    $userModel = new PetugasModel();

    // 2. Cari user dengan peran 'Kepala Sekolah' (role ID = 3)
    // Metode 'where()->first()' akan mengambil satu baris data yang cocok.
    $kepalaSekolah = $userModel->where('is_superadmin', 3)->first();

    // 3. Siapkan variabel untuk nama dan NIP
    $namaKepalaSekolah = "Nama Kepala Sekolah Belum Diatur";
    

    // 4. Cek apakah data kepala sekolah ditemukan
    if ($kepalaSekolah) {
        // Jika ditemukan, gunakan namanya. 
        // Sesuaikan 'username' jika nama lengkap ada di kolom lain.
        $namaKepalaSekolah = $kepalaSekolah['username']; 
        
        // Untuk NIP, jika Anda menyimpannya di tabel lain, Anda perlu query tambahan.
        // Jika tidak, Anda bisa isi manual di sini.
        // Contoh: $nipKepalaSekolah = "NIP. 197201012005011001";
    }
?>

<div class="signature">
    <p>Sumedang, <?= date('d F Y', time()) ?></p>
    <p><strong>Kepala Sekolah</strong></p>

    <p style="height: 80px;"></p>

    <p class="signature-name"><?= esc($namaKepalaSekolah) ?></p>
    
</div>

</body>
</html>
