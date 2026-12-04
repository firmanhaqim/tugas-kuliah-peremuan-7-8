<?php
include "koneksi/koneksi.php";

$query = "SELECT * FROM matakuliah
          ORDER BY semester ASC, kode_mk ASC";

$result = mysqli_query($koneksi, $query);

$query_total = "SELECT SUM(sks) AS total_sks FROM matakuliah";
$hasil_total = mysqli_query($koneksi, $query_total);
$total = mysqli_fetch_assoc($hasil_total);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mata Kuliah</title>

    <style>
        body {
            font-family: Arial;
            margin: 30px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid #333;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #ddd;
        }

        h2 {
            text-align: center;
        }
    </style>
</head>

<body>

<h2>Daftar Mata Kuliah</h2>

<table>
    <tr>
        <th>No</th>
        <th>Kode MK</th>
        <th>Nama Mata Kuliah</th>
        <th>SKS</th>
        <th>Semester</th>
        <th>Jenis</th>
        <th>Dosen Pengampu</th>
    </tr>

    <?php
    $no = 1;

    while ($data = mysqli_fetch_assoc($result)) {
    ?>

    <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($data['kode_mk']); ?></td>
        <td><?= htmlspecialchars($data['nama_mk']); ?></td>
        <td><?= $data['sks']; ?></td>
        <td><?= $data['semester']; ?></td>
        <td><?= htmlspecialchars($data['jenis']); ?></td>
        <td><?= htmlspecialchars($data['dosen_pengampu']); ?></td>
    </tr>

    <?php } ?>

</table>

<h3>
    Total SKS Seluruh Mata Kuliah:
    <?= $total['total_sks']; ?> SKS
</h3>

</body>
</html>
