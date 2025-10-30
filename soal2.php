<?php
$mahasiswa = [
    ["Jaka", "22001", "Informatika"],
    ["Sinta", "22002", "Sistem Informasi"],
    ["Budi", "22003", "Teknik Komputer"],
];

$jumlah = count($mahasiswa);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Tabel Mahasiswa</title>
</head>
<body>
    <h2>Daftar Mahasiswa</h2>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr style="font-weight: bold; text-align: center;">
            <td>No</td>
            <td>Nama</td>
            <td>NIM</td>
            <td>Jurusan</td>
        </tr>

        <?php for ($i = 0; $i < $jumlah; $i++) : ?>
        <tr>
            <td><?php echo $i + 1; ?></td>
            <td><?php echo $mahasiswa[$i][0];  ?></td>
            <td><?php echo $mahasiswa[$i][1];  ?></td>
            <td><?php echo $mahasiswa[$i][2];  ?></td>
        </tr>
        <?php endfor; ?>
    </table>
</body>
</html>