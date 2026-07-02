<?php
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php?action=login");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan PDF - EventHub</title>
    <!-- Memanggil File Bootstrap 5 Lokal asli -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: white; font-family: 'Segoe UI', sans-serif; color: #000; }
        .table th { background-color: #f8fafc !important; color: #000 !important; }
        /* Menyembunyikan tombol cetak saat proses print PDF berlangsung */
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="p-5">

    <!-- Tombol Navigasi Kontrol Atas -->
    <div class="no-print d-flex justify-content-between mb-4 bg-light p-3 rounded border">
        <a href="index.php?action=dashboard" class="btn btn-secondary btn-sm fw-bold">⬅️ Kembali ke Dashboard</a>
        <button onclick="window.print()" class="btn btn-danger btn-sm fw-bold">🖨️ Cetak / Simpan ke PDF Sekarang</button>
    </div>

    <!-- Header Dokumen Cetak Resmi -->
    <div class="text-center mb-5 border-bottom pb-3">
        <h2 class="fw-bold m-0 text-uppercase" style="letter-spacing: 1px;">EventHub Enterprise</h2>
        <p class="text-muted m-0 small mt-1">Laporan Konsolidasi Data Registrasi & Pendaftaran Anggota Event</p>
        <div class="text-end small fw-bold mt-3" style="font-size: 12px;">Tanggal Dokumen: <?= date('d F Y'); ?></div>
    </div>

    <!-- Tabel Data Utama Laporan -->
    <table class="table table-bordered table-striped align-middle" style="font-size: 13px;">
        <thead class="table-light text-uppercase">
            <tr>
                <th>ID / NIM Mahasiswa</th>
                <th>Nama Lengkap Peserta</th>
                <th>Kategori Nama Event</th>
                <th>Tanggal Pendaftaran</th>
                <th>Tarif Registrasi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($events as $e): ?>
            <tr>
                <td class="fw-bold"><?= $e['id_event'] ?></td>
                <td class="fw-semibold"><?= $e['nama_pendaftar'] ?></td>
                <td><?= $e['nama_event'] ?></td>
                <td><?= date('d-m-Y', strtotime($e['tanggal_daftar'])) ?></td>
                <td>Rp 150.000</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Footer Tanda Tangan Dokumen -->
    <div class="row mt-5 pt-4">
        <div class="col-8"></div>
        <div class="col-4 text-center">
            <p class="mb-5 small fw-semibold text-uppercase text-muted">Mengetahui,<br>Administrator  Utama</p>
            <p class="fw-bold text-decoration-underline m-0"><?= strtoupper($_SESSION['username']); ?></p>
            <span class="text-muted small d-block" style="font-size: 11px;">NIM: 251011700443</span>
        </div>
    </div>

    <!-- OTOMATIS MEMBUKA JENDELA SIMPAN PDF SAAT HALAMAN DIMUAT -->
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            // Memberikan jeda sedikit agar layout Bootstrap termuat sempurna sebelum jendela print muncul
            setTimeout(() => {
                window.print();
            }, 500);
        });
    </script>

</body>
</html>
