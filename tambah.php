<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];

    mysqli_query($koneksi, "INSERT INTO tabel_siswa VALUES('', '$nama', '$kelas', '$jurusan')");

    header("location:index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Siswa</title>
</head>
<body>

<h2>Tambah Siswa</h2>

<a href="index.php">kembali</a>

<br><br>

<form action="" method="post">
    <table>
        <tr>
            <td>Nama</td>
            <td>:</td>
            <td><input type="text" name="nama"></td>
        </tr>

        <tr>
            <td>Kelas</td>
            <td>:</td>
            <td><input type="text" name="kelas"></td>
        </tr>

        <tr>
            <td>Jurusan</td>
            <td>:</td>
            <td><input type="text" name="jurusan"></td>
        </tr>

        <tr>
            <td></td>
            <td></td>
            <td>
                <button type="submit" name="simpan">Simpan</button>
            </td>
        </tr>
    </table>
</form>

</body>
</html>