<?php
session_start();
include "config/koneksi.php";

// Jika sudah login, langsung lempar ke dashboard
if(isset($_SESSION['user'])) {
    header("location: modul/dashboard.php");
    exit;
}

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass_input = $_POST['password'];

    // 1. Ambil data user
    $stmt = $koneksi->prepare("SELECT * FROM user WHERE username = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    // 2. Verifikasi password dengan tambahan trim()
    if ($data && password_verify(trim($pass_input), $data['password'])) {
        // Login Berhasil
        $_SESSION['user'] = $user;
        $_SESSION['login_sukses'] = true;
        session_regenerate_id(true); 
        header("location: modul/dashboard.php");
        exit;
    } else {
        // Login Gagal
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-Surat System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
		body { 
			/* Ganti bg-login.jpg dengan nama file gambar kamu */
			background: url('assets/login.jpeg') no-repeat center center fixed; 
			background-size: cover; 
			height: 100vh;
			display: flex;
			align-items: center;
			justify-content: center;
			font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
		}
		.card-login {
			width: 100%;
			max-width: 400px;
			border: none;
			border-radius: 20px;
			overflow: hidden;
		/* --- INI KUNCI TRANSPARANNYA --- */
			background: rgba(255, 255, 255, 0.7); /* Angka 0.7 adalah tingkat transparansi (0-1) */
			backdrop-filter: blur(10px);        /* Memberikan efek blur pada gambar di belakang kotak */
			-webkit-backdrop-filter: blur(10px); /* Dukungan untuk browser Safari */
			
			box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.2); /* Bayangan halus agar kotak tetap tegas */
			border: 1px solid rgba(255, 255, 255, 0.2);  /* Garis tepi tipis seperti pantulan kaca */
		}
		/* Supaya header kotak login juga ikut transparan */
		.login-header {
			background: transparent; 
			padding: 30px 30px 10px 30px;
			text-align: center;
        }
        .login-header i {
            font-size: 3rem;
            color: #3498db;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px;
        }
        /* Style tambahan untuk mata password */
        .input-group-text {
            border-radius: 10px;
            cursor: pointer;
        }
        .btn-login {
            border-radius: 10px;
            padding: 12px;
            font-weight: bold;
            letter-spacing: 1px;
            transition: 0.3s;
        }
    </style>
</head>
<body>

<div class="card card-login shadow-lg">
    <div class="login-header">
        <i class="bi bi-envelope-paper-heart"></i>
        <h3 class="fw-bold mt-2">E-SURAT</h3>
        <p class="text-muted small">Silakan login untuk mengelola arsip</p>
    </div>
    
    <div class="card-body p-4 pt-0">
		<?php if(isset($error)): ?>
			<div class="alert alert-danger py-2 small text-center" role="alert">
				<i class="bi bi-exclamation-triangle me-2"></i> <?= $error; ?>
			</div>
		<?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold">Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-person text-muted"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label small fw-bold">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-lock text-muted"></i></span>
                    <input type="password" name="password" id="passLogin" class="form-control" placeholder="Masukkan password" required style="border-right: none;">
                    <span class="input-group-text bg-white" onclick="togglePass()" style="border-left: none;">
                        <i class="bi bi-eye-slash text-muted" id="iconMata"></i>
                    </span>
                </div>
            </div>
            
            <button type="submit" name="login" class="btn btn-primary w-100 btn-login mb-3 shadow">
                MASUK SEKARANG
            </button>
            
            <div class="text-center">
                <p class="text-muted" style="font-size: 0.75rem;">&copy; 2024 Digital Arsip - v1.0</p>
            </div>
        </form>
    </div>
</div>

<script>
function togglePass() {
    const input = document.getElementById("passLogin");
    const icon = document.getElementById("iconMata");
    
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
</script> <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Notifikasi Gagal Login
    <?php if(isset($error)): ?>
    Swal.fire({
        icon: 'error',
        title: 'Login Gagal!',
        text: '<?= $error; ?>',
        confirmButtonColor: '#3498db'
    });
    <?php endif; ?>
</script>

</body>
</html>