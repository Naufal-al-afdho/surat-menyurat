<?php
include "config/koneksi.php";

$pass_baru = "admin123";
// Kita buat hash langsung dari mesin PHP kamu
$hash_asli = password_hash($pass_baru, PASSWORD_DEFAULT);

$update = mysqli_query($koneksi, "UPDATE user SET password = '$hash_asli' WHERE username = 'admin'");

if($update){
    echo "BERHASIL! Password admin sekarang: <b>admin123</b><br>";
    echo "Hash yang dibuat sistem kamu: " . $hash_asli;
} else {
    echo "Gagal update: " . mysqli_error($koneksi);
}
?>