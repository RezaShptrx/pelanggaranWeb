<?php
session_start();
require '../functions.php';

if (!isset($_SESSION["login"])) {
    header("Location: ../login.php");
    exit;
}

if (!can_manage_guru()) {
    echo "<script>
        alert('Akses ditolak! Hanya Administrator yang berhak menghapus data guru.');
        document.location.href = '../guru.php';
    </script>";
    exit;
}

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
if ($id <= 0) {
    header("Location: ../guru.php");
    exit;
}

if (hapus_guru($id) > 0) {
    echo "<script>
        alert('Data guru berhasil dihapus!');
        document.location.href = '../guru.php';
    </script>";
} else {
    echo "<script>
        alert('Data guru gagal dihapus!');
        document.location.href = '../guru.php';
    </script>";
}
