<?php
require_once "koneksi.php";

class Tiket extends Koneksi {

    public function tampil() {
        return $this->conn->query("SELECT * FROM tiket_wisata");
    }

    public function tambah($kode,$nama,$jenis,$harga,$tanggal) {
        $this->conn->query("INSERT INTO tiket_wisata VALUES 
        ('','$kode','$nama','$jenis','$harga','$tanggal')");
    }

    public function getById($id) {
        return $this->conn->query("SELECT * FROM tiket_wisata WHERE id='$id'")->fetch_assoc();
    }

    public function update($id,$kode,$nama,$jenis,$harga,$tanggal) {
        $this->conn->query("UPDATE tiket_wisata SET 
        kode_tiket='$kode',
        nama_tempat='$nama',
        jenis_tiket='$jenis',
        harga='$harga',
        tanggal_kunjungan='$tanggal'
        WHERE id='$id'");
    }

    public function hapus($id) {
        $this->conn->query("DELETE FROM tiket_wisata WHERE id='$id'");
    }
}
?>
