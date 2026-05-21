<?php
session_start();
include 'koneksi.php';
$message = "";

if(isset($_POST["login"])){
    $username = mysqli_real_escape_string($conn, $_POST["username"]);
    $password = $_POST["password"];

    // 1. Cek login sebagai Admin (tabel 'user')
    $query_admin = "SELECT * FROM user WHERE username ='$username' AND password = '$password'";
    $cek_admin = mysqli_query($conn, $query_admin);

    if(mysqli_num_rows($cek_admin) > 0){
        // Jika cocok di tabel admin
        $_SESSION["user"] = $username;
        $_SESSION["role"] = "admin"; // Set role admin
        header("Location: dashboard.php");
        exit;
    } else {
        // 2. Jika bukan admin, cek login sebagai Penyewa (tabel 'penyewa')
        $query_penyewa = "SELECT * FROM penyewa WHERE username ='$username' AND password = '$password'";
        $cek_penyewa = mysqli_query($conn, $query_penyewa);

        if(mysqli_num_rows($cek_penyewa) > 0){
            // Jika cocok di tabel penyewa
            $data_penyewa = mysqli_fetch_assoc($cek_penyewa);
            $_SESSION["user"] = $username;
            $_SESSION["nama_lengkap"] = $data_penyewa["nama_lengkap"]; // Simpan nama untuk disapa di dashboard
            $_SESSION["role"] = "penyewa"; // Set role penyewa
            header("Location: dashboard_penyewa.php"); // Arahkan ke dashboard khusus penyewa
            exit;
        } else {
            // Jika tidak ada di kedua tabel
            $message = "Username atau Password salah!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Universal Manajemen Kos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5 pt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow border-0">
                    <div class="card-body p-5 bg-white rounded">
                        <div class="text-center mb-4">
                            <h3 class="fw-bold text-primary">Login KosKu</h3>
                        </div>
                        
                        <?php if($message): ?>
                            <div class="alert alert-danger text-center"><?= $message ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label text-secondary fw-bold">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="Masukkan Username Anda" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label text-secondary fw-bold">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Masukkan Password Anda" required>
                            </div>
                            <button type="submit" name="login" class="btn btn-primary w-100 py-2 fw-bold">Masuk ke Sistem</button>
                        </form>
                        
                        <div class="text-center mt-4 border-top pt-3">
                            <small class="text-muted d-block mb-1">Belum punya akun?</small>
                            <a href="register.php" class="btn btn-outline-success btn-sm w-100 mb-2">Daftar sebagai Penyewa</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>