<?php
$gaji= 0;
$tunjangan = 0;
$total_seluruh = 0;
function gajikaryawan($gaji, $tunjangan){
    return $gaji + $tunjangan;
}
if($_SERVER["REQUEST_METHOD"] == "POST") {
   $total_gaji = $_POST['gaji'] ?? 0;
   $total_tunjangan = $_POST['tunjangan'] ?? 0;
    $total_seluruh = gajikaryawan($total_gaji, $total_tunjangan);
}

?>



<!doctype html>
<html lang="id">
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
                    <h5 class="mb-2" > gaji karyawan</h5>
                </div>
                <div class="card-body">
                    <div class="menu">Gaji karyawan = Gaji pokok + Tunjangan </div>
                </div>
                <form method="POST">
                    <div class="mb-3 mt-3">
                        <label for="">gaji</label>
                        <input type="number" class="form-control" name="gaji">
                    </div>
                      <div class="mb-3 mt-3">
                        <label for="">tunjangan</label>
                        <input type="number" class="form-control" name="tunjangan">
                    </div>
                   
                    
                    <button type="submit" class="btn btn-danger w-100">
                        hitung total
                    </button>
                    
                </form>
             
                <div class="alert alert-info mt-3">
                <?php if ($total_seluruh > 0): ?>
                    <strong>hasil gaji karyawan</strong>
                   <p>gajikaryawan: Rp <?php echo number_format($total_seluruh, 0, ',', '.'); ?></p>
                <?php endif; ?>
                </div>
               
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>