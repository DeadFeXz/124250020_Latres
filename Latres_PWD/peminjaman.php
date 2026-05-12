<?php
require_once 'config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// ========== PROSES TAMBAH PEMINJAMAN ==========
if (isset($_POST['tambah_peminjaman'])) {
    
    $kode_peminjam = mysqli_real_escape_string($conn, $_POST['kode_peminjam']);
    $nama_peminjam = mysqli_real_escape_string($conn, $_POST['nama_peminjam']);
    $id_buku = (int)$_POST['id_buku'];
    $tanggal_peminjaman = mysqli_real_escape_string($conn, $_POST['tanggal_peminjaman']);
    $tanggal_pengembalian = mysqli_real_escape_string($conn, $_POST['tanggal_pengembalian']);
    
    $cekStok = mysqli_query($conn, "SELECT * FROM buku WHERE id = $id_buku AND stok > 0");
    
    if (mysqli_num_rows($cekStok) > 0) {
        $buku = mysqli_fetch_assoc($cekStok);
        $judul_buku = $buku['judul_buku'];
        
        // Kode transaksi otomatis untuk database 
        $kode_transaksi = "TRX-" . strtoupper(substr(md5(time()), 0, 5));
        
        mysqli_query($conn, "UPDATE buku SET stok = stok - 1 WHERE id = $id_buku");
        
        // Query disesuaikan untuk menyimpan kode_peminjam dari form
        $query = "INSERT INTO peminjaman (kode_peminjaman, nama_peminjam, id_buku, judul_buku, tanggal_peminjaman, tanggal_pengembalian, status) 
                  VALUES ('$kode_peminjam', '$nama_peminjam', $id_buku, '$judul_buku', '$tanggal_peminjaman', '$tanggal_pengembalian', 'Dipinjam')";
        
        mysqli_query($conn, $query);
    }
    header("Location: peminjaman.php");
    exit();
}

// ========== PROSES PENGEMBALIAN ==========
if (isset($_GET['konfirmasi_id'])) {
    $id = (int)$_GET['konfirmasi_id'];
    $res = mysqli_query($conn, "SELECT id_buku FROM peminjaman WHERE id = $id AND status = 'Dipinjam'");
    if ($loan = mysqli_fetch_assoc($res)) {
        $id_buku = $loan['id_buku'];
        mysqli_query($conn, "UPDATE peminjaman SET status = 'Dikembalikan' WHERE id = $id");
        mysqli_query($conn, "UPDATE buku SET stok = stok + 1 WHERE id = $id_buku");
    }
    header("Location: peminjaman.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM peminjaman ORDER BY id DESC");
$resultBuku = mysqli_query($conn, "SELECT * FROM buku WHERE stok > 0 ORDER BY judul_buku");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Peminjaman - Pustaka Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary-dark: #213244;
            --primary-blue: #2a4d87;
            --light-blue: #a4c8ed;
            --light-bg: #f8fafc;
            --btn-gray: #6c757d;
            --btn-blue: #0d6efd;
        }

        body {
            background-color: var(--light-bg);
            font-family: 'Inter', 'Segoe UI', sans-serif;
        }

      
        .navbar {
            background-color: var(--primary-dark) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .user-badge {
            background: rgba(255,255,255,0.1);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
        }

        .main-container {
            max-width: 1100px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .btn-catat {
            background-color: var(--primary-dark);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            float: right;
            margin-bottom: 20px;
        }

        .table thead th {
            background-color: var(--light-blue) !important;
            color: var(--primary-dark);
            padding: 15px;
        }

       
        .modal-content {
            border-radius: 10px;
            border: none;
        }
        .modal-header {
            border-bottom: none;
            justify-content: center;
            padding-top: 30px;
        }
        .modal-title {
            font-size: 1.8rem;
            font-weight: 500;
            color: #333;
        }
        .form-label {
            font-weight: 400;
            color: #444;
            margin-bottom: 8px;
        }
        .form-control, .form-select {
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #dee2e6;
            background-color: #fff;
        }
        .modal-footer {
            border-top: none;
            justify-content: center;
            padding-bottom: 40px;
            gap: 15px;
        }
        .btn-kembali-form {
            background-color: var(--btn-gray);
            color: white;
            padding: 10px 40px;
            border-radius: 8px;
            border: none;
        }
        .btn-simpan-form {
            background-color: var(--btn-blue);
            color: white;
            padding: 10px 40px;
            border-radius: 8px;
            border: none;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php">
                <i class="fas fa-book-reader me-2"></i> PUSTAKA DIGITAL
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="koleksi_buku.php">Koleksi Buku</a></li>
                    <li class="nav-item"><a class="nav-link active fw-bold" href="peminjaman.php">Peminjaman</a></li>
                </ul>
                <div class="d-flex align-items-center">
                    <span class="user-badge text-white me-3">
                        <i class="fas fa-user-circle me-1"></i> <?php echo $_SESSION['username']; ?>
                    </span>
                    <a href="proses/logout.php" class="btn btn-sm btn-outline-light rounded-pill">Logout</a>
                </div>
            </div>
        </div>
    </nav>


    <!-- Mainpage -->
    <div class="container">
        <div class="main-container">
            <h2 class="text-center mb-4 fw-bold">Database Peminjaman</h2>
            
            <button class="btn btn-catat" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fas fa-plus me-1"></i> Catat Peminjaman
            </button>

            <div class="table-responsive" style="clear: both;">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Peminjam</th>
                            <th>Nama Peminjam</th>
                            <th>Judul Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $row['kode_peminjaman']; ?></td>
                            <td><?= htmlspecialchars($row['nama_peminjam']); ?></td>
                            <td><?= htmlspecialchars($row['judul_buku']); ?></td>
                            <td><?= $row['tanggal_peminjaman']; ?></td>
                            <td><span class="badge <?= $row['status']=='Dipinjam'?'bg-warning':'bg-success' ?>"><?= $row['status']; ?></span></td>
                            <td>
                                <?php if($row['status'] == 'Dipinjam'): ?>
                                    <a href="peminjaman.php?konfirmasi_id=<?= $row['id']; ?>" class="btn btn-sm btn-info text-white">Kembalikan</a>
                                <?php else: ?>
                                    <span class="text-muted small">Selesai</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Form Peminjaman  -->
    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title">Form Data Peminjaman</h1>
                </div>
                <form method="POST">
                    <div class="modal-body px-5">
                        <div class="mb-4">
                            <label class="form-label">Kode Peminjam</label>
                            <input type="text" name="kode_peminjam" class="form-control" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Nama Peminjam</label>
                            <input type="text" name="nama_peminjam" class="form-control" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Pilih Buku</label>
                            <select name="id_buku" class="form-select" required>
                                <option selected disabled>Pilih Buku Tersedia</option>
                                <?php mysqli_data_seek($resultBuku, 0); while($b = mysqli_fetch_assoc($resultBuku)): ?>
                                    <option value="<?= $b['id'] ?>"><?= $b['judul_buku'] ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Tanggal Pinjam</label>
                                <input type="date" name="tanggal_peminjaman" class="form-control" value="<?= date('Y-m-d') ?>">
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Tanggal Kembali</label>
                                <input type="date" name="tanggal_pengembalian" class="form-control" value="<?= date('Y-m-d', strtotime('+7 days')) ?>">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-kembali-form" data-bs-dismiss="modal">Kembali</button>
                        <button type="submit" name="tambah_peminjaman" class="btn-simpan-form">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>