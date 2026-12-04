<?php
session_start();
require '../functions.php';

if (!isset($_SESSION["login"])) {
    header("Location: ../login.php");
    exit;
}

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
if ($id <= 0) {
    header("Location: ../../index.php");
    exit;
}

$current_siswa = isset($_SESSION["id_siswa"]) ? intval($_SESSION["id_siswa"]) : 0;
if ($id !== $current_siswa && !isset($_SESSION["admin"])) {
    echo "<script>
        alert('Akses ditolak! Anda hanya dapat mengubah email akun Anda sendiri.');
        document.location.href = '../halaman_siswa.php';
    </script>";
    exit;
}

if (isset($_POST["ganti_email"])) {
    if (ubah_email($_POST, $id) > 0) {
        echo "<script>
            alert('Email berhasil diubah!');
            document.location.href = '../halaman_siswa.php';
        </script>";
    } else {
        echo "<script>
            alert('Email gagal diubah!');
            document.location.href = '../halaman_siswa.php';
        </script>";
    }
    exit;
}

header("Location: ../halaman_siswa.php");
exit;
?>