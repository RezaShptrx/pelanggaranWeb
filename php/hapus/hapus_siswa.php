<?php
session_start();
require '../functions.php';

if (!isset($_SESSION["login"])) {
    header("Location: ../login.php");
    exit;
}

if (!can_delete_siswa()) {
    echo "<script>
        alert('Akses ditolak! Hanya Administrator yang berhak menghapus data siswa.');
        document.location.href = '../siswa.php';
    </script>";
    exit;
}

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
if ($id <= 0) {
    header("Location: ../siswa.php");
    exit;
}

if (hapus_siswa($id) > 0) {
    echo "<script>
        alert('Data siswa berhasil dihapus!');
        document.location.href = '../siswa.php';
    </script>";
} else {
    echo "<script>
        alert('Data siswa gagal dihapus!');
        document.location.href = '../siswa.php';
    </script>";
}
