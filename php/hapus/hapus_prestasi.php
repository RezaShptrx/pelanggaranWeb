<?php
<<<<<<< HEAD
session_start();
require '../functions.php';

if (!isset($_SESSION["login"])) {
    header("Location: ../login.php");
    exit;
}

if (!can_manage_ketentuan()) {
    echo "<script>
        alert('Akses ditolak! Anda tidak memiliki hak akses untuk menghapus ketentuan prestasi.');
        document.location.href = '../ktnpelanggaran.php';
    </script>";
    exit;
}

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
if ($id <= 0) {
    header("Location: ../ktnpelanggaran.php");
    exit;
}

if (hapus_ketprestasi($id) > 0) {
    echo "<script>
        alert('Ketentuan prestasi berhasil dihapus!');
        document.location.href = '../ktnpelanggaran.php';
    </script>";
} else {
    echo "<script>
        alert('Ketentuan prestasi gagal dihapus!');
        document.location.href = '../ktnpelanggaran.php';
    </script>";
=======
require '../functions.php';

$id = $_GET["id"];

if (!$id) {
    return header("Location: ../ktnpelanggaran.php");
}

if (hapus_ketprestasi($id) > 0) {
    echo "
        <script>
            alert('Data berhasil dihapus!')
            // redirect versi javascript
            document.location.href = './ktnpelanggaran.php';
            </script>
            ";
} else {
    echo "
            <script>
            alert('Data gagal dihapus!')
            // redirect versi javascript
            document.location.href = './ktnpelanggaran.php';
        </script>
        ";
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
}
