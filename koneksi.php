
<?php
class Database {
    private $host = "sql307.infinityfree.com"; 
    private $user = "if0_41890093";           
    private $pass = "tugasUAS";           
    private $db   = "if0_41890093_tjatat";     
    protected $conn; // Harus protected agar class anak bisa pakai

    public function setDbName($nama_baru) { $this->db = $nama_baru; }
    public function getDbName() { return $this->db; }

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->db);
        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
    }
}

class Auth extends Database {
    public function cekLogin($username, $password) {
        $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
        $result = $this->conn->query($query);
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return false;
    }
}

class InfoManager extends Database {
    public function getSemuaInfo() {
        return $this->conn->query("SELECT * FROM informasi ORDER BY id DESC");
    }
    public function tambahInfo($judul, $deskripsi, $file) {
        $namaFoto = (isset($file['name']) && $file['name'] != "") ? time()."_".$file['name'] : null;
        if($namaFoto) move_uploaded_file($file['tmp_name'], 'uploads/'.$namaFoto);
        return $this->conn->query("INSERT INTO informasi (judul, deskripsi, foto, tanggal) VALUES ('$judul', '$deskripsi', '$namaFoto', NOW())");
    }
    public function hapusInfo($id) {
        return $this->conn->query("DELETE FROM informasi WHERE id = $id");
    }
}

class AbsenManager extends Database {
    public function kirimAbsen($username, $keterangan) {
        return $this->conn->query("INSERT INTO absensi (username, keterangan, jam_absen) VALUES ('$username', '$keterangan', NOW())");
    }
    public function getRekapAbsen() {
        $hari = date('Y-m-d');
        return $this->conn->query("SELECT * FROM absensi WHERE DATE(jam_absen) = '$hari' ORDER BY jam_absen DESC");
    }
}
?>