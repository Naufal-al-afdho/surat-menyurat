<?php
session_start();
if(!isset($_SESSION['user'])) { header("location:../index.php"); exit; }
include "../config/koneksi.php";

// 1. LOGIKA TAMBAH DATA
if (isset($_POST['simpan'])) {
    // --- LETAKKAN DI SINI ---
    $no      = mysqli_real_escape_string($koneksi, $_POST['no_surat']);
    $asal    = mysqli_real_escape_string($koneksi, $_POST['asal']);
    $perihal = mysqli_real_escape_string($koneksi, $_POST['perihal']);
    $tgl     = mysqli_real_escape_string($koneksi, $_POST['tgl']);
    // ------------------------
    
    $file_name = $_FILES['file']['name'];
    $file_tmp  = $_FILES['file']['tmp_name'];
    $nama_file_db = ""; 

    if($file_name != "") { 
        // Rename file: gabungan waktu + hapus spasi agar link tidak broken
        $nama_file_db = time() . "_" . str_replace(" ", "_", $file_name);
        move_uploaded_file($file_tmp, "../uploads/" . $nama_file_db); 
    }

    mysqli_query($koneksi, "INSERT INTO surat_masuk (no_surat, asal_surat, perihal, tgl_terima, file_scan) 
                            VALUES ('$no', '$asal', '$perihal', '$tgl', '$nama_file_db')");
    header("location:surat_masuk.php");
}

// 2. LOGIKA HAPUS DATA SURAT MASUK
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    // Ambil nama file dari database sebelum datanya dihapus
    $data = mysqli_query($koneksi, "SELECT file_scan FROM surat_masuk WHERE id_surat=$id");
    $r = mysqli_fetch_array($data);
    $nama_file = $r['file_scan'];

    // Hapus file fisik jika filenya ada di folder uploads
    if ($nama_file != "" && file_exists("../uploads/" . $nama_file)) {
        unlink("../uploads/" . $nama_file);
    }

    // Baru hapus data dari database
    mysqli_query($koneksi, "DELETE FROM surat_masuk WHERE id_surat=$id");
    header("location:surat_masuk.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Masuk - E-Surat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar { min-height: 100vh; background: #2c3e50; color: white; padding-top: 20px; position: fixed; width: inherit; }
        .sidebar a { color: #bdc3c7; text-decoration: none; display: block; padding: 12px 20px; border-radius: 5px; margin: 5px 10px; }
        .sidebar a:hover { background: #34495e; color: white; }
        .sidebar a.active { background: #3498db; color: white; }
        .main-content { margin-left: 16.666667%; } /* Mengimbangi posisi fixed sidebar */
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar shadow">
            <div class="text-center mb-4">
                <i class="bi bi-envelope-paper-fill fs-1"></i>
                <h5 class="mt-2">E-SURAT</h5>
            </div>
            <hr class="mx-3">
            <a href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
            <a href="surat_masuk.php" class="active"><i class="bi bi-envelope-download me-2"></i> Surat Masuk</a>
            <a href="surat_keluar.php"><i class="bi bi-envelope-upload me-2"></i> Surat Keluar</a>
            <hr class="mx-3">
            <a href="profil.php"><i class="bi bi-person-gear me-2"></i> Profil</a>
            <a href="javascript:void(0)" class="text-danger" id="btnLogout">
				<i class="bi bi-box-arrow-left me-2"></i> Logout
			</a>
        </div>

        <div class="col-md-10 p-4 main-content">
            <h2 class="fw-bold mb-4">Manajemen Surat Masuk</h2>
            
            <div class="card mb-4 shadow-sm border-0">
                <div class="card-body">
                    <h5 class="mb-3 text-primary"><i class="bi bi-plus-circle me-2"></i>Tambah Surat Masuk</h5>
                    <form method="POST" enctype="multipart/form-data" class="row g-3">
                        <div class="col-md-3"><label class="form-label">No. Surat</label><input type="text" name="no_surat" class="form-control" required></div>
                        <div class="col-md-3"><label class="form-label">Asal Surat</label><input type="text" name="asal" class="form-control" required></div>
                        <div class="col-md-3"><label class="form-label">Perihal</label><input type="text" name="perihal" class="form-control" required></div>
                        <div class="col-md-3"><label class="form-label">Tgl Terima</label><input type="date" name="tgl" class="form-control" value="<?= date('Y-m-d'); ?>" required></div>
                        <div class="col-md-9"><label class="form-label">File Scan (PDF/JPG/DOCX)</label><input type="file" name="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"></div>
                        <div class="col-md-3 d-flex align-items-end"><button type="submit" name="simpan" class="btn btn-primary w-100">Simpan Surat</button></div>
                    </form>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-5">
                    <form method="GET" action="">
                        <div class="input-group">
                            <input type="text" name="cari" class="form-control" placeholder="Cari nomor, asal, atau perihal..." value="<?= isset($_GET['cari']) ? $_GET['cari'] : ''; ?>">
                            <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Cari</button>
                            <?php if(isset($_GET['cari'])): ?>
                                <a href="surat_masuk.php" class="btn btn-secondary">Reset</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>No Surat</th>
                                <th>Asal</th>
                                <th>Perihal</th>
                                <th>Tanggal</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            // LOGIKA FILTER PENCARIAN
                            if (isset($_GET['cari'])) {
                                $keyword = $_GET['cari'];
                                $q = mysqli_query($koneksi, "SELECT * FROM surat_masuk WHERE no_surat LIKE '%$keyword%' OR asal_surat LIKE '%$keyword%' OR perihal LIKE '%$keyword%' ORDER BY id_surat DESC");
                            } else {
                                $q = mysqli_query($koneksi, "SELECT * FROM surat_masuk ORDER BY id_surat DESC");
                            }

                            if(mysqli_num_rows($q) == 0) {
                                echo "<tr><td colspan='6' class='text-center text-muted p-4'>Data tidak ditemukan atau masih kosong.</td></tr>";
                            }

                            while($d = mysqli_fetch_array($q)) {
                            ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td class="fw-bold"><?= $d['no_surat']; ?></td>
                                <td><?= $d['asal_surat']; ?></td>
                                <td><?= $d['perihal']; ?></td>
                                <td><?= date('d/m/Y', strtotime($d['tgl_terima'])); ?></td>
                                <td class="text-center">
									<?php if($d['file_scan'] != ""): 
										$file = $d['file_scan'];
										$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
										
										// URL absolut yang bisa diakses publik oleh Google
										$url_file_lengkap = "https://contoh-surat.free.nf/uploads/" . $file;
										
										if (in_array($ext, ['doc', 'docx', 'xls', 'xlsx'])) {
											// Jika Word/Excel, gunakan Google Viewer
											$link = "https://docs.google.com/viewer?url=" . $url_file_lengkap . "&embedded=true";
										} else {
											// Jika PDF atau Gambar, buka langsung dari folder uploads (gunakan path relatif)
											$link = "../uploads/" . $file;
										}
									?>
										<a href="<?= $link; ?>" class="btn btn-sm btn-info text-white" target="_blank" title="Lihat">
											<i class="bi bi-eye"></i>
										</a>
									<?php endif; ?>
                                    
									<a href="javascript:void(0)" onclick="konfirmasiHapus('surat_masuk.php?hapus=<?= $d['id_surat']; ?>')" class="btn btn-sm btn-danger" title="Hapus">
										<i class="bi bi-trash"></i>
									</a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
</body>
</html>