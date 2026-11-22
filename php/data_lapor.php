<?php
require './functions.php';

<<<<<<< HEAD
if (isset($_POST["kelas"])) {
    $kelas = intval($_POST["kelas"]);

    $query = query("SELECT id_jurusan, kode_jurusan FROM jurusan WHERE id_kelas = $kelas ORDER BY kode_jurusan ASC");
    ?>
    <option value="">Pilih jurusan</option>
    <?php 
    foreach ($query as $hasil) {
        ?>
        <option value="<?= intval($hasil["id_jurusan"]); ?>"><?= htmlspecialchars($hasil["kode_jurusan"]); ?></option>
=======

if(isset($_POST["kelas"])) {
    $kelas = $_POST["kelas"];

    $query = query("SELECT id_jurusan, kode_jurusan FROM jurusan WHERE id_kelas=$kelas");
    ?>
    <option>Pilih jurusan</option>
    <?php 
    foreach($query as $hasil) {
        ?>
        <option value="<?= $hasil["id_jurusan"]; ?>"><?= $hasil["kode_jurusan"]; ?></option>
    
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
    <?php 
    }
}

<<<<<<< HEAD
if (isset($_POST["jurusan"])) {
    $jurusan = intval($_POST["jurusan"]);

    $query = query("SELECT id_siswa, nama_siswa FROM siswa WHERE id_jurusan = $jurusan ORDER BY nama_siswa ASC");
    ?>
    <option value="">Pilih nama siswa</option>
    <?php 
    foreach ($query as $hasil) {
        ?>
        <option value="<?= intval($hasil["id_siswa"]); ?>"><?= htmlspecialchars(ucwords(strtolower($hasil["nama_siswa"]))); ?></option>
=======
if(isset($_POST["jurusan"])) {
    $jurusan = $_POST["jurusan"];

    $query = query("SELECT id_siswa, nama_siswa FROM siswa WHERE id_jurusan=$jurusan");
    ?>

    <option>Pilih nama siswa</option>
    
    <?php 
    foreach($query as $hasil) {
        ?>
        <option value="<?= $hasil["id_siswa"]; ?>"><?= ucwords($hasil["nama_siswa"]); ?></option>

>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
    <?php 
    }
}
?>