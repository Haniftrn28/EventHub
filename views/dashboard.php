<?php
if (!isset($_SESSION['username'])) {
    header("Location: index.php?action=login");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial Corporate Dashboard - EventHub</title>
    <!-- Memanggil File Bootstrap 5 Asli Lokal -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/dashboard.css?v=1.2" rel="stylesheet">
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-profile">
            <div class="mb-2">
                <svg xmlns="http://w3.org" width="40" height="40" fill="currentColor" class="bi bi-shield-lock-fill text-primary" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M8 0c-.69 0-1.843.265-2.928.56-1.11.3-2.229.655-2.887.87a1.54 1.54 0 0 0-1.044 1.262c-.596 4.477.787 7.795 2.465 9.99a11.8 11.8 0 0 0 2.517 2.453c.386.273.744.482 1.048.625.28.132.581.24.829.24s.548-.108.829-.24a7 7 0 0 0 1.048-.625 11.8 11.8 0 0 0 2.517-2.453c1.678-2.195 3.061-5.513 2.465-9.99a1.54 1.54 0 0 0-1.044-1.263 62 62 0 0 0-2.887-.87C9.843.266 8.69 0 8 0m0 5a1.5 1.5 0 0 1 .5 2.915V9a1.5 1.5 0 0 1-3 0V7.915A1.5 1.5 0 0 1 8 5"/>
                </svg>
            </div>
            <h3>EventHub Admin</h3>
            <p>Role: <?= strtoupper($_SESSION['role']); ?></p>
        </div>
        <ul class="sidebar-menu">
            <li><a href="index.php?action=dashboard" class="active">📊 Analytics Panel</a></li>
            <li><a href="index.php?action=laporan_keuangan">💳 Laporan Keuangan</a></li>
            <li><a href="index.php?action=logout" class="logout">🚪 Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="main-header d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2>Enterprise Resource Overview</h2>
                <span style="font-size: 13px; color: #64748b;">Sistem manajemen terintegrasi pendaftaran event eksekutif</span>
            </div>
            <div class="badge bg-dark px-3 py-2 fs-6">📅 <?= date('d F Y'); ?></div>
        </div>

        <?php if(isset($_SESSION['msg'])): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert" style="background-color: #ecfdf5; color: #065f46; border-left: 5px solid #10b981;">
                💼 <b>Sistem Notifikasi:</b> <?= $_SESSION['msg']; unset($_SESSION['msg']); ?>
            </div>
        <?php endif; ?>

        <div class="info-boxes">
            <div class="card-box bg-navy">
                <div><div class="number"><?= $totalAktif; ?></div><div class="title">Total Peserta Aktif</div></div>
            </div>
            <div class="card-box bg-khaki">
                <div><div class="number">0</div><div class="title">Peserta Tidak Aktif</div></div>
            </div>
            <div class="card-box bg-cyan">
                <div><div class="number">1</div><div class="title">Peserta Baru</div></div>
            </div>
            <div class="card-box bg-red">
                <div><div class="number"><?= $totalEventBulanIni; ?></div><div class="title">Total Event Bulan Ini</div></div>
            </div>
        </div>

        <!-- FORM INPUT / EDIT DATA MANAJEMEN EVENT -->
        <div class="card p-4 shadow-sm mb-4 border-0" style="border-radius: 12px; background-color: white;">
            <h5 class="fw-bold mb-3 text-secondary" style="font-size: 16px;">✏️ Form Input / Update Log Pendaftaran Event</h5>
            <form action="index.php?action=save_event" method="POST" enctype="multipart/form-data" class="row g-3">
                <div class="col-md-2">
                    <label class="form-label fw-semibold small text-muted">ID / NIM</label>
                    <input type="text" name="id_event" value="<?= isset($editData)?$editData['id_event']:'' ?>" class="form-control form-control-sm bg-light" required <?= isset($editData)?'readonly':'' ?>>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small text-muted">NAMA PENDAFTAR</label>
                    <input type="text" name="nama_pendaftar" value="<?= isset($editData)?$editData['nama_pendaftar']:'' ?>" class="form-control form-control-sm bg-light" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small text-muted">NAMA EVENT</label>
                    <input type="text" name="nama_event" value="<?= isset($editData)?$editData['nama_event']:'' ?>" class="form-control form-control-sm bg-light" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold small text-muted">TANGGAL DAFTAR</label>
                    <input type="date" name="tanggal_daftar" value="<?= isset($editData)?$editData['tanggal_daftar']:'' ?>" class="form-control form-control-sm bg-light" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold small text-muted">BUKTI BAYAR</label>
                    <input type="file" name="bukti_bayar" class="form-control form-control-sm bg-light" <?= isset($editData)?'':'required' ?>>
                </div>
                <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-sm fw-bold px-4 text-white" style="background-color: #2563eb;">Simpan Log</button> 
                    <?php if(isset($editData)): ?>
                        <a href="index.php?action=dashboard" class="btn btn-sm btn-secondary fw-bold px-4 ms-2">Batal</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Tabel Manajemen & Fitur Pencarian / Filter -->
        <div class="data-card mb-4">
            <div class="data-card-header d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold text-dark m-0" style="font-size: 18px;">📋 Registrasi & Pendaftaran Anggota</h4>
                <div class="d-flex gap-2">
                    <!-- TOMBOL PDF -->
                    <a href="index.php?action=export_pdf" class="btn btn-danger fw-bold btn-sm shadow-sm px-3">Export PDF Report</a>
                    <!-- Tombol Excel -->
                    <a href="index.php?action=export_excel" class="btn btn-success fw-bold btn-sm shadow-sm px-3">Export Excel Report</a>
                </div>
            </div>

            <!-- Formulir Filter Pencarian Pintar -->
            <div class="mb-4 bg-light p-3 rounded-3 border">
                <form action="index.php" method="GET" class="row g-2 align-items-center">
                    <input type="hidden" name="action" value="dashboard">
                    <div class="col-md-9">
                        <input type="text" name="search" value="<?= isset($_GET['search']) ? $_GET['search'] : ''; ?>" placeholder="Cari nama pendaftar atau jenis kategori event..." class="form-control form-control-sm bg-white border-secondary-subtle">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold">🔍 Filter Pencarian</button>
                    </div>
                </form>
            </div>
            
            <table class="table-data">
                <thead>
                    <tr>
                        <th>NO. TIKET INVOICE</th>
                        <th>NAMA LENGKAP</th>
                        <th>KATEGORI EVENT</th>
                        <th>TANGGAL PENDAFTARAN</th>
                        <th>TARIF TIKET</th>
                        <th>MANAJEMEN AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($events)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Data pendaftar event tidak ditemukan atau keyword tidak cocok.</td></tr>
                    <?php endif; ?>
                    <?php foreach($events as $e): ?>
                    <tr>
                        <td class="fw-bold text-primary"><?= $e['id_event'] ?></td>
                        <td class="fw-semibold"><?= $e['nama_pendaftar'] ?></td>
                        <td><?= $e['nama_event'] ?></td>
                        <td><?= date('d-m-Y', strtotime($e['tanggal_daftar'])) ?></td>
                        <td><span class="badge-active">Rp 150.000</span></td>
                        <td>
                            <!-- Ikon Edit -->
                            <a href="index.php?action=dashboard&edit_id=<?= $e['id_event'] ?>" 
                            class="btn btn-sm p-1 me-2 shadow-sm border border-warning-subtle rounded bg-white" 
                            title="Edit Data">
                                <svg xmlns="http://w3.org" width="16" height="16" fill="#f59e0b" class="bi bi-pencil-square" viewBox="0 0 16 16" style="vertical-align: middle;">
                                    <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                    <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                                </svg>
                            </a>

                            <!-- Ikon Hapus -->
                            <a href="index.php?action=delete_event&id=<?= $e['id_event'] ?>" 
                            onclick="return confirm('Apakah Anda yakin ingin menghapus data log pendaftaran ini?')" 
                            class="btn btn-sm p-1 shadow-sm border border-danger-subtle rounded bg-white" 
                            title="Hapus Data">
                                <svg xmlns="http://w3.org" width="16" height="16" fill="#ef4444" class="bi bi-trash3" viewBox="0 0 16 16" style="vertical-align: middle;">
                                    <path d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47M8 4.5a.5.5 0 0 1 .5.5v8a.5.5 0 0 1-1 0v-8a.5.5 0 0 1 .5-.5"/>
                                </svg>
                            </a>
                        </td>

                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>
