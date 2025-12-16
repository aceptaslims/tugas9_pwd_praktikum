<?php
require_once "Tiket.php";
$tiket = new Tiket();
$tiket->hapus($_GET['id']);
header("Location:index.php");
