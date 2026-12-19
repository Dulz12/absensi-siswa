<?php
$context = $ctx ?? 'dashboard';
switch ($context) {
   case 'absen-siswa':
   case 'siswa':
      $sidebarColor = 'purple';
      break;

   case 'qr':
      $sidebarColor = 'danger';
      break;

   default:
      $sidebarColor = 'azure';
      break;
}



?>
<div class="sidebar" data-color="<?= $sidebarColor; ?>" data-background-color="black" data-image="<?= base_url('public/assets/img/sidebar/sidebar-4.jpg'); ?>">
   <!--
        Tip 1: You can change the color of the sidebar using: data-color="purple | azure | green | orange | danger"

        Tip 2: you can also add an image using data-image tag
    -->
   <div class="logo">
      <a class="simple-text logo-normal">
         <b>SMK PERKASA 2<br>CIMANGGUNG</b>
      </a>
   </div>
   <div class="sidebar-wrapper">
      <ul class="nav">
      <?php if(in_array(user()->toArray()['is_superadmin'], [1, 2, 3])) { ?>
         <li class="nav-item ">
            <a class="nav-link" href="<?= base_url('admin/dashboard'); ?>">
               <i class="material-icons">dashboard</i>
               <p>Dashboard</p>
            </a>
         </li>
         <?php }  ?>

          <?php if(in_array(user()->toArray()['is_superadmin'], [1, 2,])) { ?>
         <li class="nav-item ">
            <a class="nav-link" href="<?= base_url('admin/siswa'); ?>">
               <i class="material-icons">person</i>
               <p>Data Siswa</p>
            </a>
         </li>
         <?php }  ?>
         
         <?php if(user()->toArray() ['is_superadmin'] == 1  ) { ?>
               <li class="nav-item ">
                        <a class="nav-link" href="<?= base_url('admin/petugas'); ?>">
                           <i class="material-icons">computer</i>
                           <p>Data Petugas</p>
                        </a>
                  </li>
        <?php }  ?>
         
        <?php if(user()->toArray()['is_superadmin'] == 1  ) { ?>
         <li class="nav-item ">
            <a class="nav-link" href="<?= base_url('admin/generate'); ?>">
               <i class="material-icons">qr_code</i>
               <p>Generate QR Code</p>
            </a>
         </li>
         <?php }  ?>

         <?php if(in_array(user()->toArray()['is_superadmin'], [1, 2,])) { ?>
         <li class="nav-item ">
            <a class="nav-link" href="<?= base_url('admin/absen-siswa'); ?>">
               <i class="material-icons">checklist</i>
               <p>Presensi Siswa</p>
            </a>
         </li>
         <?php }  ?>

         <?php if(in_array(user()->toArray()['is_superadmin'], [1])) { ?>
          <li class="nav-item <?= $context == 'list-kelas' ? 'active' : ''; ?>">
      <a class="nav-link" href="<?= base_url('admin/list-kelas'); ?>">
         <i class="material-icons">class</i>
         <p>List Kelas</p>
      </a>
      </li>
      <?php } ?>
         
         
        <?php if(in_array(user()->toArray()['is_superadmin'], [1, 2, 3, 4])) { ?>
         <li class="nav-item ">
            <a class="nav-link" href="<?= base_url('admin/laporan'); ?>">
               <i class="material-icons">print</i>
               <p>Laporan</p>
            </a>
         </li>
         <?php }  ?>
         
   

   <?php if(in_array(user()->toArray()['is_superadmin'], [ 4,])) { ?>
               <li class="nav-item ">
   <a class="nav-link" href="<?= base_url('admin/surat-perizinan/tambah'); ?>">
      <i class="material-icons">mail_outline</i>
      <p>Surat Perizinan</p>
   </a>
</li>
<?php } ?>

       
        
         
         <!-- <li class="nav-item active-pro mb-3">
            <a class="nav-link" href="./upgrade.html">
               <i class="material-icons">unarchive</i>
               <p>Bottom sidebar</p>
            </a>
         </li> -->
      </ul>
   </div>
</div>