<?php
$total_seluruh = 0;
$hasil_nilai = "";
$nilai_input = "";

// function untuk ambil input
function ambilinput($key){
    return isset($_POST[$key]) ? $_POST[$key] : "";
}

// olah nilai
function hitungnilai($nilai){
    if ($nilai >= 75) {
        return "Lulus";
    } else {
        return "Tidak Lulus";
    }
}
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $nilai_input = ambilinput('nilai');
    if ($nilai_input !== "") {
        $hasil_nilai = hitungnilai($nilai_input);
        $total_seluruh = 1;
    }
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
                    <div class="menu">nilai > 75 LUlus <br>nilai < 75 tidak lulus</div>
                </div>
                <form method="POST">
                    <div class="mb-3 mt-3">
                        <label for="">nilai</label>
                        <input type="number" class="form-control" name="nilai">
                    </div>
                    
                    <button type="submit" class="btn btn-danger w-100">
                        hitung total
                    </button>
                    
                </form>
                <?php
                if ($total_seluruh !== 0):
                ?>
                <div class="card-footer">
                    <h5>selamat</h5>
                   <p>hasil nilai: <?= $nilai_input; ?> = <?= $hasil_nilai; ?>
                </p>
                </div>
                <?php endif; ?>
                
                
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>