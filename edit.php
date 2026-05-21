<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION["user"]) || $_SESSION["role"] !== "admin"){
    header("Location: login.php"); exit;
}

$id = $_GET["id"]; // id di sini mengacu pada no_kamar
$queryDisplay = "SELECT * FROM kamar_kos WHERE no_kamar = '$id'";
$resultDisplay = mysqli_query($conn, $queryDisplay);
$kk = mysqli_fetch_assoc($resultDisplay);

// LOGIKA DENDA 5% (Sama seperti calcFine di Dashboard.js)
$denda = 0;
$status_telat = false;
$grace_days = 3;

if ($kk['status_bayar'] == 'pending' && $kk['tgl_keluar']) {
    $tgl_keluar = strtotime($kk['tgl_keluar']);
    $sekarang = time();
    $selisih_hari = floor(($sekarang - $tgl_keluar) / (60 * 60 * 24));
    
    if ($selisih_hari > $grace_days) {
        $status_telat = true;
        // Denda 5% per bulan keterlambatan
        $bulan_telat = ceil($selisih_hari / 30);
        $denda = $kk['harga'] * 0.05 * $bulan_telat;
    }
}
$total_tagihan = $kk['harga'] + $denda;

// Proses Update (Misal Konfirmasi Lunas atau Perpanjang Sewa)
if(isset($_POST["submit"])){
    $tgl_keluar_baru = $_POST["tgl_keluar"];
    $status_bayar    = $_POST["status_bayar"];

    $queryUpdate = "UPDATE kamar_kos SET 
                    tgl_keluar = '$tgl_keluar_baru',
                    status_bayar = '$status_bayar'
                    WHERE no_kamar = '$id'";
                    
    if(mysqli_query($conn, $queryUpdate)){
        echo "<script>alert('Data Tagihan Kamar $id Berhasil diupdate!'); window.location.href = 'dashboard.php';</script>";
    }
}

// Proses Evict (Checkout Paksa / Lepas Kamar)
if(isset($_POST["checkout"])){
    $queryEvict = "UPDATE kamar_kos SET status = 'kosong', nama_penghuni = NULL, tipe_sewa = NULL, harga = 0, tgl_masuk = NULL, tgl_keluar = NULL, status_bayar = 'pending' WHERE no_kamar = '$id'";
    mysqli_query($conn, $queryEvict);
    echo "<script>alert('Penyewa berhasil di-checkout. Kamar kembali kosong.'); window.location.href = 'dashboard.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Pembayaran Kamar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow border-0 col-md-6 mx-auto">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0 fw-bold">Kelola Tagihan & Kamar <?= $kk["no_kamar"] ?></h5>
            </div>
            <div class="card-body p-4">
                
                <?php if($status_telat): ?>
                    <div class="alert alert-danger fw-bold">
                        ⚠️ Penyewa terlambat bayar lebih dari 3 hari! Denda otomatis: Rp <?= number_format($denda, 0, ',', '.') ?>
                    </div>
                <?php endif; ?>

                <ul class="list-group mb-4 shadow-sm">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Nama Penyewa: <span class="fw-bold"><?= $kk["nama_penghuni"] ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Harga Pokok: <span>Rp <?= number_format($kk["harga"], 0, ',', '.') ?> (<?= ucfirst($kk["tipe_sewa"]) ?>)</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center bg-light">
                        <strong>TOTAL TAGIHAN + DENDA:</strong> <strong class="text-danger fs-5">Rp <?= number_format($total_tagihan, 0, ',', '.') ?></strong>
                    </li>
                </ul>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Status Pembayaran Saat Ini</label>
                        <select name="status_bayar" class="form-select fw-bold text-primary">
                            <option value="pending" <?= ($kk["status_bayar"] == 'pending') ? 'selected' : '' ?>>⏳ Pending / Belum Lunas</option>
                            <option value="lunas" <?= ($kk["status_bayar"] == 'lunas') ? 'selected' : '' ?>>✅ Lunas</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Perpanjang Hingga (Tgl Keluar)</label>
                        <input type="date" name="tgl_keluar" class="form-control" value="<?= $kk["tgl_keluar"] ?>" required>
                        <small class="text-muted">Ubah tanggal ini jika penyewa memperpanjang masa sewa.</small>
                    </div>
                    
                    <div class="d-flex justify-content-between gap-2">
                        <button type="submit" name="checkout" class="btn btn-outline-danger flex-fill" onclick="return confirm('Penyewa akan dikeluarkan dan kamar jadi kosong. Lanjut?')">🚪 Checkout Penyewa</button>
                        <button type="submit" name="submit" class="btn btn-warning flex-fill fw-bold">💾 Update Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>