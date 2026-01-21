<?php
$total_seluruh = 0;
function ambilinput($name)
{
    $ambil_all =$_POST[$name];
    return $ambil_all;
}
// olah nilai
function hitungnilai($total_belanja){
    if ($total_belanja >= 200000) {
        return $total_belanja * 0.2;
    } elseif ($total_belanja >= 100000) {
        return $total_belanja * 0.1;
    } else {
        return $total_belanja;
    }
}
if($_SERVER["REQUEST_METHOD"] == "POST") {
   $hasil_nilai = $_POST['total_belanja'] ?? 0;
   $total_seluruh = $hasil_nilai - hitungnilai($hasil_nilai);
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
                    <div class="menu">total Rp200.000 >= diskon 20% <br>total Rp100.000 >= diskon 10% <br>total Rp100.000 < tidak ada diskon</div>
                </div>
                <form method="POST">
                    <div class="mb-3 mt-3">
                        <label for="">total belanja</label>
                        <input type="number" class="form-control" name="total_belanja">
                    </div>
                    
                    <button type="submit" class="btn btn-danger w-100">
                        hitung total
                    </button>
                    
                </form>
                <?php
                if ($total_seluruh !== 0):
                ?>
                <div class="card-footer">
                   <p>diskon:  <?= $total_seluruh   ?></p>
                </div>
                <?php endif; ?>
                
                
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>