<?php

$tes1 = null;
$tes2= null;
$tes3 = null;
$tes4 = null;
$tes5 = null;
$tes6 = null;
$hasilnama = null;
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hasilnama = $_POST ['hasil_nama'];
     $gambar1 = $_POST ['gambar1'];
     $gambar2 = $_POST ['gambar2'];
     $gambar3 = $_POST ['gambar3'];
     $gambar4 = $_POST ['gambar4'];
     $gambar5 = $_POST ['gambar5'];
     $gambar6 = $_POST ['gambar6'];

     if ($gambar1 == 8) {
          $tes1 = "lulus";
     } else {
          $tes1 = "terindikasi";
     }
     if ($gambar2 == 6) {
          $tes2 = "lulus";
     } else {
          $tes2 = "terindikasi";
     }
     if ($gambar3 == 4) {
          $tes3 = "lulus";
     } else {
          $tes3 = "terindikasi";
     }
     if ($gambar4 == 3) {
          $tes4 = "lulus";
     } else {
          $tes4 = "terindikasi";
     }
     if ($gambar5 == 9) {
          $tes5 = "lulus";
     } else {
          $tes5 = "terindikasi";
     }
     if ($gambar6 == 6) {
          $tes6 = "lulus";
     } else {
          $tes6 = "terindikasi";
     }
}
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Penjumlahan PHP</title>
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow" style="width: 90%;">
        <div class="card-body">
            <h5 class="card-title">test buta warna</h5>
            <form method="POST">
                <div class="mb-3">
                    <input class="form-control" type="text" name="hasil_nama" placeholder="masukan nama anda">
                </div>

                <div class="row g-3">
                    <!-- gambar 1 -->
                    <div class="col-md-6">
                        <div class="card">
                            <p class="text-center mt-2">gambar 1</p>
                            <img src="asset/download.png" class="card-img-top " alt="...">
                            <div class="card-body">
                                <input class="form-control" type="number" name="gambar1" placeholder="masukan jawaban anda">
                            </div>
                        </div>
                    </div>

                    <!-- gambar 2 -->
                    <div class="col-md-6">
                        <div class="card">
                            <p class="text-center mt-2">gambar 2</p>
                            <img src="asset/download (2).png" class="card-img-top" alt="...">
                            <div class="card-body">
                                <input class="form-control" type="number" name="gambar2" placeholder="masukan jawaban anda">
                            </div>
                        </div>
                    </div>

                    <!-- gambar 3 -->
                    <div class="col-md-6">
                        <div class="card">
                            <p class="text-center mt-2">gambar 3</p>
                            <img src="asset/download (3).png" class="card-img-top" alt="...">
                            <div class="card-body">
                                <input class="form-control" type="number" name="gambar3" placeholder="masukan jawaban anda">
                            </div>
                        </div>
                    </div>

                    <!-- gambar 4 -->
                    <div class="col-md-6">
                        <div class="card">
                            <p class="text-center mt-2">gambar 4</p>
                            <img src="asset/download (1).png" class="card-img-top" alt="...">
                            <div class="card-body">
                                <input class="form-control" type="number" name="gambar4" placeholder="masukan jawaban anda">
                            </div>
                        </div>
                    </div>

                    <!-- gambar 5 -->
                    <div class="col-md-6">
                        <div class="card">
                            <p class="text-center mt-2">gambar 5</p>
                            <img src="asset/download (4).png" class="card-img-top" alt="...">
                            <div class="card-body">
                                <input class="form-control" type="number" name="gambar5" placeholder="masukan jawaban anda">
                            </div>
                        </div>
                    </div>

                    <!-- gambar 6 -->
                    <div class="col-md-6">
                        <div class="card">
                            <p class="text-center mt-2">gambar 6</p>
                            <img src="asset/download (2).png" class="card-img-top" alt="...">
                            <div class="card-body">
                                <input class="form-control" type="number" name="gambar6" placeholder="masukan jawaban anda">
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 mt-3">selesai</button>

    <!-- nama siswa -->
    <?php if ($hasilnama !== null): ?>
    <p><strong>nama:</strong> <?= htmlspecialchars($hasilnama) ?></p>
    <?php endif; ?>
          
            
            <!-- tes1 -->
             <?php
          if ($tes1!== null):  ?>
          <div class="mt-4 alert alert-success ">
            tes1: <?php echo $tes1 ?>
          </div> 
            <?php endif; ?>
            <!-- tes2 -->
              <?php
          if ($tes2!== null):  ?>
          <div class="mt-4 alert alert-success ">
            tes2: <?php echo $tes2 ?>
          </div> 
            <?php endif; ?>
            <!-- tes3 -->
              <?php
          if ($tes3!== null):  ?>
          <div class="mt-4 alert alert-success ">
            tes3: <?php echo $tes3 ?>
          </div> 
            <?php endif; ?>
            <!-- tes4 -->
              <?php
          if ($tes4!== null):  ?>
          <div class="mt-4 alert alert-success ">
            tes4: <?php echo $tes4 ?>
          </div> 
            <?php endif; ?>
            <!-- tes5 -->
              <?php
          if ($tes5!== null):  ?>
          <div class="mt-4 alert alert-success ">
            tes5: <?php echo $tes5 ?>
          </div> 
            <?php endif; ?>
            <!-- tes6 -->
              <?php
          if ($tes6!== null):  ?>
          <div class="mt-4 alert alert-success ">
            tes6: <?php echo $tes6 ?>
          </div> 
            <?php endif; ?>
                
            </form>
        </div>
    </div>
</body>
</html>
