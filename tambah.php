<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION["user"]) || $_SESSION["role"] !== "admin"){
    header("Location: login.php"); exit;
}

// Ambil kamar yang KOSONG saja
$query_kamar = mysqli_query($conn, "SELECT * FROM kamar_kos WHERE status = 'kosong'");
// Ambil penyewa
$query_penyewa = mysqli_query($conn, "SELECT * FROM penyewa ORDER BY nama_lengkap ASC");

if(isset($_POST["submit"])){
    $no_kamar      = $_POST["no_kamar"];
    $nama_penghuni = $_POST["nama_penghuni"];
    $tipe_sewa     = $_POST["tipe_sewa"];
    $tgl_masuk     = $_POST["tgl_masuk"];
    $tgl_keluar    = $_POST["tgl_keluar"];
    
    // Auto harga seperti di JS (Bulanan = 1jt, Tahunan = 10jt)
    $harga = ($tipe_sewa === 'tahunan') ? 10000000 : 1000000;

    // Update status kamar jadi terisi
    $query = "UPDATE kamar_kos SET 
              status = 'terisi', nama_penghuni = '$nama_penghuni', tipe_sewa = '$tipe_sewa', 
              harga = '$harga', tgl_masuk = '$tgl_masuk', tgl_keluar = '$tgl_keluar', status_bayar = 'pending'
              WHERE no_kamar = '$no_kamar'";
    
    if(mysqli_query($conn, $query)){
        echo "<script>alert('Penyewa berhasil di-check-in ke kamar $no_kamar!'); window.location.href = 'dashboard.php';</script>";
    } else {
        echo "<script>alert('Gagal check-in!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Assign Kamar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow border-0 col-md-6 mx-auto">
            <div class="card-header bg-success text-white"><h5>🏠 Assign / Check-in Penyewa</h5></div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="fw-bold">Pilih Kamar Kosong</label>
                        <select name="no_kamar" class="form-select" required>
                            <option value="" disabled selected>-- Pilih Kamar --</option>
                            <?php while($k = mysqli_fetch_assoc($query_kamar)): ?>
                                <option value="<?= $k['no_kamar'] ?>">Kamar <?= $k['no_kamar'] ?> (Zona <?= ucfirst($k['zona_gender']) ?>)</option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">Pilih Penyewa</label>
                        <select name="nama_penghuni" class="form-select" required>
                            <?php while($p = mysqli_fetch_assoc($query_penyewa)): ?>
                                <option value="<?= $p['nama_lengkap'] ?>"><?= $p['nama_lengkap'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">Tipe Sewa</label>
                        <select name="tipe_sewa" class="form-select" required>
                            <option value="bulanan">Bulanan (Rp 1.000.000)</option>
                            <option value="tahunan">Tahunan (Rp 10.000.000)</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Tanggal Masuk</label>
                            <input type="date" name="tgl_masuk" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Tanggal Keluar</label>
                            <input type="date" name="tgl_keluar" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" name="submit" class="btn btn-success w-100">Simpan & Plot Kamar</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>