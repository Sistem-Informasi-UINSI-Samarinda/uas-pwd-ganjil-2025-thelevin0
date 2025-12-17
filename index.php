<?php
session_start();

/* CEK LOGIN */
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

/* HANCURKAN CACHE */
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="wrapper">

<div class="sidebar">
    <h2>E-Raport</h2>
    <ul>
        <li><a href="index.php">Dashboard</a></li>
        <li><a href="data.php">Data Nilai</a></li>
        <li><a href="tambah.php">Tambah Nilai</a></li>
        <li><a href="logout.php" onclick="return confirm('Yakin mau logout?')">Logout</a></li>
    </ul>
</div>

<div class="main">

<div class="topbar">
    <span>Selamat Datang, <?= $_SESSION['username']; ?></span>
</div>

<div class="content">

<div class="cards">
    <div class="card bg-blue">
        <h3>64</h3>
        <p>Guru</p>
    </div>
    <div class="card bg-green">
        <h3>864</h3>
        <p>Siswa</p>
    </div>
    <div class="card bg-orange">
        <h3>24</h3>
        <p>Kelas</p>
    </div>
    <div class="card bg-red">
        <h3>11</h3>
        <p>Pengguna</p>
    </div>
</div>

<div class="box">
    <h3>Pengajar</h3>

    <form method="POST">

        <div class="form-group">
            <label>Nama Guru</label>
            <input type="text" name="nama_guru" required>
        </div>

        <div class="form-group">
            <label>Mata Pelajaran</label>
            <input type="text" name="mata_pelajaran" required>
        </div>

        <div class="form-group">
            <label>Kelas</label>
            <input type="text" name="tempat_mengajar" required>
        </div>

        <button name="simpan">Simpan</button>

    </form>
</div>

</div>
</div>
</div>

</body>
</html>
