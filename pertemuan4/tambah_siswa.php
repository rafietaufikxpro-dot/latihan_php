<?php
include 'config.php';



?>

<!DOCTYPE html>
<html lang="id">


<head>
    <meta charset="UTF-8">
    <title>calon tambah siswa form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>


<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="card shadow">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-2">siswa</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3 mt-3">
                                <label for="">input nama</label>
                                <input type="text" class="form-control" name="nama">
                            </div>
                            <div class="mb-3 mt-3">
                                <label for="">input kelas</label>
                                <input type="text" class="form-control" name="kelas">
                            </div><div class="mb-3 mt-3">
                                <label for="">input jurusan</label>
                                <input type="text" class="form-control" name="jurusan">
                            </div><div class="mb-3 mt-3">
                                <label for="">input alamat</label>
                                <input type="text" class="form-control" name="nama">
                            </div>


                            <button class="btn btn-danger w-100">
                              submit
                            </button>
                        </form>
                    </div>


                </div>
            </div>
        </div>
    </div>
</body>


</html>

