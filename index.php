<?php
require_once "Tiket.php";
$tiket = new Tiket();
$data = $tiket->tampil();
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Tiket Wisata</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Data Tiket Wisata</h2>
<a href="tambah.php" class="btn">+ Tambah Tiket</a>

<table>
<tr>
    <th>No</th>
    <th>Kode</th>
    <th>Tempat</th>
    <th>Jenis</th>
    <th>Harga</th>
    <th>Tanggal</th>
    <th>Aksi</th>
</tr>

<?php $no=1; foreach($data as $d): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['kode_tiket'] ?></td>
    <td><?= $d['nama_tempat'] ?></td>
    <td><?= $d['jenis_tiket'] ?></td>
    <td><?= $d['harga'] ?></td>
    <td><?= $d['tanggal_kunjungan'] ?></td>
    <td>
        <a href="edit.php?id=<?= $d['id'] ?>">Edit</a> |
        <a href="hapus.php?id=<?= $d['id'] ?>" 
           onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
    </td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>
