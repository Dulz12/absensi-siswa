<!DOCTYPE html>
<html lang="en">

<?= $this->include('templates/head') ?>
   <!-- jQuery dan Bootstrap Bundle (JS + Popper) -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<body>
   <div class="wrapper ">
      <?= $this->include('templates/sidebar') ?>
      <div class="main-panel">

  
   
         <?= $this->include('templates/navbar') ?>

         <?= $this->renderSection('content') ?>

         

         <?= $this->include('templates/footer') ?>

         

         <!-- komentar jika tidak dipakai -->
         <?php
         // echo $this->include('templates/fixed_plugin') 
         ?>

      </div>
   </div>
  

</body>

</html>