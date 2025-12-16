<?php
require_once "Tiket.php";
$tiket = new Tiket();

if(isset($_POST['simpan'])){
    $tiket->tambah($_POST['kode'],$_POST['nama'],$_POST['jenis'],
                    $_POST['harga'],$_POST['tanggal']);
    header("Location:index.php");
}
?>

<h2>Tambah Tiket</h2>
<form method="post">
    Kode Tiket <input type="text" name="kode"><br>
    Nama Tempat <input type="text" name="nama"><br>
    Jenis Tiket <input type="text" name="jenis"><br>
    Harga <input type="number" name="harga"><br>
    Tanggal <input type="date" name="tanggal"><br>
    <button name="simpan">Simpan</button>
</form>
