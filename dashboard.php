<?php
session_start();
include 'koneksi.php';

// Proteksi halaman: pastikan sudah login dan rolenya harus admin
if(!isset($_SESSION["user"]) || $_SESSION["role"] !== "admin"){
    if(isset($_SESSION["role"]) && $_SESSION["role"] === "penyewa") {
        header("Location: dashboard_penyewa.php");
        exit;
    }
    header("Location: login.php");
    exit;
}

// Menampilkan data kamar, urut dari A01 sampai B10
$query = "SELECT * FROM kamar_kos ORDER BY no_kamar ASC";
$kamar_kos = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kamar Kos - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Dashboard Kamar KosKu</a>
            <div class="d-flex align-items-center gap-3">
                <span class="text-light small">Halo, Admin!</span>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-secondary">Manajemen Kamar Real-time</h2>
            <a href="tambah.php" class="btn btn-success shadow-sm">+ Plotting Penyewa Baru</a>
        </div>
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-center">
                        <thead class="table-dark">
                            <tr>
                                <th class="py-3">No Kamar</th>
                                <th class="py-3">Zona</th>
                                <th class="py-3">Nama Penghuni</th>
                                <th class="py-3">Tipe Sewa</th>
                                <th class="py-3">Harga Pokok</th>
                                <th class="py-3">Status Bayar</th>
                                <th class="py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($kamar_kos as $kk) : ?>
                            <tr>
                                <td class="fw-bold text-primary fs-5"><?= $kk["no_kamar"] ?></td>
                                <td>
                                    <?php if($kk["zona_gender"] == 'pria'): ?>
                                        <span class="badge bg-primary">👨 Pria</span>
                                    <?php else: ?>
                                        <span class="badge" style="background-color: #e83e8c;">👩 Wanita</span>
                                    <?php endif; ?>
                                </td>
                                
                                <td>
                                    <?php if($kk["status"] == 'terisi'): ?>
                                        <span class="fw-bold"><?= $kk["nama_penghuni"] ?></span><br>
                                        <small class="text-muted">Sampai: <?= $kk["tgl_keluar"] ?></small>
                                    <?php else: ?>
                                        <span class="text-muted fst-italic">-- Kosong --</span>
                                    <?php endif; ?>
                                </td>
                                
                                <td>
                                    <?php if($kk["status"] == 'terisi'): ?>
                                        <span class="badge bg-info text-dark"><?= ucfirst($kk["tipe_sewa"]) ?></span>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>

                                <td class="fw-bold text-success">
                                    <?php if($kk["status"] == 'terisi'): ?>
                                        Rp <?= number_format($kk["harga"], 0, ',', '.') ?>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php if($kk["status"] == 'terisi'): ?>
                                        <?php if($kk["status_bayar"] == 'lunas'): ?>
                                            <span class="badge bg-success">✅ Lunas</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">⏳ Pending</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Tersedia</span>
                                    <?php endif; ?>
                                </td>

                                <td class="px-3">
                                    <?php if($kk["status"] == 'terisi'): ?>
                                        <a href="edit.php?id=<?= $kk["no_kamar"] ?>" class="btn btn-warning btn-sm px-3 fw-bold shadow-sm">Kelola Tagihan</a>
                                    <?php else: ?>
                                        <a href="tambah.php" class="btn btn-outline-success btn-sm px-3 shadow-sm">Isi Kamar</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>