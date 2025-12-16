<?php
require_once "Tiket.php";
$tiket = new Tiket();
$data = $tiket->getById($_GET['id']);

if(isset($_POST['update'])){
    $tiket->update($_GET['id'],$_POST['kode'],$_POST['nama'],
                   $_POST['jenis'],$_POST['harga'],$_POST['tanggal']);
    header("Location:index.php");
}
?>

<h2>Edit Tiket</h2>
<form method="post">
    Kode Tiket <input type="text" name="kode" value="<?= $data['kode_tiket'] ?>"><br>
    Nama Tempat <input type="text" name="nama" value="<?= $data['nama_tempat'] ?>"><br>
    Jenis Tiket <input type="text" name="jenis" value="<?= $data['jenis_tiket'] ?>"><br>
    Harga <input type="number" name="harga" value="<?= $data['harga'] ?>"><br>
    Tanggal <input type="date" name="tanggal" value="<?= $data['tanggal_kunjungan'] ?>"><br>
    <button name="update">Update</button>
</form>
