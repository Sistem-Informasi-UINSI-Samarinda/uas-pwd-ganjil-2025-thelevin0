<?php
include "config.php";

/*
|--------------------------------------------------------------------------
| DATA GURU YANG AKAN DIBUAT
|--------------------------------------------------------------------------
*/
$username = "rehan";
$password = "rehanmusik00";

/*
|--------------------------------------------------------------------------
| CEK APAKAH USER SUDAH ADA
|--------------------------------------------------------------------------
*/
$cek = mysqli_query($k, "SELECT * FROM guru WHERE username='$username'");

if(mysqli_num_rows($cek) > 0){
    echo "<h3>User sudah ada ❌</h3>";
    echo "<p>Username <b>$username</b> sudah terdaftar.</p>";
    exit;
}

/*
|--------------------------------------------------------------------------
| INSERT USER BARU
|--------------------------------------------------------------------------
*/
$simpan = mysqli_query($k,
    "INSERT INTO guru (username, password)
     VALUES ('$username', '$password')"
);

if($simpan){
    echo "<h3>User berhasil dibuat ✅</h3>";
    echo "<p>Username: <b>$username</b></p>";
    echo "<p>Password: <b>$password</b></p>";
    echo "<p><a href='login.php'>Login Sekarang</a></p>";
}else{
    echo "Gagal membuat user ❌";
}
?>
