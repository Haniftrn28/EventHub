<?php
require_once 'models/UserModel.php';
require_once 'models/EventModel.php';

class EventController {
    private $userModel;
    private $eventModel;

    public function __construct() {
        $this->userModel = new UserModel();
        $this->eventModel = new EventModel();
    }

    public function handleRequest($action) {
        switch ($action) {
            case 'login':
                require_once 'views/login.php';
                break;
            case 'register':
                require_once 'views/register.php';
                break;
            case 'register_process':
                if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                    $id = $_POST['id_nim']; 
                    $username = $_POST['username'];
                    $password = $_POST['password'];
                    
                    $this->userModel->register($id, $username, $password);
                    $msg = "Registrasi sukses dengan NIM " . $id . "! Silakan Login.";
                    require_once 'views/register.php';
                }
                break;

            case 'login_process':
                $user = $this->userModel->login($_POST['username'], $_POST['password']);
                if ($user) {
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];
                    
                    // PENGAMAN & PENGARAH ROLE: 
                    // Jika kata 'admin' ada di dalam kolom role database, langsung lempar ke dashboard
                    if (trim(strtolower($user['role'])) == 'admin') {
                        header("Location: index.php?action=dashboard");
                    } else {
                        header("Location: index.php?action=home");
                    }
                    exit; // Wajib diberi exit agar proses pengalihan halaman langsung dieksekusi
                } else {
                    $error = "Username atau password salah!";
                    require_once 'views/login.php';
                }
            break;

            case 'dashboard':
                if (!isset($_SESSION['role']) || trim(strtolower($_SESSION['role'])) != 'admin') { 
                    header("Location: index.php?action=login"); 
                    exit; 
                }
                if (isset($_GET['edit_id'])) { $editData = $this->eventModel->getById($_GET['edit_id']); }
                
                $search = isset($_GET['search']) ? $_GET['search'] : '';
                $events = $this->eventModel->getAll($search);
                
                $totalAktif = $this->eventModel->countActivePeserta();
                $totalEventBulanIni = $this->eventModel->countTotalEventBulanIni();
                require_once 'views/dashboard.php';
                break;
            
            case 'laporan_keuangan':
                if (!isset($_SESSION['role']) || trim(strtolower($_SESSION['role'])) != 'admin') { 
                    header("Location: index.php?action=login"); 
                    exit; 
                }
                // Mengambil nilai kalkulasi dari model khusus keuangan
                $totalAktif = $this->eventModel->countActivePeserta();
                $omsetKotor = $this->eventModel->getGrossRevenue();
                $untungBersih = $this->eventModel->getNetProfit();
                
                // Melempar ke file tampilan khusus keuangan
                require_once 'views/laporan_view.php';
                break;

                case 'home':
                if (!isset($_SESSION['username'])) { 
                    header("Location: index.php?action=login"); 
                    exit; 
                }
                
                // FILTER PRIVASI: Mengambil data pendaftar yang namanya PERSIS dengan username session aktif
                $namaUserSekarang = $_SESSION['username'];
                $events = $this->eventModel->getAll($namaUserSekarang);
                
                require_once 'views/home.php';
                break;

                case 'save_event':
                $id = $_POST['id_event']; 
                $nama = $_POST['nama_pendaftar']; 
                $event = $_POST['nama_event']; 
                $tgl = $_POST['tanggal_daftar'];
                
                // Menangani upload bukti bayar (Default gambar dummy jika didaftarkan langsung oleh user)
                $bukti = isset($_FILES['bukti_bayar']['name']) ? $_FILES['bukti_bayar']['name'] : 'bukti_user.jpg';
                if (isset($_FILES['bukti_bayar']['name']) && $_FILES['bukti_bayar']['name'] != '') {
                    $target = "uploads/" . basename($bukti);
                    move_uploaded_file($_FILES['bukti_bayar']['tmp_name'], $target);
                }
                
                // Proses Simpan Data Ke Database via Model OOP
                if ($this->eventModel->getById($id)) { 
                    $this->eventModel->update($id, $nama, $event, $tgl, $bukti); 
                } else { 
                    $this->eventModel->create($id, $nama, $event, $tgl, $bukti); 
                }
                
                $_SESSION['msg'] = "Pendaftaran event baru berhasil diproses!";
                
                // PENGALIHAN RUTE BERDASARKAN ROLE:
                // Jika yang mendaftar adalah admin kembali ke dashboard, jika user kembali ke home
                if ($_SESSION['role'] == 'admin') {
                    header("Location: index.php?action=dashboard");
                } else {
                    header("Location: index.php?action=home");
                }
                exit;
                break;

            case 'delete_event':
                $this->eventModel->delete($_GET['id']);
                $_SESSION['msg'] = "Data berhasil dihapus!";
                header("Location: index.php?action=dashboard");
                break;
            case 'export_excel':
                header("Content-Type: application/vnd.ms-excel");
                header("Content-Disposition: attachment; filename=Laporan_Pendaftaran_Event.xls");
                $events = $this->eventModel->getAll();
                echo "<table border='1'><tr><th>ID / NIM</th><th>Nama Pendaftar</th><th>Nama Event</th><th>Tanggal Daftar</th></tr>";
                foreach($events as $e) { echo "<tr><td>'".$e['id_event']."</td><td>".$e['nama_pendaftar']."</td><td>".$e['nama_event']."</td><td>".$e['tanggal_daftar']."</td></tr>"; }
                echo "</table>";
                break;
            case 'logout':
                session_destroy();
                header("Location: index.php");
            break;

            case 'export_pdf':
                if (!isset($_SESSION['role']) || trim(strtolower($_SESSION['role'])) != 'admin') { 
                    header("Location: index.php?action=login"); 
                    exit; 
                }
                // Ambil semua data event dari model
                $events = $this->eventModel->getAll();
                // Lempar ke halaman cetak khusus PDF
                require_once 'views/pdf_view.php';
            break;

        }
    }
}
?>
