<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
require_once 'config/database.php';



// Pesan notifikasi
$message = '';
$messageType = '';
if (isset($_GET['msg'])) {
    $messages = [
        'add_success'    => ['Buku berhasil ditambahkan!', 'success'],
        'edit_success'   => ['Buku berhasil diupdate!', 'success'],
        'delete_success' => ['Buku berhasil dihapus!', 'success'],
        'kode_exists'    => ['Kode buku sudah ada!', 'danger'],
        'error'          => ['Terjadi kesalahan!', 'danger']
    ];
    if (array_key_exists($_GET['msg'], $messages)) {
        $message = $messages[$_GET['msg']][0];
        $messageType = $messages[$_GET['msg']][1];
    }
}

$query = "SELECT * FROM buku ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Buku - Pustaka Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary-dark: #213244;
            --primary-blue: #2a4d87;
            --accent-blue: #6b8bb9;
            --light-bg: #f8fafc;
        }

        body { background-color: var(--light-bg); font-family: 'Inter', sans-serif; }
     
        .navbar {
            background-color: var(--primary-dark) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 1px;
        }

      
        .welcome-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            background: white;
            overflow: hidden;
        }

       
        .accent-bar {
            height: 5px;
            display: flex;
        }
        .bar { flex: 1; }
        
        .card { border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        
        .table thead { background-color: #f1f5f9; }
        .table thead th { 
            color: var(--primary-dark); 
            font-weight: 600; 
            text-transform: uppercase; 
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            border: none;
        }

        .btn-add { background-color: var(--primary-blue); color: white; border-radius: 8px; font-weight: 600; }
        .btn-add:hover { background-color: var(--primary-dark); color: white; }

        .action-btns .btn { border-radius: 8px; margin: 0 2px; }
        
       
        .modal-content { border: none; border-radius: 20px; }
        .modal-header { border-bottom: 1px solid #f1f5f9; padding: 25px; }
        .form-control { border-radius: 10px; padding: 10px 15px; background: #fcfdfe; }
    </style>
</head>
<body>

   <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-book-reader me-2"></i> PUSTAKA DIGITAL
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="koleksi_buku.php">Koleksi Buku</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="peminjaman.php">Peminjaman</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center">
                    <span class="user-badge text-white me-3">
                        <i class="fas fa-user-circle me-1"></i> <?php echo $_SESSION['username']; ?>
                    </span>
                    <a href="proses/logout.php" class="btn btn-sm btn-outline-light rounded-pill">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="fas fa-info-circle me-2"></i> <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold" style="color: var(--primary-dark)">Daftar Koleksi</h5>
                <button class="btn btn-add btn-sm px-4" data-bs-toggle="modal" data-bs-target="#tambahModal">
                    <i class="fas fa-plus me-2"></i> Tambah Buku
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Kode</th>
                                <th>Judul Buku</th>
                                <th>Pengarang</th>
                                <th>Kategori</th>
                                <th class="text-center">Stok</th>
                                <th>Status</th>
                                <th class="text-center pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($result) > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td class="ps-4 fw-medium text-secondary"><?php echo htmlspecialchars($row['kode_buku']); ?></td>
                                        <td class="fw-bold"><?php echo htmlspecialchars($row['judul_buku']); ?></td>
                                        <td><?php echo htmlspecialchars($row['pengarang']); ?></td>
                                        <td><span class="text-muted small"><?php echo htmlspecialchars($row['kategori']); ?></span></td>
                                        <td class="text-center"><?php echo $row['stok']; ?></td>
                                        <td><?php echo getStatusStok($row['stok']); ?></td>
                                        <td class="text-center pe-4 action-btns">
                                            <!-- Tombol Edit -->
                                            <button class="btn btn-sm btn-light text-warning" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['id']; ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="proses/hapus_buku.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-light text-danger" onclick="return confirm('Hapus buku ini?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>

                                    <!-- Modal Edit -->
                                    <div class="modal fade" id="editModal<?php echo $row['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-bold">Edit Buku</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form action="proses/edit_buku.php" method="POST">
                                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">Kode Buku</label>
                                                            <input type="text" name="kode_buku" class="form-control" value="<?php echo $row['kode_buku']; ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Judul Buku</label>
                                                            <input type="text" name="judul_buku" class="form-control" value="<?php echo $row['judul_buku']; ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Stok</label>
                                                            <input type="number" name="stok" class="form-control" value="<?php echo $row['stok']; ?>" min="0" required>
                                                        </div>
                                                        <!-- Tambahkan field lain sesuai kebutuhan Kategori)-->
                                                    </div>
                                                    <div class="modal-footer border-0">
                                                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-primary rounded-pill px-4" style="background: var(--primary-blue)">Simpan Perubahan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="text-center py-5 text-muted">Belum ada data tersedia</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah  -->
    <div class="modal fade" id="tambahModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Koleksi Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="proses/tambah_buku.php" method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">KODE BUKU</label>
                            <input type="text" name="kode_buku" class="form-control" placeholder="Contoh: BK001" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">JUDUL BUKU</label>
                            <input type="text" name="judul_buku" class="form-control" placeholder="Masukkan judul lengkap" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">PENGARANG</label>
                                <input type="text" name="pengarang" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">STOK</label>
                                <input type="number" name="stok" class="form-control" min="0" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">KATEGORI</label>
                            <input type="text" name="kategori" class="form-control" placeholder="Fiksi, Edukasi, dll" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4" style="background: var(--primary-blue)">Simpan Buku</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>