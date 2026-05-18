<?php
session_start();
// Menghapus semua data session
session_destroy();
// Mengarahkan kembali ke halaman depan
header("Location: index.php");
exit();
?>