<?php
session_start();
require '../functions.php';

if (!isset($_SESSION["login"])) {
    header("Location: ../login.php");
    exit;
}

if (!can_manage_ketentuan()) {
    echo "<script>
        alert('Akses ditolak! Anda tidak memiliki hak akses untuk menghapus ketentuan pelanggaran.');
        document.location.href = '../ktnpelanggaran.php';
    </script>";
    exit;
}

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
if ($id <= 0) {
    header("Location: ../ktnpelanggaran.php");
    exit;
}

if (hapus_plgr($id) > 0) {
    echo "<script>
        alert('Ketentuan pelanggaran berhasil dihapus!');
        document.location.href = '../ktnpelanggaran.php';
    </script>";
} else {
    echo "<script>
        alert('Ketentuan pelanggaran gagal dihapus!');
        document.location.href = '../ktnpelanggaran.php';
    </script>";
}
