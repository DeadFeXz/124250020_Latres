<?php


// Cek apakah session sudah aktif, jika belum baru mulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'db_pustaka_digital';

$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8');

// Fungsi untuk generate kode peminjaman otomatis
function generateKodePeminjaman($conn) {
    $query = "SELECT kode_peminjaman FROM peminjaman ORDER BY id DESC LIMIT 1";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $lastCode = $row['kode_peminjaman'];
        $number = (int)substr($lastCode, 3);
        $newNumber = $number + 1;
        return 'PJM' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    } else {
        return 'PJM001';
    }
}

// Fungsi mengambil status stok
function getStatusStok($stok) {
    if ($stok == 0) {
        return '<span class="badge bg-danger-subtle text-danger px-3">Habis</span>';
    } elseif ($stok <= 5) {
        return '<span class="badge bg-warning-subtle text-warning px-3">Menipis</span>';
    } else {
        return '<span class="badge bg-success-subtle text-success px-3">Tersedia</span>';
    }
}

// Fungsi untuk mendapatkan status peminjaman
function getStatusPeminjaman($status) {
    if ($status == 'Dipinjam') {
        return '<span class="badge bg-primary">Dipinjam</span>';
    } else {
        return '<span class="badge bg-success">Dikembalikan</span>';
    }
}
?>