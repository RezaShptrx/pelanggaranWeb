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

$current_id = !empty($_SESSION["id_siswa"]) ? intval($_SESSION["id_siswa"]) : (!empty($_SESSION["id"]) ? intval($_SESSION["id"]) : 0);
if ($id !== $current_id && !isset($_SESSION["admin"])) {
    echo "<script>
        alert('Akses ditolak! Anda hanya dapat mengubah kata sandi akun Anda sendiri.');
        document.location.href = '../../index.php';
    </script>";
    exit;
}

if (isset($_POST["ganti"])) {
    if (ubah_password($_POST, $id) > 0) {
        echo "<script>
            alert('Password berhasil diubah!');
            document.location.href = '../../index.php';
        </script>";
    } else {
        echo "<script>
            alert('Password gagal diubah!');
            document.location.href = '../../index.php';
        </script>";
=======
$id = $_GET["id"];

if(!$id) {
    return header("Location: ../../index.php");
}

require '../functions.php';

if(isset($_POST["ganti"])) {
    if ( ubah_password($_POST, $id) > 0 ) {
        echo "<script>
                alert('Password berhasil diubah!')
                // redirect versi javascript
                document.location.href = '../../index.php';
            </script>
            ";
            } else {
                echo "
                <script>
                alert('Password gagal diubah!')
                // redirect versi javascript
                document.location.href = '../../index.php';
            </script>
            ";
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
    }
}
?>