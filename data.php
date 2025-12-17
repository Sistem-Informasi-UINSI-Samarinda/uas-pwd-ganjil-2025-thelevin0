<?php
include "config.php";
include "auth.php";
?>
<?php if(isset($_GET['pesan']) && $_GET['pesan']=='hapus'){ ?>
    <div style="background:#27ae60;color:white;padding:10px;border-radius:5px;margin-bottom:10px;">
        Data berhasil dihapus
    </div>
<?php } ?>


<!DOCTYPE html>
<html>
<head>
    <title>Data Nilai Rapot</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="wrapper">

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>E-Raport</h2>
    <ul>
        <li><a href="index.php">Dashboard</a></li>
        <li><a href="data.php">Data Nilai</a></li>
        <li><a href="tambah.php">Tambah Nilai</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>

<!-- MAIN -->
<div class="main">

<!-- TOPBAR -->
<div class="topbar">
    <span>Data Nilai Rapot</span>
    <a href="logout.php">Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

<div class="table-box">
    <h3>Daftar Nilai Siswa</h3>
    <br>

    <table>
        <tr>
            <th width="5%">No</th>
            <th width="35%">Nama</th>
            <th width="30%">Mapel</th>
            <th width="10%">Nilai</th>
            <th width="20%">Aksi</th>
        </tr>

        <?php
        $no = 1;
        $q = mysqli_query($k, "SELECT * FROM rapot");
        while($r = mysqli_fetch_assoc($q)){
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $r['nama'] ?></td>
            <td><?= $r['mapel'] ?></td>
            <td><?= $r['nilai'] ?></td>
            <td>
                <a href="edit.php?id=<?= $r['id'] ?>" class="btn-edit">Edit</a>
                <a href="hapus.php?id=<?= $r['id'] ?>"class="btn-hapus"
                onclick="return confirm('Yakin ingin menghapus data ini?')">
   Hapus
</a>

            </td>
        </tr>
        <?php } ?>
    </table>

</div>

</div>
</div>
</div>

</body>
</html>
