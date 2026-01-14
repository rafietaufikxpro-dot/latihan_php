<!-- php -->
 <?php
 $hasil = null;
 $angka1 = '';
 $angka2 = '';
 //mengecek apakah form telah disubmit
 //jika bermetode post maka ambil data
    // kode php disini
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ambil data angka data dan angka form
    $angka1 = $_POST['angka1'];
    $angka2 = $_POST['angka2'];
    $konversi_tinggi = $angka1 / 100;
    $hasil_imt = $angka2 / ($konversi_tinggi * $konversi_tinggi);
    // tampilkan hasil
    $hasil = $hasil_imt;
    if ($hasil <= 18.5) {
        $hasil = "Berat Badan Kurang";
    } elseif ($hasil >= 18.5 && $hasil <= 24.9) {
        $hasil = "Berat Badan Normal";
    } elseif ($hasil >= 25 && $hasil <= 29.9) {
        $hasil = "Berat Badan Berlebih";
    } else {
        $hasil = "Obesitas";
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
  <body class="">
    <div class="container bg-light min-vh-100 d-flex justify-content-center align-items-center">
        <div class="kalkulator  text-center p-5 mt-5 rounded-3 card shadow w-50">
            <h2>Kalkulator</h2>
            <form method="POST">
                <div>
                    <input type="number" name="angka1" id="angka1" class="form-control mb-3" placeholder="Masukkan tinggi badan (cm)" value="<?php echo $angka1 ?>">
                </div>
                <div>
                    <input type="number" name="angka2" id="angka2" class="form-control mb-3" placeholder="Masukkan berat badan (kg)" value="<?php echo $angka2 ?>">
                </div>
                 

                <button type="submit" class="btn btn-primary w-100">Hitung</button>

               
            </form>
          <?php
          if ($hasil !== null):  ?>
          <div class="mt-4 alert alert-success ">
            Hasil: <?php echo $hasil ?>
          </div> 
            <?php endif; ?>
        
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>         