<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "xi_pplg_rpl_1";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if ($koneksi) {
    echo "Koneksi berhasil";
} else {
    echo "Koneksi gagal";
}
?>