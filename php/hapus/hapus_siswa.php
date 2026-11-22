<?php
<<<<<<< HEAD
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
=======
require '../functions.php';

$id = $_GET["id"];

if(!$id) {
    return header("Location: ../siswa.php");
}

if ( hapus_siswa($id) > 0 ) {
    echo "
        <script>
            alert('Data berhasil dihapus!')
            // redirect versi javascript
            document.location.href = '../siswa.php';
            </script>
            ";
        } else {
            echo "
            <script>
            alert('Data gagal dihapus!')
            // redirect versi javascript
            document.location.href = '../siswa.php';
        </script>
        ";
}
?>
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
