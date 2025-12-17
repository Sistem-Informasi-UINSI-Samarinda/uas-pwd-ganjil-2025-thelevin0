<?php
include "config.php";
include "auth.php";

$id = $_GET['id'];
$q = mysqli_query($k,"SELECT * FROM rapot WHERE id='$id'");
$r = mysqli_fetch_assoc($q);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Nilai</title>
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body{
            background:#f4f6f8;
        }

        /* WRAPPER */
        .wrapper{
            display:flex;
            min-height:100vh;
        }

        /* SIDEBAR */
        .sidebar{
            width:230px;
            background:#2c3e50;
            color:#fff;
            position:fixed;
            height:100%;
        }

        .sidebar h2{
            padding:20px;
            background:#1f2d3d;
            text-align:center;
            font-size:20px;
        }

        .sidebar ul{
            list-style:none;
        }

        .sidebar ul li a{
            display:block;
            padding:15px 20px;
            color:#fff;
            text-decoration:none;
            border-bottom:1px solid rgba(255,255,255,0.1);
        }

        .sidebar ul li a:hover,
        .sidebar ul li.active a{
            background:#3498db;
        }

        /* MAIN */
        .main{
            margin-left:230px;
            width:100%;
        }

        /* TOPBAR */
        .topbar{
            background:#3498db;
            padding:15px 20px;
            color:#fff;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .topbar a{
            color:#fff;
            text-decoration:none;
        }

        /* CONTENT */
        .content{
            padding:25px;
        }

        .card{
            background:#fff;
            padding:25px;
            border-radius:5px;
            box-shadow:0 2px 5px rgba(0,0,0,0.1);
        }

        .card h3{
            margin-bottom:20px;
        }

        label{
            display:block;
            margin-bottom:5px;
            font-weight:bold;
        }

        input{
            width:100%;
            padding:10px;
            margin-bottom:15px;
            border:1px solid #ccc;
            border-radius:4px;
        }

        button{
            padding:10px 20px;
            background:#27ae60;
            border:none;
            color:#fff;
            font-size:14px;
            border-radius:4px;
            cursor:pointer;
        }

        button:hover{
            background:#219150;
        }
    </style>
</head>
<body>

<div class="wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <h2>E-Raport</h2>
        <ul>
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="data.php">Data Nilai</a></li>
            <li class="active"><a href="#">Edit Nilai</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </aside>

    <!-- MAIN -->
    <div class="main">

        <!-- TOPBAR -->
        <div class="topbar">
            <h3>Edit Nilai Rapot</h3>
            <a href="logout.php">Logout</a>
        </div>

        <!-- CONTENT -->
        <div class="content">
            <div class="card">
                <h3>Form Edit Nilai Siswa</h3>

                <form method="POST">
                    <label>Nama Siswa</label>
                    <input type="text" name="nama" value="<?= $r['nama'] ?>" required>

                    <label>Mata Pelajaran</label>
                    <input type="text" name="mapel" value="<?= $r['mapel'] ?>" required>

                    <label>Nilai</label>
                    <input type="number" name="nilai" value="<?= $r['nilai'] ?>" required>

                    <button name="update">Update Nilai</button>
                </form>

                <?php
                if(isset($_POST['update'])){
                    mysqli_query($k,"UPDATE rapot SET 
                        nama='$_POST[nama]',
                        mapel='$_POST[mapel]',
                        nilai='$_POST[nilai]'
                        WHERE id='$id'");
                    header("Location: data.php");
                }
                ?>
            </div>
        </div>

    </div>
</div>

</body>
</html>
