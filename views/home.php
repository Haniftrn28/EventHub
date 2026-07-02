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
    <title>Portal Peserta - EventHub</title>
    <!-- Memanggil File Bootstrap 5 Asli Lokal -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <!-- Memanggil File CSS Terpisah Khusus Home (Versi v=2.1 untuk memutus cache lama) -->
    <link href="assets/css/home.css?v=2.1" rel="stylesheet">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow py-3">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center fs-4" href="#">
                <svg xmlns="http://w3.org" width="26" height="26" fill="currentColor" class="bi bi-ticket-perforated-fill text-white me-2" viewBox="0 0 16 16" style="transform: rotate(-10deg);">
                    <path d="M0 4.5A1.5 1.5 0 0 1 1.5 3h13A1.5 1.5 0 0 1 16 4.5V6a.5.5 0 0 1-.5.5 1.5 1.5 0 0 0 0 3 .5.5 0 0 1 .5.5v1.5a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 11.5V10a.5.5 0 0 1 .5-.5 1.5 1.5 0 0 0 0-3A.5.5 0 0 1 0 6zm4-1v1h1v-1zm1 3v1h1v-1zm7 0v1h1v-1zm-3 3v1h1v-1zm-3 0v1h1v-1zm-1-3v1h1v-1zm8 3v1h1v-1zm-9 3v1h1v-1zm5-9v1h1v-1zm1 3v1h1v-1z"/>
                </svg>
                EventHub Portal
            </a>
            <div class="navbar-text fw-medium">
                ✨ Halo, <b><?= $_SESSION['username']; ?></b> 
                <span class="badge bg-white text-primary ms-1 px-2 py-1 text-uppercase shadow-sm" style="font-size: 10px; font-weight: 800;">Peserta</span>
                <a href="index.php?action=logout" class="btn btn-sm btn-danger fw-bold ms-3 px-3 shadow-sm rounded-pill">🚪 Keluar</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-5">
        
        <!-- Notifikasi Sukses Daftar -->
        <?php if(isset($_SESSION['msg'])): ?>
            <div class="alert alert-success shadow-sm mb-4 py-2 small fw-bold" role="alert" style="background-color: #e6fcf5; color: #0ca678; border-left: 5px solid #0ca678;">
                🎉 Sukses: <?= $_SESSION['msg']; unset($_SESSION['msg']); ?>
            </div>
        <?php endif; ?>

        <!-- Welcome -->
        <div class="p-4 welcome-banner shadow-sm mb-4">
            <h2 class="fw-bold text-dark m-0 d-flex align-items-center">🚀 Dashboard Eksplorasi Event</h2>
            <p class="text-muted m-0 mt-1 small">Selamat bergabung di platform keanggotaan! Di bawah ini adalah pusat pengelolaan dan penambahan kepesertaan kelas program event Anda.</p>
        </div>

                <!-- GABUNG PROGRAM EVENT BARU (On-Going Event) -->
        <div class="card p-4 shadow-sm mb-5 border-0 card-registration-box">
            <h5 class="fw-bold text-primary mb-3 d-flex align-items-center">
                <span class="me-2">⚡</span> Gabung Program Event Baru (On-Going Event)
            </h5>
            <form action="index.php?action=save_event" method="POST" class="row g-3">
                
                <!-- FIX UTAMA: Menggunakan input hidden yang bersih tanpa mencetak teks error -->
                <input type="hidden" name="id_event" value="<?= time(); ?>">
                
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">NAMA LENGKAP ANDA</label>
                    <input type="text" name="nama_pendaftar" value="<?= isset($_SESSION['username']) ? $_SESSION['username'] : 'Peserta'; ?>" class="form-control form-control-sm bg-light" readonly required>
                </div>
                <div class="col-md-5">
                    <label class="form-label small fw-bold text-secondary">PILIH EVENT YANG AKAN DATANG</label>
                    <select name="nama_event" class="form-select form-select-sm bg-light" required>
                        <option value="" disabled selected>-- Pilih Event On-Going Tersedia --</option>
                        <option value="National Hackathon Challenge 2026">🏆 National Hackathon Challenge (15 Juli 2026)</option>
                        <option value="Masterclass Cloud Architecture">☁️ Masterclass Cloud Architecture (12 Agustus 2026)</option>
                        <option value="UI/UX Design Intensive Bootcamp">🎨 UI/UX Design Intensive Bootcamp (05 September 2026)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-secondary">TANGGAL SUBMIT</label>
                    <input type="date" name="tanggal_daftar" value="<?= date('Y-m-d'); ?>" class="form-control form-control-sm bg-light" required>
                </div>
                <div class="col-12 mt-3 text-end">
                    <button type="submit" class="btn btn-primary btn-sm px-4 fw-bold shadow-sm rounded-3">➔ Kirim Form Pendaftaran</button>
                </div>
            </form>
        </div>

        <h4 class="fw-bold text-primary mb-4 d-flex align-items-center">
            <span class="me-2">📋</span> Riwayat & Katalog Informasi Keterlibatan Event Anda
        </h4>
        
        <div class="row g-4 mb-5">
            <?php if(empty($events)): ?>
                <div class="col-12 text-center py-5 bg-white rounded-3 shadow-sm">
                    <p class="text-muted m-0">Belum ada daftar riwayat pendaftaran aktif untuk saat ini. Yuk daftar lewat form di atas! 🙌</p>
                </div>
            <?php else: ?>
                <?php foreach($events as $e): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card event-card shadow-sm h-100 p-4">
                            
                            <!-- AREA UTAMA TANGGAL & IKON KALENDER KALKULASI KELAS KUSTOM CSS -->
                            <div class="mb-3">
                                <span class="badge-tanggal-custom">
                                    <svg xmlns="http://w3.org" width="13" height="13" fill="currentColor" class="bi bi-calendar3" viewBox="0 0 16 16">
                                        <path d="M14 0H2a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2M1 3.857C1 3.384 1.448 3 2 3h12c.552 0 1 .384 1 .857v10.286c0 .473-.448.857-1 .857H2c-.552 0-1-.384-1-.857z"/>
                                        <path d="M6.5 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2"/>
                                    </svg>
                                    Terdaftar: <?= date('d-m-Y', strtotime($e['tanggal_daftar'])) ?>
                                </span>
                            </div>
                            
                            <h5 class="fw-bold text-dark mb-2" style="line-height: 1.4; color: #1e293b !important;"><?= $e['nama_event'] ?></h5>
                            <p class="text-secondary small mb-4">Atas Nama: <b class="text-primary"><?= $e['nama_pendaftar'] ?></b></p>
                            
                            <div class="border-top pt-3 mt-auto d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="text-muted d-block mb-1" style="font-size: 10px; font-weight: 700; letter-spacing: 0.5px;">STATUS LOG</span>
                                    <span class="text-success small fw-bold d-flex align-items-center">
                                        <span class="me-1">✓</span> Terverifikasi
                                    </span>
                                </div>
                                <span class="badge-verified shadow-sm">Paid</span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
