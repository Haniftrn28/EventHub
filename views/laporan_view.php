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
    <title>Laporan Keuangan - EventHub</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/dashboard.css?v=1.2" rel="stylesheet">
</head>
<body>

    <!-- Sidebar  -->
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
            <!-- Navigasi antar rute controller -->
            <li><a href="index.php?action=dashboard">📊 Analytics Panel</a></li>
            <li><a href="index.php?action=laporan_keuangan" class="active">💳 Laporan Keuangan</a></li>
            <li><a href="index.php?action=logout" class="logout">🚪 Terminate Session</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="main-header d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2>Financial Audit Logs</h2>
                <span style="font-size: 13px; color: #64748b;">Laporan rincian omset kotor dan akumulasi keuntungan bersih EventHub</span>
            </div>
            <div class="badge bg-dark px-3 py-2 fs-6">📅 <?= date('d F Y'); ?></div>
        </div>

        <!-- Modul Utama Finansial -->
        <div class="card p-4 shadow-sm border-0 rounded-3 bg-white">
            <div class="border-bottom pb-3 mb-4">
                <h4 class="fw-bold text-dark m-0 text-uppercase" style="font-size: 16px; letter-spacing: 0.5px;">📈 Ikhtisar Laba Rugi Eksekutif</h4>
                <p class="text-muted small mb-0 mt-1">Laporan arus kas masuk otomatis dihitung berdasarkan kuantitas verifikasi log sistem.</p>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-3 border-start border-primary border-5 bg-white shadow-sm">
                        <div class="text-muted small fw-semibold text-uppercase mb-1">Kuantitas Tiket Terjual</div>
                        <h2 class="fw-bold text-dark"><?= $totalAktif; ?> <span class="fs-6 text-muted fw-normal">Pendaftar</span></h2>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-3 border-start border-warning border-5 bg-white shadow-sm">
                        <div class="text-muted small fw-semibold text-uppercase mb-1">Total Pendapatan Kotor</div>
                        <h2 class="fw-bold text-primary">Rp <?= number_format($omsetKotor, 0, ',', '.'); ?></h2>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-3 border-start border-success border-5 bg-white shadow-sm">
                        <div class="text-muted small fw-semibold text-uppercase mb-1">Total Laba Bersih (70%)</div>
                        <h2 class="fw-bold text-success">Rp <?= number_format($untungBersih, 0, ',', '.'); ?></h2>
                    </div>
                </div>
            </div>

            <div class="alert alert-info border-0 rounded-3 small text-dark mb-0 shadow-sm" role="alert">
                ℹ️ <b>Keterangan Audit:</b> Penentuan margin keuntungan menggunakan ketetapan rasio operasional 70:30 (70% alokasi keuntungan bersih korporasi, 30% alokasi pembiayaan sewa server lokal & infrastruktur event).
            </div>
        </div>
    </div>

</body>
</html>

