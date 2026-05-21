<?php
include 'koneksi.php';
$message = "";

if (isset($_POST["register"])) {
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST["nama_lengkap"]);
    $no_hp = mysqli_real_escape_string($conn, $_POST["no_hp"]);
    $username = mysqli_real_escape_string($conn, $_POST["username"]);
    $password = $_POST["password"];
    $konfirmasi = $_POST["konfirmasi"];

    // Cek apakah username sudah ada di tabel penyewa
    $cek_user = mysqli_query($conn, "SELECT * FROM penyewa WHERE username = '$username'");
    if (mysqli_num_rows($cek_user) > 0) {
        $message = "Username sudah terdaftar! Silakan gunakan username lain.";
    } else {
        if ($password !== $konfirmasi) {
            $message = "Konfirmasi password tidak cocok!";
        } else {
            // Insert data ke tabel penyewa
            $query = "INSERT INTO penyewa (nama_lengkap, no_hp, username, password) 
                      VALUES ('$nama_lengkap', '$no_hp', '$username', '$password')";
            if (mysqli_query($conn, $query)) {
                echo "<script>alert('Registrasi Penyewa Berhasil! Silakan Login.'); window.location='login.php';</script>";
                exit;
            } else {
                $message = "Terjadi kesalahan: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Penyewa Kos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5 pt-3">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow border-0">
                    <div class="card-body p-5 bg-white rounded">
                        <h3 class="text-center mb-4 fw-bold text-success">Pendaftaran Penghuni Kos</h3>
                        
                        <?php if($message): ?>
                            <div class="alert alert-danger"><?php echo $message; ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-secondary">Nama Lengkap</label>
                                    <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama sesuai KTP" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-secondary">No. Handphone</label>
                                    <input type="text" name="no_hp" class="form-control" placeholder="Contoh: 08123456789" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-secondary">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="Buat username untuk login" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-secondary">Password</label>
                                    <input type="password" name="password" class="form-control" placeholder="Buat password" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-secondary">Konfirmasi Password</label>
                                    <input type="password" name="konfirmasi" class="form-control" placeholder="Ulangi password" required>
                                </div>
                            </div>
                            
                            <button type="submit" name="register" class="btn btn-success w-100 mt-4 py-2 fw-bold">Daftar Sekarang</button>
                        </form>
                        
                        <div class="text-center mt-4">
                            <small class="text-muted">Sudah punya akun penyewa? <a href="login.php" class="text-decoration-none text-success">Login di sini</a></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>