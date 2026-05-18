<?php
session_start();
require_once 'koneksi.php';

// Proteksi Halaman: Cek apakah user sudah login
if (!isset($_SESSION['user'])) { 
    header("Location: login.php"); 
    exit(); 
}

$infoMgr = new InfoManager();
$absenMgr = new AbsenManager();

// Logika 1: Admin menambah informasi baru
if (isset($_POST['kirim_info'])) { 
    $infoMgr->tambahInfo($_POST['judul'], $_POST['deskripsi'], $_FILES['foto']); 
    header("Location: app.php"); 
}

// Logika 2: Admin menghapus informasi
if (isset($_GET['del'])) { 
    $infoMgr->hapusInfo($_GET['del']); 
    header("Location: app.php"); 
}

// Logika 3: Pekerja mengirim absensi
if (isset($_POST['submit_absen'])) { 
    $absenMgr->kirimAbsen($_SESSION['user'], $_POST['keterangan']); 
    header("Location: app.php?status=absen_ok"); 
}

// Ambil data untuk ditampilkan
$dataInfo = $infoMgr->getSemuaInfo();
$dataAbsen = $absenMgr->getRekapAbsen();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workspace | Tjatat.</title>
    <style>
        body { 
            font-family: 'Segoe UI', sans-serif; 
            background: #000080; 
            margin: 0; 
            padding: 20px; 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
        }

        .container { width: 100%; max-width: 600px; }

        .header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            color: white; 
            margin-bottom: 25px; 
            width: 100%;
        }
        .logout { color: #89CFF0; text-decoration: none; font-weight: bold; font-size: 14px; }

        .box { 
            background: white; 
            padding: 25px; 
            border-radius: 20px; 
            color: #333; 
            margin-bottom: 25px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.3); 
        }
        h3 { color: #000080; margin-top: 0; border-bottom: 3px solid #89CFF0; display: inline-block; padding-bottom: 5px; }

        input, textarea, select, button { 
            width: 100%; 
            padding: 12px; 
            margin-top: 10px; 
            border-radius: 10px; 
            border: 1px solid #E3F2FD; 
            box-sizing: border-box; 
        }
        button { background: #000080; color: white; border: none; font-weight: bold; cursor: pointer; transition: 0.3s; }
        button:hover { background: #0D47A1; }

        /* --- STYLING FEED INFORMASI --- */
        .info-card { 
            background: white; 
            border-radius: 20px; 
            overflow: hidden; 
            margin-bottom: 20px; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.2); 
        }
        .info-img { 
            width: 100%; 
            height: auto; /* Foto tampil utuh */
            display: block;
            border-bottom: 1px solid #eee;
        }
        .info-body { padding: 20px; }
        .info-title { font-size: 1.2rem; font-weight: bold; color: #000080; margin: 0; }
        .info-desc { color: #555; margin: 10px 0; line-height: 1.6; }
        
        /* --- STYLING TABEL --- */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { text-align: left; padding: 12px 10px; border-bottom: 1px solid #eee; font-size: 13px; }
        th { background: #F0F9FF; color: #000080; text-transform: uppercase; }
        
        .btn-delete { color: #FF5252; font-size: 11px; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <span>Halo, <b><?= $_SESSION['user'] ?></b> <span style="color:#89CFF0;">[<?= strtoupper($_SESSION['role']) ?>]</span></span>
            <a href="logout.php" class="logout" onclick="return confirm('Keluar dari sistem?')">KELUAR</a>
        </div>

        <?php if ($_SESSION['role'] == 'admin'): ?>
            <div class="box">
                <h3>REKAP PRESENSI PEGAWAI</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Tanggal & Waktu</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($a = $dataAbsen->fetch_assoc()): ?>
                            <tr>
                                <td><?= $a['username'] ?></td>
                                <td><?= date('d M Y, H:i', strtotime($a['jam_absen'])) ?></td>
                                <td><b><?= $a['keterangan'] ?></b></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <div class="box">
                <h3>POSTING INFORMASI</h3>
                <form method="POST" enctype="multipart/form-data">
                    <input type="text" name="judul" placeholder="Judul Pengumuman" required>
                    <textarea name="deskripsi" placeholder="Tulis instruksi atau kabar hari ini..." rows="3"></textarea>
                    <p style="font-size: 11px; color: #777; margin: 10px 0 0;">Upload Foto Kegiatan:</p>
                    <input type="file" name="foto" accept="image/*">
                    <button type="submit" name="kirim_info">PUBLIKASIKAN</button>
                </form>
            </div>
        <?php endif; ?>

        <?php if ($_SESSION['role'] == 'pekerja'): ?>
            <div class="box" style="border-left: 10px solid #89CFF0;">
                <h3>PRESENSI HARIAN</h3>
                <p style="font-size: 13px; color: #666;">Silakan lapor kehadiran Anda hari ini.</p>
                <?php if(isset($_GET['status']) && $_GET['status'] == 'absen_ok'): ?>
                    <p style="color: green; font-weight: bold; font-size: 13px;">✓ Presensi berhasil dikirim!</p>
                <?php endif; ?>
                <form method="POST">
                    <select name="keterangan">
                        <option value="Hadir">Hadir</option>
                        <option value="Izin">Izin</option>
                        <option value="Sakit">Sakit</option>
                    </select>
                    <button type="submit" name="submit_absen" style="background:#89CFF0; color:#000080;">KIRIM KEHADIRAN</button>
                </form>
            </div>
        <?php endif; ?>

        <h2 style="color:white; border-left: 6px solid #89CFF0; padding-left: 15px; margin-bottom: 20px;">FEED INFORMASI</h2>
        
        <?php if ($dataInfo->num_rows > 0): ?>
            <?php while($r = $dataInfo->fetch_assoc()): ?>
                <div class="info-card">
                    <?php if($r['foto']): ?>
                        <img src="uploads/<?= $r['foto'] ?>" class="info-img" alt="Dokumentasi">
                    <?php endif; ?>
                    
                    <div class="info-body">
                        <p class="info-title"><?= $r['judul'] ?></p>
                        <p class="info-desc"><?= $r['deskripsi'] ?></p>
                        
                        <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #eee; padding-top: 10px; margin-top: 15px;">
                            <span style="font-size: 11px; color: #999;"><?= date('d F Y', strtotime($r['tanggal'])) ?></span>
                            
                            <?php if($_SESSION['role'] == 'admin'): ?>
                                <a href="app.php?del=<?= $r['id'] ?>" class="btn-delete" onclick="return confirm('Hapus informasi ini?')">HAPUS</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="color: #89CFF0; text-align: center;">Belum ada informasi untuk ditampilkan.</p>
        <?php endif; ?>
    </div>

</body>
</html>