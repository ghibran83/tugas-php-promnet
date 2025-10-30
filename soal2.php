<?php
    $mahasiswa = [
        ["Jaka", "22001", "Informatika"],
        ["Sinta", "22002", "Sistem Informasi"],
        ["Budi", "22003", "Teknik Komputer"],
    ];

    $nomor= 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Mahasiswa</title>
</head>
<body>
    <table style border="1" cellpadding="5" cellspacing="0">
        <tr style = "font-weight: bold; text-align: center;">
            <td>No</td>
            <td>Nama</td>
            <td>NIM</td>
            <td>Jurusan</td>
        </tr>

        <?php foreach ($mahasiswa as $mhs) : ?> 
        <tr>
            <td><?= $nomor ?></td>
            <td><?= $mhs[0] ?></td>
            <td><?= $mhs[1] ?></td>
            <td><?= $mhs[2] ?></td>
        </tr>
        <?php $nomor++ ?>
        <?php endforeach; ?>        
    </table>
</body>
</html>