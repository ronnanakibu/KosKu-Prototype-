<?php
$server = 'localhost';
$user = 'root';
$pass = '';
$db = 'manajemen_kos'; // Menggunakan database manajemen_kos

$conn = mysqli_connect($server, $user, $pass, $db);

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>