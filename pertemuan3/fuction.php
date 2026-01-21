<?php
$total_seluruh = 0;
function ambilinput($name)
{
    $ambil_all =$_POST[$name];
    return $ambil_all;
}
// olah data

function hitungtotal($jumlah, $harga){
    $total = $jumlah * $harga;
    return $total;
}
if($_SERVER["REQUEST_METHOD"] == "POST") {
   $total_nasi_goreng = hitungtotal(ambilinput('nasi_goreng'), 12000);
    $total_mie_goreng = hitungtotal(ambilinput('mie_goreng'), 10000);
    $total_es_jeruk = hitungtotal(ambilinput('es_jeruk'), 5000);

    $total_seluruh = $total_nasi_goreng + $total_mie_goreng;
}

?>



<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
   <div class="container mt-5 ">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-danger text-white py-3">
                    <h5 class="mb-2" >kantin sekolah tanpa funtion</h5>
                </div>
                <div class="card-body">
                    <div class="menu">nasi goreng | Rp 12.000 <br>mie goreng |Rp 10.000</div>
                </div>
                <form method="POST">
                    <div class="mb-3 mt-3">
                        <label for="">nasi goreng</label>
                        <input type="number" class="form-control" name="nasi_goreng">
                    </div>
                      <div class="mb-3 mt-3">
                        <label for="">mie goreng</label>
                        <input type="number" class="form-control" name="mie_goreng">
                    </div>
                     <div class="mb-3 mt-3">
                        <label for="">es jeruk</label>
                        <input type="number" class="form-control" name="es_jeruk">
                    </div>
                    
                    <button type="submit" class="btn btn-danger w-100">
                        hitung total
                    </button>
                    
                </form>
                <?php
                if ($total_seluruh !== 0):
                ?>
                <div class="card-footer">
                   <p>total nasi goreng:  <?php  ambilinput('nasi_goreng'); ?> x Rp12000 = Rp. <?= number_format($total_nasi_goreng,0,',','.'); ?>
                </p>
                

                  <p>total mie goreng:  <?php  ambilinput('mie_goreng'); ?> x Rp10000 = Rp. <?= number_format($total_mie_goreng,0,',','.'); ?>
                </p>
                <p>total es jeruk:  <?php  ambilinput('es_jeruk'); ?> x Rp5000 = Rp. <?= number_format($total_es_jeruk,0,',','.'); ?>
                   <p>total seluruh: Rp <?php  number_format($total_seluruh, 0, ',', '.'); ?></p>
                </div>
                <?php endif; ?>
                
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>