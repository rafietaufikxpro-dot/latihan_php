<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calon Ketua</title>
</head>
<body>
    <h2>calon ketua</h2>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>no</th>
            <th>nama calon</th>
            <th>visi</th>
            <th>misi</th>
             <th>foto</th>
        </tr>
        <?php
        include 'config.php';
        $no = 1;
        $data = mysqli_query($koneksi, "SELECT * FROM calon_ketua");
        foreach($data as $row): ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $row['nama_calon']; ?></td>
        <td><?php echo $row['visi']; ?></td>
        <td><?php echo $row['misi']; ?></td>
        <td><?php echo $row['foto']; ?></td>
    </tr>
        <?php endforeach;?>
</body>
</html>