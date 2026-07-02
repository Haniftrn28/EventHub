<?php
require_once 'config/Database.php';

class EventModel extends Database {
    
    // 1. Ambil Semua Data (READ) & SEARCHING
    public function getAll($search = '') {
        if ($search != '') {
            // Mencari berdasarkan nama pendaftar atau nama event
            $stmt = $this->conn->prepare("SELECT * FROM events WHERE nama_pendaftar LIKE ? OR nama_event LIKE ?");
            $querySearch = "%$search%";
            $stmt->bind_param("ss", $querySearch, $querySearch);
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        } else {
            return $this->conn->query("SELECT * FROM events")->fetch_all(MYSQLI_ASSOC);
        }
    }

    // 2. Ambil Data Berdasarkan ID untuk Fitur EDIT
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM events WHERE id_event = ?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // 3. Tambah Data Baru (CREATE)
    public function create($id, $nama, $event, $tanggal, $bukti) {
        $stmt = $this->conn->prepare("INSERT INTO events (id_event, nama_pendaftar, nama_event, tanggal_daftar, bukti_bayar) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $id, $nama, $event, $tanggal, $bukti);
        return $stmt->execute();
    }

    // 4. Ubah Data (UPDATE)
    public function update($id, $nama, $event, $tanggal, $bukti = null) {
        if ($bukti) {
            $stmt = $this->conn->prepare("UPDATE events SET nama_pendaftar=?, nama_event=?, tanggal_daftar=?, bukti_bayar=? WHERE id_event=?");
            $stmt->bind_param("sssss", $nama, $event, $tanggal, $bukti, $id);
        } else {
            $stmt = $this->conn->prepare("UPDATE events SET nama_pendaftar=?, nama_event=?, tanggal_daftar=? WHERE id_event=?");
            $stmt->bind_param("ssss", $nama, $event, $tanggal, $id);
        }
        return $stmt->execute();
    }

    // 5. Hapus Data (DELETE)
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM events WHERE id_event = ?");
        $stmt->bind_param("s", $id);
        return $stmt->execute();
    }

    // 6. KONTEN STATISTIK: Hitung total peserta aktif
    public function countActivePeserta() {
        return $this->conn->query("SELECT COUNT(*) as total FROM events")->fetch_assoc()['total'];
    }

    // 7. KONTEN STATISTIK: Hitung total event bulan ini
    public function countTotalEventBulanIni() {
        return $this->conn->query("SELECT COUNT(DISTINCT nama_event) as total FROM events WHERE MONTH(tanggal_daftar) = MONTH(CURRENT_DATE())")->fetch_assoc()['total'];
    }

    // 8. MODUL FINANSIAL: Pendapatan Kotor
    public function getGrossRevenue() {
        $totalPeserta = $this->countActivePeserta();
        return $totalPeserta * 150000;
    }

    // 9. MODUL FINANSIAL: Laba Bersih
    public function getNetProfit() {
        $omsetKotor = $this->getGrossRevenue();
        return $omsetKotor * 0.70;
    }
}
?>
