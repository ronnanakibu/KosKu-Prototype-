<?php
session_start();
include 'koneksi.php';

// Proteksi halaman: pastikan sudah login dan rolenya adalah penyewa
if(!isset($_SESSION["user"]) || $_SESSION["role"] !== "penyewa"){
    if(isset($_SESSION["role"]) && $_SESSION["role"] === "admin") {
        header("Location: dashboard.php");
        exit;
    }
    header("Location: login.php");
    exit;
}

// Ambil data kamar berdasarkan nama lengkap penyewa yang sedang login
$nama_lengkap = $_SESSION["nama_lengkap"];
$query = "SELECT * FROM kamar_kos WHERE nama_penghuni = '$nama_lengkap' AND status = 'terisi'";
$result = mysqli_query($conn, $query);
$data_kamar = mysqli_fetch_assoc($result);

// Logika Kalkulasi Denda (Ditampilkan juga untuk Penyewa)
$denda = 0;
$status_telat = false;
$sisa_hari = 0;

if ($data_kamar) {
    $tgl_keluar = strtotime($data_kamar['tgl_keluar']);
    $sekarang = time();
    $selisih_hari = floor(($tgl_keluar - $sekarang) / (60 * 60 * 24));
    $sisa_hari = $selisih_hari;

    // Jika telat (minus hari)
    if ($data_kamar['status_bayar'] == 'pending' && $selisih_hari < -3) {
        $status_telat = true;
        // Denda 5% per bulan keterlambatan
        $bulan_telat = ceil(abs($selisih_hari) / 30);
        $denda = $data_kamar['harga'] * 0.05 * $bulan_telat;
    }
}
$total_tagihan = $data_kamar ? ($data_kamar['harga'] + $denda) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penyewa - KosKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">KosKu - Portal Penyewa</a>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm bg-white p-4 rounded">
                    <h2 class="fw-bold text-success">Selamat Datang, <?= htmlspecialchars($_SESSION["nama_lengkap"]) ?>! 👋</h2>
                    <p class="text-muted mb-0">Kamu masuk sebagai **Penyewa**. Di bawah ini adalah rincian kamar kos aktif milikmu.</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold text-secondary">Informasi Kamar Kos Anda</h5>
                        <?php if($data_kamar): ?>
                            <span class="badge <?= $data_kamar['zona_gender'] == 'pria' ? 'bg-primary' : 'bg-danger' ?>">
                                Zona <?= ucfirst($data_kamar['zona_gender']) ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body p-4 bg-white">
                        <?php if($data_kamar): ?>
                            
                            <?php if($status_telat): ?>
                                <div class="alert alert-danger fw-bold mb-4">
                                    🚨 Peringatan: Kamu terlambat membayar sewa lebih dari 3 hari. Denda Rp <?= number_format($denda, 0, ',', '.') ?> telah ditambahkan.
                                </div>
                            <?php elseif($sisa_hari <= 7 && $sisa_hari >= 0): ?>
                                <div class="alert alert-warning fw-bold mb-4">
                                    ⏰ Pengingat: Masa sewa kamu akan habis dalam <?= $sisa_hari ?> hari lagi.
                                </div>
                            <?php endif; ?>

                            <div class="row g-3">
                                <div class="col-6">
                                    <small class="text-muted d-block">Nomor Kamar</small>
                                    <span class="fs-3 fw-bold text-primary"><?= htmlspecialchars($data_kamar["no_kamar"]) ?></span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Tipe Sewa</small>
                                    <span class="badge bg-info text-dark fs-6 mt-1"><?= ucfirst($data_kamar["tipe_sewa"]) ?></span>
                                </div>
                                <div class="col-6 border-top pt-3">
                                    <small class="text-muted d-block">Tanggal Masuk</small>
                                    <span class="fw-bold"><?= $data_kamar["tgl_masuk"] ?></span>
                                </div>
                                <div class="col-6 border-top pt-3">
                                    <small class="text-muted d-block">Jatuh Tempo (Keluar)</small>
                                    <span class="fw-bold text-danger"><?= $data_kamar["tgl_keluar"] ?></span>
                                </div>
                                <div class="col-12 border-top pt-3 bg-light rounded mt-3 p-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <small class="text-muted fw-bold">Harga Pokok</small>
                                        <span class="fw-bold">Rp <?= number_format($data_kamar["harga"], 0, ',', '.') ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <small class="text-danger fw-bold">Denda Keterlambatan</small>
                                        <span class="fw-bold text-danger">Rp <?= number_format($denda, 0, ',', '.') ?></span>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-dark fw-bold">Total Tagihan</span>
                                        <span class="fs-4 fw-bold text-success">Rp <?= number_format($total_tagihan, 0, ',', '.') ?></span>
                                    </div>
                                    <div class="mt-3">
                                    <small class="text-muted d-block mb-1">Status Pembayaran:</small>
                                    <?php if($data_kamar["status_bayar"] == 'lunas'): ?>
                                        <span class="badge bg-success fs-6 w-100 mb-2">✅ LUNAS</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark fs-6 w-100 mb-2">⏳ PENDING / BELUM LUNAS</span>
                                    <?php endif; ?>
                                </div>

                                <div class="mt-3 pt-2 border-top">
                                    <small class="text-muted d-block mb-2 fw-bold">Pilihan Metode Pembayaran (Transfer):</small>
                                    <div class="row g-2 text-start" style="font-size: 0.8rem;">
                                        <div class="col-6"><span class="badge bg-light text-dark border w-100 py-2 text-start ps-2">💳 Bank BRI</span></div>
                                        <div class="col-6"><span class="badge bg-light text-dark border w-100 py-2 text-start ps-2">📱 wondr by BNI</span></div>
                                        <div class="col-6"><span class="badge bg-light text-dark border w-100 py-2 text-start ps-2">💼 Bank Jago</span></div>
                                        <div class="col-6"><span class="badge bg-light text-dark border w-100 py-2 text-start ps-2">🌊 SeaBank</span></div>
                                        <div class="col-6"><span class="badge bg-light text-dark border w-100 py-2 text-start ps-2">🟢 GoPay</span></div>
                                        <div class="col-6"><span class="badge bg-light text-dark border w-100 py-2 text-start ps-2">🔵 DANA</span></div>
                                    </div>
                                </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <div class="alert alert-warning mb-0">
                                    <strong>Kamar Belum Diplot oleh Admin.</strong><br>
                                    Nama akunmu (<u><?= htmlspecialchars($_SESSION["nama_lengkap"]) ?></u>) belum diregistrasikan ke kamar manapun oleh pengelola kos. Silakan konfirmasi ke admin kos agar data kamarmu dimasukkan.
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
    <div class="card shadow-sm border-0 h-100">
        <div class="card-header bg-white py-3 border-bottom">
            <h5 class="mb-0 fw-bold text-secondary">Bantuan & Komplain</h5>
        </div>
        <div class="card-body p-4 bg-white d-flex flex-column">
            
            <div class="bg-light p-3 rounded mb-4">
                <strong class="d-block text-dark small">Kontak Darurat Pengelola:</strong>
                <span class="text-success fw-bold">0812-3456-7890</span>
            </div>

            <form onsubmit="return submitKomplain(event)">
                <p class="fw-bold mb-2 small text-dark">Laporkan Kendala Fasilitas:</p>
                
                <div class="form-check mb-1">
                    <input class="form-check-input" type="checkbox" id="komplain1" value="Lampu Mati">
                    <label class="form-check-label small" for="komplain1">Lampu Mati</label>
                </div>
                <div class="form-check mb-1">
                    <input class="form-check-input" type="checkbox" id="komplain2" value="Air Macet">
                    <label class="form-check-label small" for="komplain2">Air Macet / Tersumbat</label>
                </div>
                <div class="form-check mb-1">
                    <input class="form-check-input" type="checkbox" id="komplain3" value="AC Bocor">
                    <label class="form-check-label small" for="komplain3">AC Bocor / Tidak Dingin</label>
                </div>
                <div class="form-check mb-1">
                    <input class="form-check-input" type="checkbox" id="komplain4" value="Kunci Rusak">
                    <label class="form-check-label small" for="komplain4">Kunci Pintu Rusak</label>
                </div>
                
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="komplainOther" onchange="toggleOtherInput()">
                    <label class="form-check-label small text-muted" for="komplainOther">Lainnya...</label>
                </div>
                
                <div class="mb-3" id="otherInputWrapper" style="display: none;">
                    <input type="text" class="form-control form-control-sm" id="otherInputText" placeholder="Ketik keluhan lainnya di sini...">
                </div>

                <div class="mt-auto pt-3 border-top">
                    <button type="submit" class="btn btn-success w-100 fw-bold">Kirim Laporan</button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
    function toggleOtherInput() {
        var checkBox = document.getElementById("komplainOther");
        var textWrapper = document.getElementById("otherInputWrapper");
        
        // Munculkan input teks jika checkbox 'Lainnya' dicentang
        if (checkBox.checked == true){
            textWrapper.style.display = "block";
            document.getElementById("otherInputText").focus();
        } else {
            textWrapper.style.display = "none";
            document.getElementById("otherInputText").value = ""; // bersihkan isinya
        }
    }

    function submitKomplain(event) {
        event.preventDefault(); // Mencegah halaman reload
        
        // Cek apakah ada checkbox yang dicentang
        var isChecked = document.getElementById("komplain1").checked || 
                        document.getElementById("komplain2").checked || 
                        document.getElementById("komplain3").checked || 
                        document.getElementById("komplain4").checked || 
                        (document.getElementById("komplainOther").checked && document.getElementById("otherInputText").value.trim() !== "");

        if (!isChecked) {
            alert("Silakan pilih minimal satu kendala atau isi opsi 'Lainnya' sebelum mengirim laporan.");
        } else {
            // Simulasi loading sebentar biar keren
            alert("Laporan kendala fasilitas berhasil dikirim ke Admin. Teknisi akan segera mengecek kamar Anda.");
            // Reset form
            event.target.reset();
            toggleOtherInput(); // sembunyikan kotak teks lagi
        }
    }
</script>
        </div>
    </div>
</body>
</html>