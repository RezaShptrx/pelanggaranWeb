<?php
session_start();
if (!isset($_SESSION["login"])) {
    header('Location: ./login.php');
    exit;
}

<<<<<<< HEAD
require_once 'functions.php';
require_once 'SimpleXLSXGen.php';
=======
require 'SimpleXLSXGen.php';
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa

$type = isset($_GET['type']) ? $_GET['type'] : '';

if ($type === 'siswa') {
<<<<<<< HEAD
    if (!can_manage_siswa()) {
        die("Akses ditolak: Anda tidak memiliki izin mengunduh template siswa.");
    }
=======
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
    $data = [
        ['ID Kelas', 'Kode Jurusan', 'NIS', 'Nama Siswa', 'Email', 'Role', 'Nama Orang Tua', 'Nomor WA'],
        ['1', 'RPL', '12345678', 'Contoh Siswa', 'siswa@contoh.com', 'siswa', 'Contoh Orang Tua', '081234567890']
    ];
    $filename = 'Template_Import_Siswa.xlsx';
} elseif ($type === 'guru') {
<<<<<<< HEAD
    if (!can_manage_guru()) {
        die("Akses ditolak: Anda tidak memiliki izin mengunduh template guru.");
    }
=======
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
    $data = [
        ['NIP / NUPTK', 'Nama Guru', 'Email', 'Role'],
        ['198001012005011001', 'Contoh Guru', 'guru@contoh.com', 'guru']
    ];
    $filename = 'Template_Import_Guru.xlsx';
} elseif ($type === 'pelanggaran') {
<<<<<<< HEAD
    if (!can_manage_ketentuan()) {
        die("Akses ditolak: Anda tidak memiliki izin mengunduh template pelanggaran.");
    }
=======
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
    $data = [
        ['Jenis Pelanggaran', 'Detail Pelanggaran', 'Poin'],
        ['ringan', 'Contoh Pelanggaran Terlambat', '10']
    ];
    $filename = 'Template_Import_Pelanggaran.xlsx';
} else {
    die("Tipe template tidak valid.");
}

$xlsx = \Shuchkin\SimpleXLSXGen::fromArray( $data );
$xlsx->downloadAs($filename);
exit;
?>
