<?php
include "koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($koneksi, "SELECT * FROM tabel_siswa WHERE id='$id'");

$d = mysqli_fetch_array($query);

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];

    mysqli_query($koneksi, "UPDATE tabel_siswa SET nama='$nama', kelas='$kelas', jurusan='$jurusan' WHERE id='$id'");

    header("location:index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Siswa</title>
</head>
<body>

<h2>Edit Siswa</h2>

<a href="index.php">batal</a>

<br><br>

<form action="" method="post">
    <table>
        <tr>
            <td>Nama</td>
            <td>:</td>
            <td>
                <input type="text" name="nama" value="<?php echo $d['nama']; ?>">
            </td>
        </tr>

        <tr>
            <td>Kelas</td>
            <td>:</td>
            <td>
                <input type="text" name="kelas" value="<?php echo $d['kelas']; ?>">
            </td>
        </tr>

        <tr>
            <td>Jurusan</td>
            <td>:</td>
            <td>
                <input type="text" name="jurusan" value="<?php echo $d['jurusan']; ?>">
            </td>
        </tr>

        <tr>
            <td></td>
            <td></td>
            <td>
                <button type="submit" name="update">Update</button>
            </td>
        </tr>
    </table>
</form>

</body>
</html>