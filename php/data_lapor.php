<?php
session_start();
require './functions.php';

if (!isset($_SESSION["login"]) || isset($_SESSION["siswa"])) {
    http_response_code(403);
    exit;
}

if (isset($_POST["kelas"])) {
    $kelas = intval($_POST["kelas"]);

    $query = query("SELECT id_jurusan, kode_jurusan FROM jurusan WHERE id_kelas = $kelas ORDER BY kode_jurusan ASC");
    ?>
    <option value="">Pilih jurusan</option>
    <?php 
    foreach ($query as $hasil) {
        ?>
        <option value="<?= intval($hasil["id_jurusan"]); ?>"><?= htmlspecialchars($hasil["kode_jurusan"]); ?></option>
    <?php 
    }
}

if (isset($_POST["jurusan"])) {
    $jurusan = intval($_POST["jurusan"]);

    $query = query("SELECT id_siswa, nama_siswa FROM siswa WHERE id_jurusan = $jurusan ORDER BY nama_siswa ASC");
    ?>
    <option value="">Pilih nama siswa</option>
    <?php 
    foreach ($query as $hasil) {
        ?>
        <option value="<?= intval($hasil["id_siswa"]); ?>"><?= htmlspecialchars(ucwords(strtolower($hasil["nama_siswa"]))); ?></option>
    <?php 
    }
}
?>