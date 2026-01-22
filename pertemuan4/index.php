<?php
include 'config.php';



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>data siswa</title>
</head>
<body>
    <h2>data siswa</h2>
    <button><a href="tambah_siswa.php">Tambah Siswa</a></button>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>no</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Jurusan</th>
            <th>umur</th>
        </tr>
        <?php
        $no = 1;
        $data = mysqli_query($koneksi, "SELECT * FROM siswa");
        foreach($data as $row): ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $row['nama']; ?></td>
        <td><?php echo $row['kelas']; ?></td>
        <td><?php echo $row['jurusan']; ?></td>
        <td><?php echo $row['umur']; ?></td>
    </tr>

        <?php endforeach;?>
    </table>
</body>
</html>