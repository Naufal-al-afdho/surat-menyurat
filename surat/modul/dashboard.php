<?php
session_start();
// 1. Proteksi Halaman: Cek login
if(!isset($_SESSION['user'])) { 
    header("location:../index.php"); 
    exit;
}

// 2. Koneksi Database
include "../config/koneksi.php";

// 3. Ambil Data Statistik secara Real-time
$jml_masuk  = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM surat_masuk"));
$jml_keluar = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM surat_keluar"));
$jml_user   = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM user"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Surat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <style>
        body { background-color: #f4f6f9; }
        .sidebar { min-height: 100vh; background: #2c3e50; color: white; padding-top: 20px; position: fixed; width: inherit; z-index: 100; }
        .sidebar a { color: #bdc3c7; text-decoration: none; display: block; padding: 12px 20px; border-radius: 5px; margin: 5px 10px; }
        .sidebar a:hover { background: #34495e; color: white; }
        .sidebar a.active { background: #3498db; color: white; font-weight: bold; }
        .main-content { margin-left: 16.666667%; }
        .card-stats { border: none; border-radius: 15px; transition: transform 0.3s; position: relative; overflow: hidden; }
        .card-stats:hover { transform: translateY(-5px); }
        .icon-big { font-size: 3rem; opacity: 0.2; position: absolute; right: 15px; bottom: 10px; }
        .profile-widget { background: white; border-radius: 15px; border: none; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar shadow">
            <div class="text-center mb-4">
                <i class="bi bi-envelope-paper-fill fs-1 text-info"></i>
                <h5 class="mt-2 fw-bold">E-SURAT v1.0</h5>
            </div>
            <hr class="mx-3 border-secondary">
            <a href="dashboard.php" class="active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
            <a href="surat_masuk.php"><i class="bi bi-envelope-download me-2"></i> Surat Masuk</a>
            <a href="surat_keluar.php"><i class="bi bi-envelope-upload me-2"></i> Surat Keluar</a>
            <hr class="mx-3 border-secondary">
            <a href="profil.php"><i class="bi bi-person-gear me-2"></i> Profil</a>
			<a href="javascript:void(0)" class="text-danger" id="btnLogout">
				<i class="bi bi-box-arrow-left me-2"></i> Logout
			</a>
            </a>
        </div>

        <div class="col-md-10 p-4 main-content">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-0">Dashboard Utama</h2>
                    <p class="text-muted">Pantau aktivitas surat menyurat Anda di sini.</p>
                </div>
                <div class="text-end">
                    <span class="badge bg-white text-dark shadow-sm p-2 border">
                        <i class="bi bi-calendar3 me-2 text-primary"></i> <?php echo date('d F Y'); ?>
                    </span>
                </div>
            </div>

            <div class="card profile-widget shadow-sm mb-4">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-light rounded-circle p-3 text-primary">
                            <i class="bi bi-person-badge fs-1"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-4">
                        <h4 class="mb-1 fw-bold text-dark">Selamat Datang, <?php echo strtoupper($_SESSION['user']); ?>!</h4>
                        <p class="text-muted mb-0">Anda login sebagai <strong>Administrator</strong>. Gunakan menu di samping untuk mengelola dokumen.</p>
                    </div>
                    <div>
                        <a href="profil.php" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-gear-fill me-1"></i> Pengaturan Profil
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card card-stats bg-primary text-white shadow">
                        <div class="card-body">
                            <h6 class="text-uppercase small fw-bold">Total Surat Masuk</h6>
                            <h1 class="display-4 fw-bold"><?php echo $jml_masuk; ?></h1>
                            <i class="bi bi-download icon-big"></i>
                            <hr class="opacity-50">
                            <a href="surat_masuk.php" class="text-white text-decoration-none small">
                                Kelola Surat Masuk <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card card-stats bg-success text-white shadow">
                        <div class="card-body">
                            <h6 class="text-uppercase small fw-bold">Total Surat Keluar</h6>
                            <h1 class="display-4 fw-bold"><?php echo $jml_keluar; ?></h1>
                            <i class="bi bi-upload icon-big"></i>
                            <hr class="opacity-50">
                            <a href="surat_keluar.php" class="text-white text-decoration-none small">
                                Kelola Surat Keluar <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card card-stats bg-dark text-white shadow">
                        <div class="card-body">
                            <h6 class="text-uppercase small fw-bold">Pengguna Sistem</h6>
                            <h1 class="display-4 fw-bold"><?php echo $jml_user; ?></h1>
                            <i class="bi bi-people icon-big text-light"></i>
                            <hr class="opacity-50">
                            <span class="small text-info"><i class="bi bi-check-circle-fill me-1"></i> Database Connected</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-5 card border-0 shadow-sm overflow-hidden bg-white">
                <div class="row g-0 align-items-center">
                    <div class="col-md-8 p-5">
                        <h3 class="fw-bold">Digitalisasi Administrasi</h3>
                        <p class="lead text-muted">Aplikasi ini dirancang untuk memudahkan pengarsipan surat dalam bentuk digital (PDF/Gambar) agar pencarian data di masa depan menjadi lebih efisien.</p>
                        <div class="d-flex gap-2">
                            <a href="surat_masuk.php" class="btn btn-primary px-4 shadow-sm">Input Surat</a>
                            <button class="btn btn-light border px-4">Panduan Sistem</button>
                        </div>
                    </div>
                    <div class="col-md-4 bg-light text-center p-4 d-none d-md-block">
                         <i class="bi bi-shield-lock-fill text-primary" style="font-size: 7rem;"></i>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.getElementById('btnLogout').addEventListener('click', function(e) {
    e.preventDefault(); 

    Swal.fire({
        title: 'Yakin mau keluar?',
        text: "Sesi kerja Anda akan berakhir.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Keluar!',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            // Ini akan memicu file logout.php yang sudah kita sempurnakan tadi
            window.location.href = "../logout.php";
        }
    })
});
// TAMBAHKAN INI DI BAWAHNYA:
    <?php if(isset($_SESSION['login_sukses'])): ?>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: 'Selamat Datang, <?= strtoupper($_SESSION['user']); ?>!',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    <?php 
        unset($_SESSION['login_sukses']); // Hapus tanda agar tidak muncul lagi saat refresh
    endif; 
    ?>
</script>
</body>
</html>