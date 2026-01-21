<?php
session_start();
if(!isset($_SESSION['user'])) { header("location:../index.php"); exit; }
include "../config/koneksi.php";

$username = $_SESSION['user'];
$pesan = "";

// 1. LOGIKA GANTI PASSWORD
if (isset($_POST['update_password'])) {
    $password_baru = md5($_POST['password_baru']); 
    $konfirmasi    = md5($_POST['konfirmasi_password']);

    if ($password_baru === $konfirmasi) {
        $query = mysqli_query($koneksi, "UPDATE user SET password='$password_baru' WHERE username='$username'");
        if ($query) {
            $pesan = "<div class='alert alert-success alert-dismissible fade show small'><i class='bi bi-check-circle me-2'></i>Password berhasil diperbarui! <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
        } else {
            $pesan = "<div class='alert alert-danger small'>Gagal memperbarui database.</div>";
        }
    } else {
        $pesan = "<div class='alert alert-danger small'>Konfirmasi password tidak cocok!</div>";
    }
}

// 2. LOGIKA TAMBAH PENGGUNA BARU
if (isset($_POST['tambah_user'])) {
    $user_baru = mysqli_real_escape_string($koneksi, $_POST['username_baru']);
    $pass_baru = md5($_POST['password_user_baru']);

    $cek = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$user_baru'");
    if(mysqli_num_rows($cek) > 0) {
        $pesan = "<div class='alert alert-warning small'>Username sudah digunakan!</div>";
    } else {
        $simpan = mysqli_query($koneksi, "INSERT INTO user (username, password) VALUES ('$user_baru', '$pass_baru')");
        if($simpan) {
            $pesan = "<div class='alert alert-success small'>Akun baru <b>$user_baru</b> berhasil didaftarkan!</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil & Manajemen User - E-Surat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar { min-height: 100vh; background: #2c3e50; color: white; padding-top: 20px; position: fixed; width: inherit; z-index: 99; }
        .sidebar a { color: #bdc3c7; text-decoration: none; display: block; padding: 12px 20px; border-radius: 5px; margin: 5px 10px; }
        .sidebar a:hover { background: #34495e; color: white; }
        .sidebar a.active { background: #3498db; color: white; }
        .main-content { margin-left: 16.666667%; }
        .card-profile { border: none; border-radius: 15px; margin-bottom: 20px; }
        .btn-eye { cursor: pointer; background: #f8f9fa; border-left: none; }
        .input-password { border-right: none; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar shadow">
            <div class="text-center mb-4">
                <i class="bi bi-envelope-paper-fill fs-1 text-info"></i>
                <h5 class="mt-2 fw-bold text-white">E-SURAT</h5>
            </div>
            <hr class="mx-3 border-secondary">
            <a href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
            <a href="surat_masuk.php"><i class="bi bi-envelope-download me-2"></i> Surat Masuk</a>
            <a href="surat_keluar.php"><i class="bi bi-envelope-upload me-2"></i> Surat Keluar</a>
            <hr class="mx-3 border-secondary">
            <a href="profil.php" class="active"><i class="bi bi-person-gear me-2"></i> Profil</a>
            <a href="javascript:void(0)" class="text-danger" id="btnLogout">
				<i class="bi bi-box-arrow-left me-2"></i> Logout
			</a>
        </div>

        <div class="col-md-10 p-4 main-content">
            <h2 class="fw-bold mb-4 text-dark">Pengaturan Profil</h2>
            
            <?= $pesan; ?>

            <div class="row">
                <div class="col-md-4">
                    <div class="card card-profile shadow-sm p-4 text-center">
                        <div class="d-flex justify-content-center mb-3">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow" style="width: 80px; height: 80px; font-size: 2rem;">
                                <i class="bi bi-person-badge"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-0"><?= strtoupper($username); ?></h4>
                        <p class="text-muted small">Administrator</p>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card card-profile shadow-sm p-4">
                        <h5 class="fw-bold mb-3"><i class="bi bi-shield-lock me-2 text-primary"></i>Ganti Password</h5>
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold">Password Baru</label>
                                    <div class="input-group">
                                        <input type="password" name="password_baru" id="pass1" class="form-control input-password" placeholder="Ketik password" required>
                                        <span class="input-group-text btn-eye" onclick="togglePassword('pass1', 'icon1')">
                                            <i class="bi bi-eye-slash" id="icon1"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold">Konfirmasi Password</label>
                                    <div class="input-group">
                                        <input type="password" name="konfirmasi_password" id="pass2" class="form-control input-password" placeholder="Ulangi" required>
                                        <span class="input-group-text btn-eye" onclick="togglePassword('pass2', 'icon2')">
                                            <i class="bi bi-eye-slash" id="icon2"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" name="update_password" class="btn btn-primary btn-sm px-4 shadow-sm">Update Password</button>
                        </form>
                    </div>

                    <div class="card card-profile shadow-sm p-4 border-start border-4 border-success">
                        <h5 class="fw-bold mb-3 text-success"><i class="bi bi-person-plus me-2"></i>Tambah User Baru</h5>
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold">Username Baru</label>
                                    <input type="text" name="username_baru" class="form-control" placeholder="Username" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold">Password Awal</label>
                                    <div class="input-group">
                                        <input type="password" name="password_user_baru" id="pass3" class="form-control input-password" placeholder="Password" required>
                                        <span class="input-group-text btn-eye" onclick="togglePassword('pass3', 'icon3')">
                                            <i class="bi bi-eye-slash" id="icon3"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" name="tambah_user" class="btn btn-success btn-sm px-4 shadow-sm">Simpan Akun Baru</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    
    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
    } else {
        input.type = "password";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
    }
}
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Fungsi Konfirmasi Logout
document.getElementById('btnLogout').addEventListener('click', function(e) {
    e.preventDefault();
    Swal.fire({
        title: 'Yakin mau keluar?',
        text: "Sesi Anda akan berakhir.",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Ya, Keluar!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "../logout.php";
        }
    })
});

// KHUSUS SURAT MASUK & KELUAR: Tambahkan fungsi hapus ini
function konfirmasiHapus(url) {
    Swal.fire({
        title: 'Hapus data ini?',
        text: "Data yang dihapus tidak bisa dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    })
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>