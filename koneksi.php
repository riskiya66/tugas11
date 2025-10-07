<?php
$host = "localhost";
$user = "xirpl3-27";
$pass = "0099460399";
$db   = "db_xirpl3-27_2";

$koneksi = new mysqli($host, $user, $pass, $db);

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
?>