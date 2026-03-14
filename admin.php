<?php
session_start();
require_once 'config/db.php';
require_once 'classes/Model.php';

use Models\PendaftaranModel;
use Models\JadwalModel;

// Validasi Hak Akses
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

 $pendaftaranObj = new PendaftaranModel();
 $jadwalObj = new JadwalModel();

// ==========================================
// LOGIKA AKSI (PROSES)
// ==========================================

// 1. Proses Tambah Pendaftar
if(isset($_POST['btn_tambah_pendaftar'])) {
    $data_baru = [
        'nama'   => $_POST['nama'],
        'alamat' => $_POST['alamat'],
        'hp'     => $_POST['no_hp']
    ];
    $pendaftaranObj->store($data_baru);
    header("Location: admin.php?tab=pendaftaran&msg=Pendaftar berhasil ditambahkan");
    exit;
}

// 2. Proses Aksi Pendaftar (Terima/Tolak/Hapus)
if(isset($_GET['aksi_pendaftar'])) {
    $id = $_GET['id'];
    $aksi = $_GET['aksi_pendaftar'];
    
    if ($aksi == 'terima') $pendaftaranObj->updateStatus($id, 'Diterima');
    elseif ($aksi == 'tolak') $pendaftaranObj->updateStatus($id, 'Ditolak');
    elseif ($aksi == 'hapus') $pendaftaranObj->delete($id);
    
    header("Location: admin.php?tab=pendaftaran");
    exit;
}

// 3. Proses Tambah Jadwal
if(isset($_POST['btn_tambah_jadwal'])) {
    $data = ['kegiatan' => $_POST['kegiatan'], 'hari' => $_POST['hari'], 'waktu' => $_POST['waktu']];
    $jadwalObj->store($data);
    header("Location: admin.php?tab=jadwal");
    exit;
}

// 4. Proses Edit Jadwal
if(isset($_POST['btn_edit_jadwal'])) {
    $id = $_POST['id_jadwal'];
    $data = ['kegiatan' => $_POST['kegiatan'], 'hari' => $_POST['hari'], 'waktu' => $_POST['waktu']];
    $jadwalObj->update($data, $id);
    header("Location: admin.php?tab=jadwal");
    exit;
}

// 5. Proses Hapus Jadwal
if(isset($_GET['hapus_jadwal'])) {
    $jadwalObj->delete($_GET['hapus_jadwal']);
    header("Location: admin.php?tab=jadwal");
    exit;
}

// Ambil Data
 $data_pendaftar = $pendaftaranObj->getAll();
 $data_jadwal = $jadwalObj->getAll();

// Cek tab aktif
 $active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'pendaftaran';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - Sanggar Tabuh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark shadow-sm">
    <div class="container">
        <span class="navbar-brand mb-0 h1">Admin Sanggar Tabuh</span>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container my-4">
    
    <?php if(isset($_GET['msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_GET['msg']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Navigasi Tab -->
    <ul class="nav nav-tabs">
        <li class="nav-item">
            <a class="nav-link <?= ($active_tab == 'pendaftaran') ? 'active' : '' ?>" href="admin.php?tab=pendaftaran">
                <i class="fas fa-users"></i> Pendaftaran Anggota
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= ($active_tab == 'jadwal') ? 'active' : '' ?>" href="admin.php?tab=jadwal">
                <i class="fas fa-calendar-alt"></i> Manajemen Jadwal
            </a>
        </li>
    </ul>

    <!-- ================= KONTEN PENDAFTARAN ================= -->
    <?php if($active_tab == 'pendaftaran'): ?>
    
    <div class="card shadow border-top-0 rounded-0">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-3">
                <h4>Daftar Pendaftar</h4>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahPendaftar">
                    <i class="fas fa-plus"></i> Tambah Manual
                </button>
            </div>

            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th><th>Nama</th><th>Alamat</th><th>No HP</th><th>Status</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($data_pendaftar as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                        <td><?= htmlspecialchars($row['alamat']) ?></td>
                        <td><?= htmlspecialchars($row['no_hp']) ?></td>
                        <td>
                            <?php 
                                $b = 'bg-warning text-dark';
                                if($row['status']=='Diterima') $b = 'bg-success';
                                if($row['status']=='Ditolak') $b = 'bg-danger';
                            ?>
                            <span class="badge <?= $b ?>"><?= $row['status'] ?></span>
                        </td>
                        <td>
                            <?php if($row['status'] == 'Menunggu'): ?>
                                <a href="?aksi_pendaftar=terima&id=<?= $row['id'] ?>&tab=pendaftaran" class="btn btn-success btn-sm"><i class="fas fa-check"></i></a>
                                <a href="?aksi_pendaftar=tolak&id=<?= $row['id'] ?>&tab=pendaftaran" class="btn btn-warning btn-sm"><i class="fas fa-times"></i></a>
                            <?php endif; ?>
                            <a href="?aksi_pendaftar=hapus&id=<?= $row['id'] ?>&tab=pendaftaran" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Tambah Pendaftar -->
    <div class="modal fade" id="modalTambahPendaftar">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-primary text-white"><h5 class="modal-title">Tambah Pendaftar</h5></div>
          <form method="POST">
            <div class="modal-body">
              <div class="mb-3"><label>Nama</label><input type="text" name="nama" class="form-control" required></div>
              <div class="mb-3"><label>Alamat</label><textarea name="alamat" class="form-control" required></textarea></div>
              <div class="mb-3"><label>No HP</label><input type="text" name="no_hp" class="form-control" required></div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
              <button type="submit" name="btn_tambah_pendaftar" class="btn btn-primary">Simpan</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <?php endif; ?>

    <!-- ================= KONTEN JADWAL ================= -->
    <?php if($active_tab == 'jadwal'): ?>

    <div class="card shadow border-top-0 rounded-0">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-3">
                <h4>Daftar Jadwal Latihan</h4>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahJadwal">
                    <i class="fas fa-plus"></i> Tambah Jadwal
                </button>
            </div>

            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th><th>Kegiatan</th><th>Hari</th><th>Waktu</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($data_jadwal as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['kegiatan']) ?></td>
                        <td><?= htmlspecialchars($row['hari']) ?></td>
                        <td><?= htmlspecialchars($row['waktu']) ?></td>
                        <td>
                            <button class="btn btn-warning btn-sm" onclick="editJadwal('<?= $row['id'] ?>', '<?= htmlspecialchars($row['kegiatan']) ?>', '<?= $row['hari'] ?>', '<?= $row['waktu'] ?>')">
                                <i class="fas fa-edit"></i>
                            </button>
                            <a href="?hapus_jadwal=<?= $row['id'] ?>&tab=jadwal" class="btn btn-danger btn-sm" onclick="return confirm('Hapus jadwal?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Tambah Jadwal -->
    <div class="modal fade" id="modalTambahJadwal">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-primary text-white"><h5 class="modal-title">Tambah Jadwal</h5></div>
          <form method="POST">
            <div class="modal-body">
              <div class="mb-3"><label>Kegiatan</label><input type="text" name="kegiatan" class="form-control" required></div>
              <div class="mb-3">
                  <label>Hari</label>
                  <select name="hari" class="form-control" required>
                      <option>Senin</option><option>Selasa</option><option>Rabu</option>
                      <option>Kamis</option><option>Jumat</option><option>Sabtu</option><option>Minggu</option>
                  </select>
              </div>
              <div class="mb-3"><label>Waktu</label><input type="text" name="waktu" class="form-control" placeholder="08:00 - 10:00" required></div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
              <button type="submit" name="btn_tambah_jadwal" class="btn btn-primary">Simpan</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Modal Edit Jadwal -->
    <div class="modal fade" id="modalEditJadwal">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-warning"><h5 class="modal-title">Edit Jadwal</h5></div>
          <form method="POST">
            <input type="hidden" name="id_jadwal" id="edit_id">
            <div class="modal-body">
              <div class="mb-3"><label>Kegiatan</label><input type="text" name="kegiatan" id="edit_kegiatan" class="form-control" required></div>
              <div class="mb-3">
                  <label>Hari</label>
                  <select name="hari" id="edit_hari" class="form-control" required>
                      <option>Senin</option><option>Selasa</option><option>Rabu</option>
                      <option>Kamis</option><option>Jumat</option><option>Sabtu</option><option>Minggu</option>
                  </select>
              </div>
              <div class="mb-3"><label>Waktu</label><input type="text" name="waktu" id="edit_waktu" class="form-control" required></div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
              <button type="submit" name="btn_edit_jadwal" class="btn btn-warning">Update</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function editJadwal(id, kegiatan, hari, waktu) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_kegiatan').value = kegiatan;
        document.getElementById('edit_hari').value = hari;
        document.getElementById('edit_waktu').value = waktu;
        new bootstrap.Modal(document.getElementById('modalEditJadwal')).show();
    }
</script>
</body>
</html>