<?php
include "config.php";
include "auth.php";

/* cek parameter */
if(!isset($_GET['id'])){
    header("Location: data.php");
    exit;
}

$id = $_GET['id'];

/* eksekusi hapus */
$hapus = mysqli_query($k, "DELETE FROM rapot WHERE id='$id'");

if($hapus){
    header("Location: data.php?pesan=hapus");
    exit;
}else{
    echo "Gagal menghapus data!";
}
