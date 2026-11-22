<?php
<<<<<<< HEAD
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
}
?>
=======
$id = $_GET["id"];

if(!$id) {
    return header("Location: ../../index.php");
}

require '../functions.php';

if(isset($_POST["ganti_email"])) {
    if ( ubah_email($_POST, $id) > 0 ) {
        echo "<script>
                alert('Email berhasil diubah!')
                // redirect versi javascript
                document.location.href = '../halaman_siswa.php';
            </script>
            ";
            } else {
                echo "
                <script>
                alert('Email gagal diubah!')
                // redirect versi javascript
                document.location.href = '../halaman_siswa.php';
            </script>
            ";
    }
}
?>
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
