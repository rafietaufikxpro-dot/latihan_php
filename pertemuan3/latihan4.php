<?php
$total_seluruh = 0;
function ambilinput($name)
{
    $ambil_all =$_POST[$name];
    return $ambil_all;
    }
// olah nilai
function hitungnilai($nilai1,$nilai2,$nilai3){
    $nilaitotal= $nilai1 + $nilai2 + $nilai3;
    $rata_ratanilai=$nilaitotal / 3;
    return $rata_ratanilai; 

}
if($_SERVER["REQUEST_METHOD"] == "POST") {
  $nilaimtk = $_POST['nilai1'];
  $nilaibindo = $_POST['nilai2'];   
  $nilaiproduktif = $_POST['nilai3'];
  $hasilratarata = hitungnilai($nilaimtk,$nilaibindo,$nilaiproduktif);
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
                    <div class="menu">nilai rata rata siswa</div>
                </div>
                <form method="POST">
                    <div class="mb-3 mt-3">
                        <label for="">nilai mtk</label>
                        <input type="number" class="form-control" name="nilai1">
                    </div>
                    <div class="mb-3 mt-3">
                        <label for="">nilai b indo</label>
                        <input type="number" class="form-control" name="nilai2">
                    </div>
                    <div class="mb-3 mt-3">
                        <label for="">nilai produktif</label>
                        <input type="number" class="form-control" name="nilai3">
                    </div>
                    <button type="submit" class="btn btn-danger w-100">
                        hitung total
                    </button>
                    
                </form>
                <div class="alert alert-success mt-4 fw-bold">
                    <?php 
                    if(isset($hasilratarata)){
                        echo "nilai rata rata siswa adalah : " . $hasilratarata;
                    }
                    ?>
                    </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>