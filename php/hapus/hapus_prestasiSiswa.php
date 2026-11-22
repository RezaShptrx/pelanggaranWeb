<?php
session_start();
require '../functions.php';

if (!isset($_SESSION["login"])) {
    header("Location: ../login.php");
    exit;
}

$id_siswa = isset($_GET["id_siswa"]) ? intval($_GET["id_siswa"]) : 0;

if (!can_delete_prestasi()) {
    echo "<script>
        alert('Akses ditolak! Anda tidak memiliki hak akses untuk menghapus riwayat prestasi.');
        document.location.href = '../data_siswa.php?id=' + " . intval($id_siswa) . ";
    </script>";
    exit;
}

$id_prestasi = isset($_GET["id_prestasi"]) ? intval($_GET["id_prestasi"]) : 0;
if ($id_prestasi <= 0) {
    header("Location: ../data_siswa.php?id=" . intval($id_siswa));
    exit;
}

if (hapus_prestasi($id_prestasi, $id_siswa) > 0) {
    echo "<script>
        alert('Data prestasi berhasil dihapus!');
        document.location.href = '../data_siswa.php?id=' + " . intval($id_siswa) . ";
    </script>";
} else {
    echo "<script>
        alert('Data prestasi gagal dihapus!');
        document.location.href = '../data_siswa.php?id=' + " . intval($id_siswa) . ";
    </script>";
}
