<?php
session_start();
require_once 'config/db.php';
require_once 'classes/Model.php';

use Models\PelatihModel;
use Models\PendaftaranModel;

// Inisialisasi Objek
 $pelatihObj = new PelatihModel();
 $pendaftaranObj = new PendaftaranModel();

// Ambil Data
 $pelatih_data = $pelatihObj->getAll();
 $jadwal_data = []; // Query manual sederhana atau buat model baru
 $inventaris_data = []; // Query manual sederhana

 $db = \Config\Database::getConnection();
 $jadwal_stmt = $db->query("SELECT * FROM jadwal");
 $jadwal_data = $jadwal_stmt->fetchAll(\PDO::FETCH_ASSOC);

 $inv_stmt = $db->query("SELECT * FROM inventaris");
 $inventaris_data = $inv_stmt->fetchAll(\PDO::FETCH_ASSOC);

// Proses Pendaftaran
if(isset($_POST['daftar'])) {
    $data = [
        'nama' => $_POST['nama'],
        'alamat' => $_POST['alamat'],
        'hp' => $_POST['no_hp']
    ];
    if($pendaftaranObj->store($data)) {
        echo "<script>alert('Pendaftaran Berhasil!'); window.location='index.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sanggar Tabuh</title>
    <link rel="stylesheet" href="style.css">
    <!-- Point (j): External Library CSS Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="#">Sanggar Tabuh</a>
    <div class="ml-auto">
        <?php if(isset($_SESSION['user'])): ?>
            <span class="text-white mr-3">Halo, <?= $_SESSION['user']['username'] ?></span>
            <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
        <?php else: ?>
            <a href="login.php" class="btn btn-light btn-sm">Login Admin</a>
        <?php endif; ?>
    </div>
  </div>
</nav>

<div class="container mt-5">
    <!-- Point (c): Interface Input/Output -->
    
    <!-- Section Pelatih -->
    <h3>Data Pelatih</h3>
    <div class="row">
        <?php 
        // Point (d): Pengulangan
        foreach($pelatih_data as $p): ?>
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title"><?= $p['nama'] ?></h5>
                    <p class="card-text">Keahlian: <?= $p['keahlian'] ?></p>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Section Jadwal -->
    <h3>Jadwal Latihan</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Kegiatan</th><th>Hari</th><th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($jadwal_data as $j): ?>
            <tr>
                <td><?= $j['kegiatan'] ?></td>
                <td><?= $j['hari'] ?></td>
                <td><?= $j['waktu'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Section Inventaris -->
    <h3>Inventaris Gambelan</h3>
    <div class="row">
        <?php foreach($inventaris_data as $i): ?>
        <div class="col-md-3">
            <div class="card">
                <!-- Point (g): Membaca data media penyimpan (gambar) -->
                <img src="<?= $i['gambar'] ?>" class="card-img-top" alt="<?= $i['nama_alat'] ?>" style="height:150px; object-fit:cover;">
                <div class="card-body">
                    <p><?= $i['nama_alat'] ?></p>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Form Pendaftaran -->
    <h3 class="mt-5">Formulir Pendaftaran Anggota Baru</h3>
    <div class="card p-4 bg-light">
        <form method="POST" action="">
            <div class="mb-3">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" required></textarea>
            </div>
            <div class="mb-3">
                <label>No HP</label>
                <input type="text" name="no_hp" class="form-control" required>
            </div>
            <button type="submit" name="daftar" class="btn btn-success">Daftar Sekarang</button>
        </form>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>