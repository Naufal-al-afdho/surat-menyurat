<?php
session_start();
if(!isset($_SESSION['user'])) { header("location:../index.php"); exit; }
include "../config/koneksi.php";

// 1. LOGIKA TAMBAH DATA SURAT KELUAR
if (isset($_POST['simpan'])) {
    // Tambahkan ini untuk keamanan
    $no      = mysqli_real_escape_string($koneksi, $_POST['no_surat']);
    $tujuan  = mysqli_real_escape_string($koneksi, $_POST['tujuan']);
    $perihal = mysqli_real_escape_string($koneksi, $_POST['perihal']);
    $tgl     = mysqli_real_escape_string($koneksi, $_POST['tgl']);
    
    $file_name = $_FILES['file']['name'];
    $file_tmp  = $_FILES['file']['tmp_name'];
    $nama_file_db = ""; 

    if($file_name != "") { 
        // Rename file untuk mencegah error 404 dan duplikasi nama
        $nama_file_db = time() . "_" . str_replace(" ", "_", $file_name);
        move_uploaded_file($file_tmp, "../uploads/" . $nama_file_db); 
    }

    $query = "INSERT INTO surat_keluar (no_surat, tujuan, perihal, tgl_kirim, file_scan) 
              VALUES ('$no', '$tujuan', '$perihal', '$tgl', '$nama_file_db')";
	mysqli_query($koneksi, "DELETE FROM surat_keluar WHERE id_surat_keluar=$id");
	header("location:surat_keluar.php?pesan=hapus_berhasil"); // Tambahkan parameter pesan
}

// 2. LOGIKA HAPUS DATA SURAT KELUAR
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    // Cari nama file di database
    $data = mysqli_query($koneksi, "SELECT file_scan FROM surat_keluar WHERE id_surat_keluar=$id");
    $r = mysqli_fetch_array($data);
    $nama_file = $r['file_scan'];

    // Hapus file fisik dari folder
    if ($nama_file != "" && file_exists("../uploads/" . $nama_file)) {
        unlink("../uploads/" . $nama_file);
    }

    // Hapus baris data di database
    mysqli_query($koneksi, "DELETE FROM surat_keluar WHERE id_surat_keluar=$id");
    header("location:surat_keluar.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keluar - E-Surat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar { min-height: 100vh; background: #2c3e50; color: white; padding-top: 20px; position: fixed; width: inherit; }
        .sidebar a { color: #bdc3c7; text-decoration: none; display: block; padding: 12px 20px; border-radius: 5px; margin: 5px 10px; }
        .sidebar a:hover { background: #34495e; color: white; }
        .sidebar a.active { background: #3498db; color: white; font-weight: bold; }
        .main-content { margin-left: 16.666667%; }
        .card { border: none; border-radius: 10px; }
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
            <a href="surat_masuk.php"><i class="bi bi-envelope-download me-2"></i> Surat Masuk</a>
            <a href="surat_keluar.php" class="active"><i class="bi bi-envelope-upload me-2"></i> Surat Keluar</a>
            <hr class="mx-3">
            <a href="profil.php"><i class="bi bi-person-gear me-2"></i> Profil</a>
            <a href="javascript:void(0)" class="text-danger" id="btnLogout">
				<i class="bi bi-box-arrow-left me-2"></i> Logout
			</a>
        </div>

        <div class="col-md-10 p-4 main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold">Manajemen Surat Keluar</h2>
                    <p class="text-muted">Kelola dokumen yang dikirim ke instansi lain.</p>
                </div>
                <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Surat Keluar
                </button>
            </div>

            <div class="row mb-3">
                <div class="col-md-5">
                    <form method="GET" action="">
                        <div class="input-group shadow-sm">
                            <input type="text" name="cari" class="form-control" placeholder="Cari nomor, tujuan, atau perihal..." value="<?= isset($_GET['cari']) ? $_GET['cari'] : ''; ?>">
                            <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Cari</button>
                            <?php if(isset($_GET['cari'])): ?>
                                <a href="surat_keluar.php" class="btn btn-secondary">Reset</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>No. Surat</th>
                                <th>Tujuan</th>
                                <th>Perihal</th>
                                <th>Tgl Kirim</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            // LOGIKA FILTER PENCARIAN SURAT KELUAR
                            if (isset($_GET['cari'])) {
                                $keyword = $_GET['cari'];
                                $q = mysqli_query($koneksi, "SELECT * FROM surat_keluar WHERE 
                                    no_surat LIKE '%$keyword%' OR 
                                    tujuan LIKE '%$keyword%' OR 
                                    perihal LIKE '%$keyword%' 
                                    ORDER BY id_surat_keluar DESC");
                            } else {
                                $q = mysqli_query($koneksi, "SELECT * FROM surat_keluar ORDER BY id_surat_keluar DESC");
                            }

                            if(mysqli_num_rows($q) == 0) {
                                echo "<tr><td colspan='6' class='text-center p-4 text-muted'>Data tidak ditemukan atau belum ada data.</td></tr>";
                            }

                            while($d = mysqli_fetch_array($q)) {
                            ?>
                            <tr>
                                <td class="ps-4"><?= $no++; ?></td>
                                <td class="fw-bold"><?= $d['no_surat']; ?></td>
                                <td><?= $d['tujuan']; ?></td>
                                <td><?= $d['perihal']; ?></td>
                                <td><span class="badge bg-light text-dark border"><?= date('d/m/Y', strtotime($d['tgl_kirim'])); ?></span></td>
                                <td class="text-center">
                                    <?php if($d['file_scan'] != ""): 
                                        $file = $d['file_scan'];
                                        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                        $url_hosting = "https://contoh-surat.free.nf/uploads/" . $file;
                                        
                                        if (in_array($ext, ['doc', 'docx', 'xls', 'xlsx'])) {
                                            $link = "https://docs.google.com/viewer?url=" . $url_hosting . "&embedded=true";
                                        } else {
                                            $link = "../uploads/" . $file;
                                        }
                                    ?>
                                        <a href="<?= $link; ?>" target="_blank" class="btn btn-info btn-sm text-white" title="Lihat">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    <?php endif; ?>
                                    
									<a href="javascript:void(0)" onclick="konfirmasiHapus('surat_keluar.php?hapus=<?= $d['id_surat_keluar']; ?>')" class="btn btn-danger btn-sm" title="Hapus">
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

<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content shadow border-0">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-envelope-plus me-2"></i>Tambah Surat Keluar</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">No. Surat</label>
                        <input type="text" name="no_surat" class="form-control" placeholder="Contoh: 123/SK/2024" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tujuan</label>
                        <input type="text" name="tujuan" class="form-control" placeholder="Nama Instansi Penerima" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Perihal</label>
                        <textarea name="perihal" class="form-control" rows="3" placeholder="Isi perihal surat" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tanggal Kirim</label>
                            <input type="date" name="tgl" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">File Scan</label>
                            <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx,.jpg,.png">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan" class="btn btn-primary px-4">Simpan Surat</button>
                </div>
            </form>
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
// Cek jika ada parameter pesan di URL
const urlParams = new URLSearchParams(window.location.search);
if (urlParams.has('pesan')) {
    const pesan = urlParams.get('pesan');
    if (pesan === 'hapus_berhasil') {
        Swal.fire('Terhapus!', 'Data surat telah dihapus.', 'success');
    } else if (pesan === 'simpan_berhasil') {
        Swal.fire('Berhasil!', 'Data surat telah disimpan.', 'success');
    }
}
</script>
</body>
</html>