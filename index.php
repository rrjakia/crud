<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa</title>
</head>
<body>

<?php
include "koneksi.php";

$result = mysqli_query($koneksi, "SELECT * FROM tabel_siswa");
?>

<h2>Data Siswa</h2>

<a href="tambah.php">Tambah Siswa</a>

<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Jurusan</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    while ($d = mysqli_fetch_array($result)) {
    ?>

    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $d['nama']; ?></td>
        <td><?php echo $d['kelas']; ?></td>
        <td><?php echo $d['jurusan']; ?></td>
        <td>
            <a href="edit.php?id=<?php echo $d['id']; ?>">Edit</a> |
            <a href="hapus.php?id=<?php echo $d['id']; ?>" onclick="return confirm('beneran nih mau dihapus?')">Hapus</a>
        </td>
    </tr>

    <?php } ?>

</table>

</body>
</html>