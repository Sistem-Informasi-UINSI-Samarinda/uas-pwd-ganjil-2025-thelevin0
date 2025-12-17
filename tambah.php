<?php
include "config.php";
include "auth.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Nilai</title>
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
    <span>Tambah Nilai Rapot</span>
    <a href="logout.php">Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

<div class="box">
    <h3>Form Tambah Nilai Siswa</h3>

    <form method="POST">

        <div class="form-group">
            <label>Nama Siswa</label>
            <input type="text" name="nama" required>
        </div>

        <div class="form-group">
            <label>Mata Pelajaran</label>
            <input type="text" name="mapel" required>
        </div>

        <div class="form-group">
            <label>Nilai</label>
            <input type="number" name="nilai" required>
        </div>

        <button name="simpan">Simpan Nilai</button>

    </form>

    <?php
    if(isset($_POST['simpan'])){
        mysqli_query($k,
            "INSERT INTO rapot (nama, mapel, nilai)
             VALUES ('$_POST[nama]','$_POST[mapel]','$_POST[nilai]')"
        );
        echo "<script>window.location='data.php';</script>";
    }
    ?>

</div>

</div>
</div>
</div>

</body>
</html>
