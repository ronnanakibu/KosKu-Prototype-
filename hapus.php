<?php 
include 'koneksi.php';

if(isset($_GET["id"])){
    $id = $_GET["id"];
    // Hapus data dari tabel kamar_kos
    $query = "DELETE FROM kamar_kos WHERE id = '$id'";
    $result = mysqli_query($conn, $query);

    if(mysqli_affected_rows($conn) > 0){
        echo "<script>alert('Data Kamar Berhasil dihapus'); window.location.href = 'dashboard.php';</script>";
    } else {
        echo "<script>alert('Data Kamar Gagal dihapus'); window.location.href = 'dashboard.php';</script>";
    }
}
?>