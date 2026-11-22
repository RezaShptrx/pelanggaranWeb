<?php
<<<<<<< HEAD
session_start();
require '../functions.php';

if (!isset($_SESSION["login"])) {
    header("Location: ../login.php");
    exit;
}

$id_siswa = isset($_GET["id_siswa"]) ? intval($_GET["id_siswa"]) : 0;
$redirect_to = isset($_GET["redirect"]) && $_GET["redirect"] === 'laporan' ? '../laporan.php' : '../data_siswa.php?id=' . $id_siswa;

if (!can_delete_pelanggaran()) {
    echo "<script>
        alert('Akses ditolak! Anda tidak memiliki hak akses untuk menghapus riwayat pelanggaran.');
        document.location.href = '$redirect_to';
    </script>";
    exit;
}

$id_plgr = isset($_GET["id_plgr"]) ? intval($_GET["id_plgr"]) : 0;
if ($id_plgr <= 0) {
    header("Location: $redirect_to");
    exit;
}

if (hapus_plgrSiswa($id_plgr) > 0) {
    echo "<script>
        alert('Data pelanggaran berhasil dihapus dan poin siswa dipulihkan!');
        document.location.href = '$redirect_to';
    </script>";
} else {
    echo "<script>
        alert('Data pelanggaran gagal dihapus!');
        document.location.href = '$redirect_to';
    </script>";
=======
require '../functions.php';

$id_plgr = $_GET["id_plgr"];
$id_siswa = $_GET["id_siswa"];
$poin = $_GET["poin"];

if (!$id_plgr) {
    return header("Location: ../data_siswa.php?id=" . $id_siswa);
}

if (hapus_plgrSiswa($id_plgr, $id_siswa, $poin) > 0) {
    echo "
        <script>
            alert('Data berhasil dihapus!')
            // redirect versi javascript
            document.location.href = '../data_siswa.php?id=' + $id_siswa;
            </script>
            ";
} else {
    echo "
            <script>
            alert('Data gagal dihapus!')
            // redirect versi javascript
            document.location.href = '../data_siswa.php?id=' + $id_siswa;
        </script>
        ";
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
}
