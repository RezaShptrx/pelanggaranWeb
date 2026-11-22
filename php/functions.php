<?php
// Set timezone
date_default_timezone_set('Asia/Jakarta');

<<<<<<< HEAD
// Koneksi ke database
$conn = mysqli_connect("localhost", "root", "root", "db_skorkita_development");

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

/**
 * Eksekusi query SELECT dan kembalikan array asosiatif
 */
=======
// koneksi ke database
$conn = mysqli_connect("localhost", "root", "root", "pelanggaran_siswa");

>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
function query($query)
{
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
<<<<<<< HEAD
    if ($result && !is_bool($result)) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
    }
    return $rows;
}

/**
 * Mengambil role aktif pengguna saat ini
 */
function get_current_role()
{
    if (isset($_SESSION["admin"]) || isset($_SESSION["admgr"]) || isset($_SESSION["admsis"])) {
        return "admin";
    }
    if (isset($_SESSION["guru"])) {
        return "guru";
    }
    if (isset($_SESSION["k3"])) {
        return "k3";
    }
    if (isset($_SESSION["osis"])) {
        return "osis";
    }
    if (isset($_SESSION["siswa"])) {
        return "siswa";
    }
    return "";
}

/**
 * Hak Akses: Melihat direktori dan profil Guru
 * Diizinkan: Admin, Guru (K3, OSIS, Siswa diblokir)
 */
function can_view_guru()
{
    $r = get_current_role();
    return in_array($r, ["admin", "guru"]);
}

/**
 * Hak Akses: Kelola (Tambah, Ubah, Hapus, Import) Guru
 * Diizinkan: Admin saja
 */
function can_manage_guru()
{
    return get_current_role() === "admin";
}

/**
 * Hak Akses: Menambahkan data siswa baru
 * Diizinkan: Admin, Guru, K3, OSIS
 */
function can_add_siswa()
{
    $r = get_current_role();
    return in_array($r, ["admin", "guru", "k3", "osis"]);
}

/**
 * Hak Akses: Mengubah biodata siswa & Import siswa
 * Diizinkan: Admin dan Guru
 */
function can_manage_siswa()
{
    $r = get_current_role();
    return in_array($r, ["admin", "guru"]);
}

/**
 * Hak Akses: Menghapus siswa permanen
 * Diizinkan: Admin saja
 */
function can_delete_siswa()
{
    return get_current_role() === "admin";
}

/**
 * Hak Akses: Menambahkan ketentuan (pelanggaran & prestasi)
 * Diizinkan: Admin, Guru, K3, OSIS
 */
function can_add_ketentuan()
{
    $r = get_current_role();
    return in_array($r, ["admin", "guru", "k3", "osis"]);
}

/**
 * Hak Akses: Mengubah, menghapus master ketentuan, dan import excel ketentuan
 * Diizinkan: Admin dan Guru
 */
function can_manage_ketentuan()
{
    $r = get_current_role();
    return in_array($r, ["admin", "guru"]);
}

/**
 * Hak Akses: Menghapus catatan riwayat pelanggaran siswa & memulihkan poin
 * Diizinkan: Admin dan Guru
 */
function can_delete_pelanggaran()
{
    $r = get_current_role();
    return in_array($r, ["admin", "guru"]);
}

/**
 * Hak Akses: Menambahkan catatan prestasi siswa
 * Diizinkan: Admin, Guru, K3
 */
function can_add_prestasi()
{
    $r = get_current_role();
    return in_array($r, ["admin", "guru", "k3"]);
}

/**
 * Hak Akses: Menghapus catatan prestasi siswa
 * Diizinkan: Admin dan Guru
 */
function can_delete_prestasi()
{
    $r = get_current_role();
    return in_array($r, ["admin", "guru"]);
}

/**
 * Hak Akses: Reset poin seluruh siswa
 * Diizinkan: Admin saja
 */
function can_reset_poin()
{
    return get_current_role() === "admin";
}

/**
 * Hak Akses: Kelola slider beranda & carousel login
 * Diizinkan: Admin saja
 */
function can_manage_komponen()
{
    return get_current_role() === "admin";
}

/**
 * Mengambil nama pengguna yang sedang aktif (Admin, Guru, Siswa, OSIS, K3)
 */
function get_logged_in_user_name()
{
    global $conn;

    if (!empty($_SESSION["nama"])) {
        return $_SESSION["nama"];
    }
    if (!empty($_SESSION["nama_user"])) {
        return $_SESSION["nama_user"];
    }

    if (!empty($_SESSION["id_siswa"])) {
        $id_s = intval($_SESSION["id_siswa"]);
        $stmt = mysqli_prepare($conn, "SELECT nama_siswa FROM siswa WHERE id_siswa = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_s);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($res && $row = mysqli_fetch_assoc($res)) {
            $_SESSION["nama"] = $row["nama_siswa"];
            mysqli_stmt_close($stmt);
            return $row["nama_siswa"];
        }
        mysqli_stmt_close($stmt);
    }

    if (!empty($_SESSION["id"]) && !isset($_SESSION["siswa"]) && !isset($_SESSION["osis"]) && !isset($_SESSION["k3"])) {
        $id_g = intval($_SESSION["id"]);
        $stmt = mysqli_prepare($conn, "SELECT nama_guru FROM guru_pembina WHERE id_guru = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_g);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($res && $row = mysqli_fetch_assoc($res)) {
            $_SESSION["nama"] = $row["nama_guru"];
            mysqli_stmt_close($stmt);
            return $row["nama_guru"];
        }
        mysqli_stmt_close($stmt);
    }

    if (!empty($_SESSION["nis"])) {
        $nis = $_SESSION["nis"];
        $stmt = mysqli_prepare($conn, "SELECT nama_siswa FROM siswa WHERE nis = ?");
        mysqli_stmt_bind_param($stmt, "s", $nis);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($res && $row = mysqli_fetch_assoc($res)) {
            $_SESSION["nama"] = $row["nama_siswa"];
            mysqli_stmt_close($stmt);
            return $row["nama_siswa"];
        }
        mysqli_stmt_close($stmt);
    }

    if (!empty($_SESSION["nip"])) {
        $nip = $_SESSION["nip"];
        $stmt = mysqli_prepare($conn, "SELECT nama_guru FROM guru_pembina WHERE nip = ?");
        mysqli_stmt_bind_param($stmt, "s", $nip);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($res && $row = mysqli_fetch_assoc($res)) {
            $_SESSION["nama"] = $row["nama_guru"];
            mysqli_stmt_close($stmt);
            return $row["nama_guru"];
        }
        mysqli_stmt_close($stmt);
    }

    if (isset($_SESSION["admin"])) {
        return "Administrator";
    }

    return "Pengguna";
}

/**
 * Mengambil label peranan/hak akses pengguna yang sedang aktif
 */
function get_logged_in_role_label()
{
    $r = get_current_role();
    switch ($r) {
        case "admin":
            return "Administrator";
        case "guru":
            return "Guru / Pembina";
        case "k3":
            return "Petugas K3";
        case "osis":
            return "Pengurus OSIS";
        case "siswa":
            return "Siswa";
        default:
            return "Petugas";
    }
}

/**
 * Input pelaporan pelanggaran siswa
 */
=======
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }

    return $rows;
}

>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
function lapor($data, $pelapor)
{
    global $conn;

<<<<<<< HEAD
    if (empty($data["pelanggaran"]) || empty($data["nama"])) {
        return 0;
    }

    $id_pelanggar = intval($data["nama"]);
    $waktu_pelanggaran = date("Y-m-d H:i:s");
    $pelapor_clean = mysqli_real_escape_string($conn, trim($pelapor));

    $plgr_ids = array_map('intval', (array)$data["pelanggaran"]);
    $plgr_ids = array_filter($plgr_ids, fn($val) => $val > 0);
    if (empty($plgr_ids)) {
        return 0;
    }

    $pelanggaran_str = implode(",", $plgr_ids);
    $poin_query = query("SELECT poin_pelanggaran FROM ket_pelanggaran WHERE id_pelanggaran IN ($pelanggaran_str)");
    
    $jmlh_poin_plgr = 0;
    foreach ($poin_query as $p) {
        $jmlh_poin_plgr += intval($p["poin_pelanggaran"]);
    }

    $siswa_row = query("SELECT jmlh_poin FROM siswa WHERE id_siswa = $id_pelanggar");
    if (empty($siswa_row)) {
        return 0;
    }
    $jmlh_poin_siswa = intval($siswa_row[0]["jmlh_poin"]);
    $poin_akhir = $jmlh_poin_siswa - $jmlh_poin_plgr;

    $stmt = mysqli_prepare($conn, "INSERT INTO pelanggaran_siswa (`id_pelanggar`, `id_pelapor`, `id_pelanggaran`, `poin_berkurang`, `waktu_pelanggaran`) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "issis", $id_pelanggar, $pelapor_clean, $pelanggaran_str, $jmlh_poin_plgr, $waktu_pelanggaran);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    if ($affected > 0) {
        $stmt_upd = mysqli_prepare($conn, "UPDATE siswa SET jmlh_poin = ? WHERE id_siswa = ?");
        mysqli_stmt_bind_param($stmt_upd, "ii", $poin_akhir, $id_pelanggar);
        mysqli_stmt_execute($stmt_upd);
        mysqli_stmt_close($stmt_upd);
        return 1;
    }

    return 0;
}

/**
 * Tambah guru baru (Admin only)
 */
=======
    $plgr = $data["pelanggaran"];
    $id_pelanggar = $data["nama"];
    $waktu_pelanggaran = date("Y-m-d");
    $pelanggaran = implode(",", $plgr);
    $poin = query("SELECT poin_pelanggaran FROM ket_pelanggaran WHERE id_pelanggaran in ($pelanggaran)");
    for ($i = 0; $i < count($poin); $i++) {
        $poin_plgr[] = intval($poin[$i]["poin_pelanggaran"]);
    }
    $jmlh_poin_plgr = array_sum($poin_plgr);
    $jmlh_poin_siswa = query("SELECT jmlh_poin FROM siswa WHERE id_siswa=$id_pelanggar")[0]["jmlh_poin"];
    $poin_akhir = $jmlh_poin_siswa - $jmlh_poin_plgr;

    $query = "INSERT INTO pelanggaran_siswa (`id_pelanggar`, `id_pelapor`, `id_pelanggaran`, `poin_berkurang`, `waktu_pelanggaran`) VALUES ('$id_pelanggar', '$pelapor', '$pelanggaran', '$jmlh_poin_plgr','$waktu_pelanggaran')";
    mysqli_query($conn, $query);

    mysqli_query($conn, "UPDATE siswa SET jmlh_poin=$poin_akhir WHERE id_siswa=$id_pelanggar");

    return mysqli_affected_rows($conn);
}

>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
function tambah_guru($data)
{
    global $conn;

<<<<<<< HEAD
    if (!can_manage_guru()) {
        echo "<script>alert('Akses ditolak! Hanya Administrator yang berhak menambah guru.');</script>";
        return 0;
    }

    $nip = trim($data["nip"] ?? "");
    $nama = trim($data["nama"] ?? "");
    $email = trim($data["email"] ?? "");
    $role = trim($data["role"] ?? "Guru");

    if (empty($nip) || empty($nama)) {
        echo "<script>alert('NIP dan Nama Guru wajib diisi!');</script>";
        return 0;
    }

    // Cek NIP
    $stmt_cek = mysqli_prepare($conn, "SELECT id_guru FROM guru_pembina WHERE nip = ?");
    mysqli_stmt_bind_param($stmt_cek, "s", $nip);
    mysqli_stmt_execute($stmt_cek);
    $res_cek = mysqli_stmt_get_result($stmt_cek);
    if (mysqli_num_rows($res_cek) > 0) {
        mysqli_stmt_close($stmt_cek);
        echo "<script>alert('NIP sudah terdaftar!');</script>";
        return 0;
    }
    mysqli_stmt_close($stmt_cek);

    $nama_clean = ucwords(strtolower($nama));
    $hashed_password = password_hash($nip, PASSWORD_DEFAULT);

    $stmt = mysqli_prepare($conn, "INSERT INTO guru_pembina (`nip`, `nama_guru`, `email`, `role`, `password`) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssss", $nip, $nama_clean, $email, $role, $hashed_password);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    return $affected;
}

/**
 * Tambah siswa baru (Admin, Guru, K3, OSIS)
 */
=======
    $nip = htmlspecialchars($data["nip"]);
    $nama = htmlspecialchars(ucwords($data["nama"]));
    $email = htmlspecialchars($data["email"]);
    $role = htmlspecialchars($data["role"]);

    $query = "INSERT INTO guru_pembina (`nip`, `nama_guru`, `email`, `role`, `password`) VALUES ('$nip', '$nama', '$email', '$role', '$nip')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
function tambah_siswa($data)
{
    global $conn;

<<<<<<< HEAD
    if (!can_add_siswa()) {
        echo "<script>alert('Akses ditolak! Anda tidak memiliki izin menambah data siswa.');</script>";
        return 0;
    }

    $kelas = intval($data["kelas"] ?? 0);
    $jurusan = intval($data["jurusan"] ?? 0);
    $nis = trim($data["nis"] ?? "");
    $nama = trim($data["nama"] ?? "");
    $role = strtolower(trim($data["role"] ?? "siswa"));
    $email = trim($data["email"] ?? "");

    $allowed_roles = ['siswa', 'osis', 'k3'];
    if (!in_array($role, $allowed_roles)) {
        $role = 'siswa';
    }

    $nama_orang_tua = trim($data["nama_orang_tua"] ?? "");
    $nomor_whatsapp = trim($data["nomor_whatsapp"] ?? "");

    if (empty($nis) || empty($nama) || $kelas <= 0 || $jurusan <= 0) {
        echo "<script>alert('Semua kolom wajib diisi dengan benar!');</script>";
        return 0;
    }

    $stmt_cek = mysqli_prepare($conn, "SELECT id_siswa FROM siswa WHERE nis = ?");
    mysqli_stmt_bind_param($stmt_cek, "s", $nis);
    mysqli_stmt_execute($stmt_cek);
    $res_cek = mysqli_stmt_get_result($stmt_cek);
    if (mysqli_num_rows($res_cek) > 0) {
        mysqli_stmt_close($stmt_cek);
        echo "<script>alert('NIS sudah terdaftar!');</script>";
        return 0;
    }
    mysqli_stmt_close($stmt_cek);

    $foto = null;
    if (!empty($_FILES["foto"]["tmp_name"])) {
        $upload_res = upload();
        if ($upload_res !== false) {
            $foto = $upload_res;
        }
    }

    $default_poin = 10;
    $nama_clean = ucwords(strtolower($nama));

    $stmt_ins = mysqli_prepare($conn, "INSERT INTO siswa (`id_kelas`, `id_jurusan`, `nis`, `nama_siswa`, `email`, `jmlh_poin`, `role`, `foto`, `password`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt_ins, "iisssisss", $kelas, $jurusan, $nis, $nama_clean, $email, $default_poin, $role, $foto, $nis);
    mysqli_stmt_execute($stmt_ins);
    $affected = mysqli_stmt_affected_rows($stmt_ins);
    $inserted_id = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt_ins);

    if ($affected > 0) {
        if (!empty($nama_orang_tua) || !empty($nomor_whatsapp)) {
            $wali_clean = ucwords(strtolower($nama_orang_tua));
            $stmt_ortu = mysqli_prepare($conn, "INSERT INTO orang_tua (id_siswa, nama_orang_tua, nomor_whatsapp) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt_ortu, "iss", $inserted_id, $wali_clean, $nomor_whatsapp);
            mysqli_stmt_execute($stmt_ortu);
            mysqli_stmt_close($stmt_ortu);
        }
        return 1;
    }

    return 0;
}

/**
 * Tambah ketentuan pelanggaran (Admin, Guru, K3, OSIS)
 */
=======
    $kelas = $data["kelas"];
    $jurusan = $data["jurusan"];
    $nis = htmlspecialchars($data["nis"]);
    $nama = htmlspecialchars(ucwords($data["nama"]));
    $role = htmlspecialchars($data["role"]);
    $email = htmlspecialchars($data["email"]);

    // Data Orang Tua
    $nama_orang_tua = htmlspecialchars(ucwords($data["nama_orang_tua"] ?? ''));
    $nomor_whatsapp = htmlspecialchars($data["nomor_whatsapp"] ?? '');

    $cek_nis = mysqli_query($conn, "SELECT * FROM siswa WHERE nis = $nis");

    if (mysqli_num_rows($cek_nis) > 0) {
        echo "<script>
              alert('NIS sudah dipakai');
              </script>";
        return false;
    }

    $foto = null;

    if (!empty($_FILES["foto"]["tmp_name"])) {
        $foto = upload();
    }


    mysqli_query($conn, "INSERT INTO siswa (`id_kelas`, `id_jurusan`, `nis`, `nama_siswa`, `email`, `jmlh_poin`, `role`, `foto`, `password`) VALUES ('$kelas', '$jurusan', '$nis', '$nama', '$email', '100', '$role', '$foto', '$nis')");
                
                
    if (mysqli_affected_rows($conn) > 0) {
        $inserted_id_siswa = mysqli_insert_id($conn);
        if (!empty($nama_orang_tua) || !empty($nomor_whatsapp)) {
            mysqli_query($conn, "INSERT INTO orang_tua (id_siswa, nama_orang_tua, nomor_whatsapp) VALUES ('$inserted_id_siswa', '$nama_orang_tua', '$nomor_whatsapp')");
        }
        return 1;
    }
    
    return 0;
}

>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
function tambah_pelanggaran($data)
{
    global $conn;

<<<<<<< HEAD
    if (!can_add_ketentuan()) {
        echo "<script>alert('Akses ditolak! Anda tidak memiliki izin menambah ketentuan pelanggaran.');</script>";
        return 0;
    }

    $jenis_plgr = strtolower(trim($data["jenis_plgr"] ?? ""));
    $det_plgr = ucfirst(trim($data["det_plgr"] ?? ""));
    $poin_plgr = intval($data["poin"] ?? 0);

    if (empty($jenis_plgr) || empty($det_plgr) || $poin_plgr <= 0) {
        return 0;
    }

    $stmt = mysqli_prepare($conn, "INSERT INTO ket_pelanggaran (`jenis_pelanggaran`, `det_pelanggaran`, `poin_pelanggaran`) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssi", $jenis_plgr, $det_plgr, $poin_plgr);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    return $affected;
}

/**
 * Tambah ketentuan prestasi (Admin, Guru, K3, OSIS)
 */
function tambah_ketprestasi($data)
{
    global $conn;

    if (!can_add_ketentuan()) {
        echo "<script>alert('Akses ditolak! Anda tidak memiliki izin menambah ketentuan prestasi.');</script>";
        return 0;
    }

    $det_prestasi = ucfirst(trim($data["det_prestasi"] ?? ""));
    $poin = intval($data["poin"] ?? 0);

    if (empty($det_prestasi) || $poin <= 0) {
        return 0;
    }

    $stmt = mysqli_prepare($conn, "INSERT INTO ket_prestasi (`det_prestasi`, `poin_prestasi`) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "si", $det_prestasi, $poin);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    return $affected;
}

/**
 * Hapus ketentuan pelanggaran (Admin & Guru)
 */
=======
    $jenis_plgr = htmlspecialchars(strtolower($data["jenis_plgr"]));
    $det_plgr = htmlspecialchars(ucfirst($data["det_plgr"]));
    $poin_plgr = htmlspecialchars($data["poin"]);

    mysqli_query($conn, "INSERT INTO ket_pelanggaran (`jenis_pelanggaran`, `det_pelanggaran`, `poin_pelanggaran`) VALUES ('$jenis_plgr', '$det_plgr', '$poin_plgr')");

    return mysqli_affected_rows($conn);
}

function tambah_ketprestasi($data)
{
    global $conn;
    $det_prestasi = htmlspecialchars(ucfirst($data["det_prestasi"]));
    $poin_prestasi = htmlspecialchars($data["poin"]);

    mysqli_query($conn, "INSERT INTO ket_prestasi (`det_prestasi`, `poin_prestasi`) VALUES ('$det_prestasi', '$poin_prestasi')");

    return mysqli_affected_rows($conn);
}

>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
function hapus_plgr($id)
{
    global $conn;

<<<<<<< HEAD
    if (!can_manage_ketentuan()) {
        return 0;
    }

    $id = intval($id);
    if ($id <= 0) return 0;

    $stmt = mysqli_prepare($conn, "DELETE FROM ket_pelanggaran WHERE id_pelanggaran = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    return $affected;
}

/**
 * Hapus ketentuan prestasi (Admin & Guru)
 */
=======
    mysqli_query($conn, "DELETE FROM ket_pelanggaran WHERE id_pelanggaran = $id");

    return mysqli_affected_rows($conn);
}

>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
function hapus_ketprestasi($id)
{
    global $conn;

<<<<<<< HEAD
    if (!can_manage_ketentuan()) {
        return 0;
    }

    $id = intval($id);
    if ($id <= 0) return 0;

    $stmt = mysqli_prepare($conn, "DELETE FROM ket_prestasi WHERE id_prestasi = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    return $affected;
}

/**
 * Hapus catatan prestasi siswa (Admin & Guru)
 */
function hapus_prestasi($id_prestasi, $id_siswa = 0)
{
    global $conn;

    if (!can_delete_prestasi()) {
        return 0;
    }

    $id_prestasi = intval($id_prestasi);
    if ($id_prestasi <= 0) return 0;

    $stmt = mysqli_prepare($conn, "SELECT id_siswa, poin_bertambah, bukti FROM prestasi_siswa WHERE id_prestasi_siswa = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_prestasi);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);

    if (!$row) return 0;

    $id_s = intval($row["id_siswa"]);
    $poin_kurang = intval($row["poin_bertambah"]);
    $bukti = $row["bukti"];

    $stmt_del = mysqli_prepare($conn, "DELETE FROM prestasi_siswa WHERE id_prestasi_siswa = ?");
    mysqli_stmt_bind_param($stmt_del, "i", $id_prestasi);
    mysqli_stmt_execute($stmt_del);
    $deleted = mysqli_stmt_affected_rows($stmt_del);
    mysqli_stmt_close($stmt_del);

    if ($deleted > 0) {
        $stmt_upd = mysqli_prepare($conn, "UPDATE siswa SET jmlh_poin = jmlh_poin - ? WHERE id_siswa = ?");
        mysqli_stmt_bind_param($stmt_upd, "ii", $poin_kurang, $id_s);
        mysqli_stmt_execute($stmt_upd);
        mysqli_stmt_close($stmt_upd);

        if (!empty($bukti)) {
            $file_path = dirname(__DIR__) . '/dokumen/' . basename($bukti);
            if (file_exists($file_path)) {
                @unlink($file_path);
            }
        }
        return 1;
    }

    return 0;
}

/**
 * Hapus riwayat pelanggaran siswa & pulihkan poin (Admin & Guru)
 * Data diverifikasi langsung ke tabel database agar aman dari manipulasi GET
 */
function hapus_plgrSiswa($id_plgr, $id_siswa = 0, $poin = 0)
{
    global $conn;

    if (!can_delete_pelanggaran()) {
        return 0;
    }

    $id_plgr = intval($id_plgr);
    if ($id_plgr <= 0) return 0;

    $stmt = mysqli_prepare($conn, "SELECT id_pelanggar, poin_berkurang FROM pelanggaran_siswa WHERE id_pelanggaran_siswa = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_plgr);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);

    if (!$row) return 0;

    $id_pelanggar = intval($row["id_pelanggar"]);
    $poin_kembali = intval($row["poin_berkurang"]);

    $stmt_del = mysqli_prepare($conn, "DELETE FROM pelanggaran_siswa WHERE id_pelanggaran_siswa = ?");
    mysqli_stmt_bind_param($stmt_del, "i", $id_plgr);
    mysqli_stmt_execute($stmt_del);
    $deleted = mysqli_stmt_affected_rows($stmt_del);
    mysqli_stmt_close($stmt_del);

    if ($deleted > 0) {
        $stmt_upd = mysqli_prepare($conn, "UPDATE siswa SET jmlh_poin = jmlh_poin + ? WHERE id_siswa = ?");
        mysqli_stmt_bind_param($stmt_upd, "ii", $poin_kembali, $id_pelanggar);
        mysqli_stmt_execute($stmt_upd);
        mysqli_stmt_close($stmt_upd);
        return 1;
    }

    return 0;
}

/**
 * Hapus data guru (Admin only)
 */
=======
    mysqli_query($conn, "DELETE FROM ket_prestasi WHERE id_prestasi = $id");

    return mysqli_affected_rows($conn);
}

function hapus_prestasi($id_prestasi, $id_siswa)
{
    global $conn;

    $poin_siswa = mysqli_query($conn, "SELECT jmlh_poin FROM siswa WHERE id_siswa = $id_siswa")->fetch_assoc();
    $poin_prestasi = mysqli_query($conn, "SELECT poin_bertambah FROM prestasi_siswa WHERE id_prestasi_siswa = $id_prestasi")->fetch_assoc();
    $poin_siswa = intval($poin_siswa["jmlh_poin"]);
    $poin_prestasi = intval($poin_prestasi["poin_bertambah"]);

    $poin_akhir = $poin_siswa - $poin_prestasi;

    mysqli_query($conn, "UPDATE siswa SET jmlh_poin = $poin_akhir WHERE id_siswa = $id_siswa");

    mysqli_query($conn, "DELETE FROM prestasi_siswa WHERE id_prestasi_siswa = $id_prestasi");

    return mysqli_affected_rows($conn);
}

function hapus_plgrSiswa($id_plgr, $id_siswa, $poin)
{
    global $conn;

    $poin_siswa = mysqli_query($conn, "SELECT jmlh_poin FROM siswa WHERE id_siswa = $id_siswa")->fetch_assoc();
    $poin_siswa = intval($poin_siswa["jmlh_poin"]);
    $poin = intval($poin);
    $poin_akhir = $poin_siswa + $poin;

    mysqli_query($conn, "DELETE FROM pelanggaran_siswa WHERE id_pelanggaran_siswa = $id_plgr");
    mysqli_query($conn, "UPDATE siswa SET jmlh_poin = $poin_akhir WHERE id_siswa = $id_siswa");

    return mysqli_affected_rows($conn);
}

>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
function hapus_guru($id)
{
    global $conn;

<<<<<<< HEAD
    if (!can_manage_guru()) {
        return 0;
    }

    $id = intval($id);
    if ($id <= 0) return 0;

    $stmt = mysqli_prepare($conn, "DELETE FROM guru_pembina WHERE id_guru = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    return $affected;
}

/**
 * Hapus data siswa (Admin only)
 */
=======
    mysqli_query($conn, "DELETE FROM guru_pembina WHERE id_guru = $id");

    return mysqli_affected_rows($conn);
}

>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
function hapus_siswa($id)
{
    global $conn;

<<<<<<< HEAD
    if (!can_delete_siswa()) {
        return 0;
    }

    $id = intval($id);
    if ($id <= 0) return 0;

    // Bersihkan relasi data siswa
    $stmt1 = mysqli_prepare($conn, "DELETE FROM pelanggaran_siswa WHERE id_pelanggar = ?");
    mysqli_stmt_bind_param($stmt1, "i", $id);
    mysqli_stmt_execute($stmt1);
    mysqli_stmt_close($stmt1);

    $stmt2 = mysqli_prepare($conn, "DELETE FROM prestasi_siswa WHERE id_siswa = ?");
    mysqli_stmt_bind_param($stmt2, "i", $id);
    mysqli_stmt_execute($stmt2);
    mysqli_stmt_close($stmt2);

    $stmt3 = mysqli_prepare($conn, "DELETE FROM orang_tua WHERE id_siswa = ?");
    mysqli_stmt_bind_param($stmt3, "i", $id);
    mysqli_stmt_execute($stmt3);
    mysqli_stmt_close($stmt3);

    $stmt = mysqli_prepare($conn, "DELETE FROM siswa WHERE id_siswa = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    return $affected;
}

/**
 * Ubah ketentuan pelanggaran (Admin & Guru)
 */
=======
    mysqli_query($conn, "DELETE FROM pelanggaran_siswa WHERE id_pelanggar = $id");
    mysqli_query($conn, "DELETE FROM siswa WHERE id_siswa = $id");

    return mysqli_affected_rows($conn);
}

>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
function ubah_plgr($data)
{
    global $conn;

<<<<<<< HEAD
    if (!can_manage_ketentuan()) {
        return 0;
    }

    $id = intval($data["id"] ?? 0);
    $jenis_plgr = strtolower(trim($data["jenis_plgr"] ?? ""));
    $det_plgr = ucfirst(trim($data["det_plgr"] ?? ""));
    $poin = intval($data["poin"] ?? 0);

    if ($id <= 0 || empty($det_plgr)) {
        return 0;
    }

    $stmt = mysqli_prepare($conn, "UPDATE ket_pelanggaran SET jenis_pelanggaran = ?, det_pelanggaran = ?, poin_pelanggaran = ? WHERE id_pelanggaran = ?");
    mysqli_stmt_bind_param($stmt, "ssii", $jenis_plgr, $det_plgr, $poin, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return mysqli_errno($conn) === 0 ? 1 : 0;
}

/**
 * Ubah ketentuan prestasi (Admin & Guru)
 */
=======
    $id = $data["id"];
    $jenis_plgr = htmlspecialchars(ucwords($data["jenis_plgr"]));
    $det_plgr = htmlspecialchars($data["det_plgr"]);
    $poin = htmlspecialchars($data["poin"]);

    mysqli_query($conn, "UPDATE ket_pelanggaran SET 
                 jenis_pelanggaran = '$jenis_plgr',
                 det_pelanggaran = '$det_plgr', 
                 poin_pelanggaran = '$poin'
                 WHERE id_pelanggaran = $id
                 ");

    return mysqli_affected_rows($conn);
}

>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
function ubah_ketprestasi($data)
{
    global $conn;

<<<<<<< HEAD
    if (!can_manage_ketentuan()) {
        return 0;
    }

    $id = intval($data["id"] ?? 0);
    $det_prestasi = ucfirst(trim($data["det_prestasi"] ?? ""));
    $poin = intval($data["poin"] ?? 0);

    if ($id <= 0 || empty($det_prestasi)) {
        return 0;
    }

    $stmt = mysqli_prepare($conn, "UPDATE ket_prestasi SET det_prestasi = ?, poin_prestasi = ? WHERE id_prestasi = ?");
    mysqli_stmt_bind_param($stmt, "sii", $det_prestasi, $poin, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return mysqli_errno($conn) === 0 ? 1 : 0;
}

/**
 * Kelola carousel foto halaman login (Admin only)
 */
function ubah_carousel()
{
    global $conn;

    if (!can_manage_komponen()) {
        return 0;
    }

    if (!empty($_FILES["foto"]["name"][0])) {
        $namaFoto = [];
        $targetDir = dirname(__DIR__) . '/img/';
        if (!is_dir($targetDir)) {
            @mkdir($targetDir, 0755, true);
        }

        $count = count($_FILES["foto"]["name"]);
        for ($i = 0; $i < $count; $i++) {
            $name = $_FILES["foto"]["name"][$i];
            $tmp = $_FILES["foto"]["tmp_name"][$i];
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                echo "<script>alert('Format foto carousel tidak didukung!');</script>";
                return 0;
            }

            $safe_name = 'carousel_' . bin2hex(random_bytes(8)) . '.' . $ext;
            if (move_uploaded_file($tmp, $targetDir . $safe_name)) {
                $namaFoto[] = $safe_name;
            }
        }

        if (!empty($namaFoto)) {
            $foto_str = implode(",", $namaFoto);
            $stmt = mysqli_prepare($conn, "UPDATE komponen SET isi_komponen = ? WHERE nama_komponen = 'login_carousel'");
            mysqli_stmt_bind_param($stmt, "s", $foto_str);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            return 1;
        }
    }

    return 0;
}

/**
 * Kelola slider foto beranda index (Admin only)
 */
function ubah_fotoIndex()
{
    global $conn;

    if (!can_manage_komponen()) {
        return 0;
    }

    if (!empty($_FILES["foto"]["name"][0])) {
        $namaFoto = [];
        $targetDir = dirname(__DIR__) . '/img/';
        if (!is_dir($targetDir)) {
            @mkdir($targetDir, 0755, true);
        }

        $count = count($_FILES["foto"]["name"]);
        for ($i = 0; $i < $count; $i++) {
            $name = $_FILES["foto"]["name"][$i];
            $tmp = $_FILES["foto"]["tmp_name"][$i];
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                echo "<script>alert('Format foto beranda tidak didukung!');</script>";
                return 0;
            }

            $safe_name = 'index_' . bin2hex(random_bytes(8)) . '.' . $ext;
            if (move_uploaded_file($tmp, $targetDir . $safe_name)) {
                $namaFoto[] = $safe_name;
            }
        }

        if (!empty($namaFoto)) {
            $foto_str = implode(",", $namaFoto);
            $stmt = mysqli_prepare($conn, "UPDATE komponen SET isi_komponen = ? WHERE nama_komponen = 'foto_index'");
            mysqli_stmt_bind_param($stmt, "s", $foto_str);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            return 1;
        }
    }

    return 0;
}

/**
 * Ubah data guru (Admin only)
 */
=======
    $id = $data["id"];
    $det_prestasi = htmlspecialchars($data["det_prestasi"]);
    $poin = htmlspecialchars($data["poin"]);

    mysqli_query($conn, "UPDATE ket_prestasi SET 
                 det_prestasi = '$det_prestasi', 
                 poin_prestasi = '$poin'
                 WHERE id_prestasi = $id
                 ");

    return mysqli_affected_rows($conn);
}

function ubah_carousel()
{
    global $conn;
    if (!empty($_FILES["foto"]["name"][0])) {
        $result = [];
        for ($i = 0; $i < count($_FILES["foto"]["name"]); $i++) {
            $ekstensiFotoValid = ['jpg', 'jpeg', 'png'];
            $ekstensiFoto = explode(".", $_FILES["foto"]["name"][$i]);
            $ekstensiFoto = strtolower(end($ekstensiFoto));
            if (!in_array($ekstensiFoto, $ekstensiFotoValid)) {
                echo "<script>
                        alert('Ekstensi Foto dilarang!');
                        </script>";
                return false; // agar fungsi tambah tidak dijalankan
            }
            move_uploaded_file($_FILES["foto"]["tmp_name"][$i], 'img/' . $_FILES["foto"]["name"][$i]);
            $namaFoto[] = $_FILES['foto']['name'][$i];
        }
        $foto = implode(",", $namaFoto);

        mysqli_query($conn, "UPDATE komponen SET isi_komponen = '$foto' WHERE nama_komponen = 'login_carousel'");
    }

    return mysqli_affected_rows($conn);
}

function ubah_fotoIndex()
{
    global $conn;
    if (!empty($_FILES["foto"]["name"][0])) {
        $result = [];
        for ($i = 0; $i < count($_FILES["foto"]["name"]); $i++) {
            $ekstensiFotoValid = ['jpg', 'jpeg', 'png'];
            $ekstensiFoto = explode(".", $_FILES["foto"]["name"][$i]);
            $ekstensiFoto = strtolower(end($ekstensiFoto));
            if (!in_array($ekstensiFoto, $ekstensiFotoValid)) {
                echo "<script>
                        alert('Ekstensi Foto dilarang!');
                        </script>";
                return false; // agar fungsi tambah tidak dijalankan
            }
            move_uploaded_file($_FILES["foto"]["tmp_name"][$i], 'img/' . $_FILES["foto"]["name"][$i]);
            $namaFoto[] = $_FILES['foto']['name'][$i];
        }
        $foto = implode(",", $namaFoto);

        mysqli_query($conn, "UPDATE komponen SET isi_komponen = '$foto' WHERE nama_komponen = 'foto_index'");
    }

    return mysqli_affected_rows($conn);
}

>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
function ubah_guru($data)
{
    global $conn;

<<<<<<< HEAD
    if (!can_manage_guru()) {
        echo "<script>alert('Akses ditolak! Hanya Administrator yang berhak mengubah data guru.');</script>";
        return 0;
    }

    $id = intval($data["id"] ?? 0);
    $nip = trim($data["nip"] ?? "");
    $nama = trim($data["nama"] ?? "");
    $email = trim($data["email"] ?? "");

    if ($id <= 0 || empty($nip) || empty($nama)) {
        return 0;
    }

    $nama_clean = ucwords(strtolower($nama));
    $stmt = mysqli_prepare($conn, "UPDATE guru_pembina SET nip = ?, nama_guru = ?, email = ? WHERE id_guru = ?");
    mysqli_stmt_bind_param($stmt, "sssi", $nip, $nama_clean, $email, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return mysqli_errno($conn) === 0 ? 1 : 0;
}

/**
 * Ubah biodata siswa (Admin & Guru)
 */
=======
    $id = $_POST["id"];
    $nip = htmlspecialchars($data["nip"]);
    $nama = htmlspecialchars($data["nama"]);
    $email = htmlspecialchars($data["email"]);


    mysqli_query($conn, "UPDATE guru_pembina SET 
                 nip = '$nip',
                 nama_guru = '$nama', 
                 email = '$email'
                 WHERE id_guru = $id
                 ");

    return mysqli_affected_rows($conn);
}

>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
function ubah_siswa($data)
{
    global $conn;

<<<<<<< HEAD
    if (!can_manage_siswa()) {
        echo "<script>alert('Akses ditolak! Hanya Administrator dan Guru yang berhak mengubah data siswa.');</script>";
        return 0;
    }

    $id = intval($data["id"] ?? 0);
    $kelas = intval($data["kelas"] ?? 0);
    $jurusan = intval($data["jurusan"] ?? 0);
    $nis = trim($data["nis"] ?? "");
    $nama = trim($data["nama"] ?? "");
    $email = trim($data["email"] ?? "");
    $fotoLama = trim($data["fotoLama"] ?? "");

    $nama_orang_tua = trim($data["nama_orang_tua"] ?? "");
    $nomor_whatsapp = trim($data["nomor_whatsapp"] ?? "");

    if ($id <= 0 || empty($nis) || empty($nama)) {
        return 0;
    }

    if (!isset($_FILES["foto"]) || $_FILES["foto"]["error"] === 4) {
        $foto = $fotoLama;
    } else {
        $foto_upload = upload();
        if ($foto_upload === false) {
            return 0;
        }
        $foto = $foto_upload;
    }

    $nama_clean = ucwords(strtolower($nama));
    $stmt = mysqli_prepare($conn, "UPDATE siswa SET id_kelas = ?, id_jurusan = ?, nis = ?, nama_siswa = ?, email = ?, foto = ? WHERE id_siswa = ?");
    mysqli_stmt_bind_param($stmt, "iissssi", $kelas, $jurusan, $nis, $nama_clean, $email, $foto, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // Update / insert data orang tua
    $cek_ortu = query("SELECT id_orangtua FROM orang_tua WHERE id_siswa = $id");
    $wali_clean = ucwords(strtolower($nama_orang_tua));
    if (empty($cek_ortu)) {
        $stmt_o = mysqli_prepare($conn, "INSERT INTO orang_tua (id_siswa, nama_orang_tua, nomor_whatsapp) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt_o, "iss", $id, $wali_clean, $nomor_whatsapp);
        mysqli_stmt_execute($stmt_o);
        mysqli_stmt_close($stmt_o);
    } else {
        $stmt_o = mysqli_prepare($conn, "UPDATE orang_tua SET nama_orang_tua = ?, nomor_whatsapp = ? WHERE id_siswa = ?");
        mysqli_stmt_bind_param($stmt_o, "ssi", $wali_clean, $nomor_whatsapp, $id);
        mysqli_stmt_execute($stmt_o);
        mysqli_stmt_close($stmt_o);
    }

    return mysqli_errno($conn) === 0 ? 1 : 0;
}

/**
 * Ubah password pengguna sendiri
 */
=======
    $id = $data["id"];
    $kelas = $data["kelas"];
    $jurusan = $data["jurusan"];
    $nis = htmlspecialchars($data["nis"]);
    $nama = htmlspecialchars(ucwords($data["nama"]));
    $email = htmlspecialchars($data["email"]);
    $fotoLama = $data["fotoLama"];
    
    // Data Orang Tua
    $nama_orang_tua = htmlspecialchars(ucwords($data["nama_orang_tua"] ?? ''));
    $nomor_whatsapp = htmlspecialchars($data["nomor_whatsapp"] ?? '');

    if ($_FILES["foto"]["error"] === 4) {
        $foto = $fotoLama;
    } else {
        $foto = upload();
    }

    if ($foto === false) {
        return false;
    }

    // Update tabel siswa
    mysqli_query($conn, "UPDATE siswa SET
                 id_kelas = '$kelas',
                 id_jurusan = '$jurusan',
                 nis = '$nis',
                 nama_siswa = '$nama',
                 email = '$email',
                 foto = '$foto'
                 WHERE id_siswa = $id
                 ");

    // Update atau Insert tabel orang_tua
    $cek_ortu = query("SELECT * FROM orang_tua WHERE id_siswa = $id");
    if (empty($cek_ortu)) {
        mysqli_query($conn, "INSERT INTO orang_tua (id_siswa, nama_orang_tua, nomor_whatsapp) VALUES ('$id', '$nama_orang_tua', '$nomor_whatsapp')");
    } else {
        mysqli_query($conn, "UPDATE orang_tua SET nama_orang_tua = '$nama_orang_tua', nomor_whatsapp = '$nomor_whatsapp' WHERE id_siswa = $id");
    }
    
    // Selama tidak ada error SQL, anggap berhasil meskipun tidak ada row yang berubah nilainya
    return mysqli_errno($conn) === 0 ? 1 : 0;
}

>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
function ubah_password($data, $id)
{
    global $conn;

<<<<<<< HEAD
    $id = intval($id);
    $username = trim($data["username"] ?? "");
    $pw_lama = $data["pw_lama"] ?? "";
    $pw_baru = $data["pw_baru"] ?? "";
    $con_pw_baru = $data["con_pw_baru"] ?? "";

    if ($id <= 0 || empty($pw_lama) || empty($pw_baru)) {
        return 0;
    }

    if ($pw_baru !== $con_pw_baru) {
        echo "<script>alert('Konfirmasi password baru tidak cocok!');</script>";
        return 0;
    }

    if (strlen($pw_baru) < 6) {
        echo "<script>alert('Password baru minimal 6 karakter!');</script>";
        return 0;
    }

    $is_guru = (strlen($username) === 16 || strlen($username) === 18);
    $table = $is_guru ? "guru_pembina" : "siswa";
    $id_col = $is_guru ? "id_guru" : "id_siswa";

    $stmt = mysqli_prepare($conn, "SELECT `password` FROM $table WHERE $id_col = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);

    if (!$row) {
        return 0;
    }

    $current_hash = $row["password"];
    $valid = password_verify($pw_lama, $current_hash) || ($pw_lama === $current_hash);

    if (!$valid) {
        echo "<script>alert('Password lama Anda salah!');</script>";
        return 0;
    }

    $new_hash = password_hash($pw_baru, PASSWORD_DEFAULT);
    $stmt_upd = mysqli_prepare($conn, "UPDATE $table SET `password` = ? WHERE $id_col = ?");
    mysqli_stmt_bind_param($stmt_upd, "si", $new_hash, $id);
    mysqli_stmt_execute($stmt_upd);
    mysqli_stmt_close($stmt_upd);

    return 1;
}

/**
 * Ubah email siswa sendiri
 */
function ubah_email($data, $id)
{
    global $conn;

    $id = intval($id);
    $email_baru = filter_var(trim($data["email_baru"] ?? ""), FILTER_SANITIZE_EMAIL);

    if ($id <= 0 || empty($email_baru) || !filter_var($email_baru, FILTER_VALIDATE_EMAIL)) {
        return 0;
    }

    $stmt = mysqli_prepare($conn, "UPDATE siswa SET `email` = ? WHERE id_siswa = ?");
    mysqli_stmt_bind_param($stmt, "si", $email_baru, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return mysqli_errno($conn) === 0 ? 1 : 0;
}

/**
 * Ubah foto siswa sendiri
 */
function ubah_foto($data, $id)
{
    global $conn;

    $id = intval($id);
    if ($id <= 0) return 0;

    if (!isset($_FILES["foto"]) || $_FILES["foto"]["error"] === 4) {
        echo "<script>alert('Foto siswa wajib dilampirkan!');</script>";
        return 0;
    }

    $foto = upload();
    if ($foto === false || empty($foto)) {
        return 0;
    }

    $stmt = mysqli_prepare($conn, "UPDATE siswa SET `foto` = ? WHERE id_siswa = ?");
    mysqli_stmt_bind_param($stmt, "si", $foto, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return mysqli_errno($conn) === 0 ? 1 : 0;
}

/**
 * Tambah catatan prestasi siswa (Admin, Guru, K3)
 */
function tambah_prestasi($data, $id)
{
    global $conn;

    if (!can_add_prestasi()) {
        echo "<script>alert('Akses ditolak! Anda tidak memiliki izin menambah prestasi siswa.');</script>";
        return 0;
    }

    $id = intval($id);
    $prestasi = intval($data["prestasi"] ?? 0);
    $tgl_lomba = trim($data["tgl_prestasi"] ?? date("Y-m-d"));

    if ($id <= 0 || $prestasi <= 0) {
        return 0;
    }

    $bukti = upload_doc();
    if (!$bukti) {
        return 0;
    }

    $p_row = query("SELECT poin_prestasi FROM ket_prestasi WHERE id_prestasi = $prestasi");
    if (empty($p_row)) return 0;
    $poin_bertambah = intval($p_row[0]["poin_prestasi"]);

    $stmt_ins = mysqli_prepare($conn, "INSERT INTO prestasi_siswa (`id_siswa`, `id_prestasi`, `poin_bertambah`, `tgl_prestasi`, `bukti`) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt_ins, "iiiss", $id, $prestasi, $poin_bertambah, $tgl_lomba, $bukti);
    mysqli_stmt_execute($stmt_ins);
    $affected = mysqli_stmt_affected_rows($stmt_ins);
    mysqli_stmt_close($stmt_ins);

    if ($affected > 0) {
        $stmt_upd = mysqli_prepare($conn, "UPDATE siswa SET jmlh_poin = jmlh_poin + ? WHERE id_siswa = ?");
        mysqli_stmt_bind_param($stmt_upd, "ii", $poin_bertambah, $id);
        mysqli_stmt_execute($stmt_upd);
        mysqli_stmt_close($stmt_upd);
        return 1;
    }

    return 0;
}

/**
 * CSRF Protection Token Helpers
 */
function get_csrf_token()
{
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}

function verify_csrf_token($token)
{
    return !empty($_SESSION["csrf_token"]) && !empty($token) && hash_equals($_SESSION["csrf_token"], $token);
}

/**
 * Verifikasi kata sandi akun Administrator saat ini untuk aksi berbahaya
 */
function verify_admin_password($password)
{
    global $conn;

    if (empty($password)) {
        return false;
    }

    if (!empty($_SESSION["nip"])) {
        $nip = $_SESSION["nip"];
        $stmt = mysqli_prepare($conn, "SELECT password FROM guru_pembina WHERE nip = ?");
        mysqli_stmt_bind_param($stmt, "s", $nip);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);
        if ($row) {
            return password_verify($password, $row["password"]) || ($password === $row["password"]);
        }
    }

    if (!empty($_SESSION["nis"])) {
        $nis = $_SESSION["nis"];
        $stmt = mysqli_prepare($conn, "SELECT password FROM siswa WHERE nis = ?");
        mysqli_stmt_bind_param($stmt, "s", $nis);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);
        if ($row) {
            return password_verify($password, $row["password"]) || ($password === $row["password"]);
        }
    }

    return false;
}

/**
 * Reset poin seluruh siswa menjadi 10 dan bersihkan seluruh histori pelanggaran serta prestasi (Admin only)
 */
function reset_poin()
{
    global $conn;

    if (!can_reset_poin()) {
        return 0;
    }

    // 1. Reset saldo poin seluruh siswa menjadi 10
    $q_siswa = mysqli_query($conn, "UPDATE siswa SET `jmlh_poin` = 10");

    // 2. Hapus seluruh data riwayat pelanggaran siswa
    $q_plgr = mysqli_query($conn, "DELETE FROM pelanggaran_siswa");

    // 3. Hapus seluruh berkas bukti dokumen prestasi di direktori dokumen/
    $dok_dir = dirname(__DIR__) . '/dokumen/';
    if (is_dir($dok_dir)) {
        $files = glob($dok_dir . '*');
        if ($files) {
            foreach ($files as $file) {
                if (is_file($file) && basename($file) !== '.gitkeep') {
                    @unlink($file);
                }
            }
        }
    }

    // 4. Hapus seluruh data riwayat prestasi siswa
    $q_prestasi = mysqli_query($conn, "DELETE FROM prestasi_siswa");

    return ($q_siswa && $q_plgr && $q_prestasi) ? 1 : 0;
}

/**
 * Upload berkas foto profil siswa dengan validasi MIME & ekstensi aman
 */
function upload()
{
    if (!isset($_FILES["foto"]) || $_FILES["foto"]["error"] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($_FILES["foto"]["error"] !== UPLOAD_ERR_OK) {
        return false;
    }

    $namaFile = $_FILES["foto"]["name"];
    $ukuranFile = $_FILES["foto"]["size"];
    $tmpName = $_FILES["foto"]["tmp_name"];

    $ekstensiFotoValid = ['jpg', 'jpeg', 'png', 'webp'];
    $ekstensiFoto = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    if (!in_array($ekstensiFoto, $ekstensiFotoValid)) {
        echo "<script>alert('Jenis file foto tidak didukung! Format yang diperbolehkan: jpg, jpeg, png, webp.');</script>";
        return false;
    }

    if ($ukuranFile > 5 * 1024 * 1024) {
        echo "<script>alert('Ukuran file foto maksimal 5MB!');</script>";
        return false;
    }

    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $tmpName);
        finfo_close($finfo);
        $allowed_mimes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($mime, $allowed_mimes)) {
            echo "<script>alert('Format MIME file foto tidak valid!');</script>";
=======
    $username = $data["username"];
    $pw_lama = htmlspecialchars($data["pw_lama"]);
    $pw_baru = htmlspecialchars($data["pw_baru"]);
    $con_pw_baru = htmlspecialchars($data["con_pw_baru"]);

    if (strlen($username) === 16 || strlen($username) === 18) {
        $passwordLama = mysqli_query($conn, "SELECT `password` FROM guru_pembina WHERE id_guru = $id")->fetch_assoc();
        if ($pw_lama === $passwordLama["password"]) {
            if ($pw_baru === $con_pw_baru) {
                mysqli_query($conn, "UPDATE guru_pembina SET `password` = '$pw_baru' WHERE id_guru = $id");
            } else {
                echo "<script>
                  alert('Konfirmasi password baru berbeda!');
                  </script>";
                return false;
            }
        } else {
            echo "<script>
                  alert('Password lama salah!');
                  </script>";
            return false;
        }
    } else {
        $passwordLama = mysqli_query($conn, "SELECT `password` FROM siswa WHERE id_siswa = $id")->fetch_assoc();
        if ($pw_lama === $passwordLama["password"]) {
            if ($pw_baru === $con_pw_baru) {
                mysqli_query($conn, "UPDATE siswa SET `password` = '$pw_baru' WHERE id_siswa = $id");
            } else {
                echo "<script>
                  alert('Konfirmasi password baru berbeda!');
                  </script>";
                return false;
            }
        } else {
            echo "<script>
                  alert('Password lama salah!');
                  </script>";
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
            return false;
        }
    }

<<<<<<< HEAD
    $namaFileBaru = bin2hex(random_bytes(16)) . '.' . $ekstensiFoto;
    $targetDir = dirname(__DIR__) . '/foto_siswa/';
    if (!is_dir($targetDir)) {
        @mkdir($targetDir, 0755, true);
    }

    if (move_uploaded_file($tmpName, $targetDir . $namaFileBaru)) {
        return $namaFileBaru;
    }

    return false;
}

/**
 * Upload berkas dokumen bukti sertifikat lomba dengan validasi aman
 */
function upload_doc()
{
    if (!isset($_FILES["dok"]) || $_FILES["dok"]["error"] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($_FILES["dok"]["error"] !== UPLOAD_ERR_OK) {
        return false;
    }

    $namaFile = $_FILES["dok"]["name"];
    $ukuranFile = $_FILES["dok"]["size"];
    $tmpName = $_FILES["dok"]["tmp_name"];

    $ekstensiDokValid = ['docx', 'pdf', 'doc', 'jpg', 'jpeg', 'png'];
    $ekstensiDok = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    if (!in_array($ekstensiDok, $ekstensiDokValid)) {
        echo "<script>alert('Jenis file dokumen tidak didukung! Format yang diperbolehkan: docx, pdf, doc, jpg, png.');</script>";
        return false;
    }

    if ($ukuranFile > 10 * 1024 * 1024) {
        echo "<script>alert('Ukuran file dokumen maksimal 10MB!');</script>";
        return false;
    }

    $namaFileBaru = bin2hex(random_bytes(16)) . '.' . $ekstensiDok;
    $targetDir = dirname(__DIR__) . '/dokumen/';
    if (!is_dir($targetDir)) {
        @mkdir($targetDir, 0755, true);
    }

    if (move_uploaded_file($tmpName, $targetDir . $namaFileBaru)) {
        return $namaFileBaru;
    }

    return false;
=======
    return mysqli_errno($conn) === 0 ? 1 : 0;
}

function ubah_email($data, $id)
{
    global $conn;
    $email_baru = htmlspecialchars($data["email_baru"]);

    mysqli_query($conn, "UPDATE siswa SET `email` = '$email_baru' WHERE id_siswa = $id");

    return mysqli_errno($conn) === 0 ? 1 : 0;
}

function ubah_foto($data, $id)
{
    global $conn;

    $fotoLama = $data["fotoLama"];

    if ($_FILES["foto"]["error"] === 4) {
        echo "<script>
              alert('Foto siswa wajib ada!');
              </script>";
        return false; // agar fungsi tambah tidak dijalankan
    } else {
        $foto = upload();
    }

    if ($foto === false) {
        return false;
    }

    mysqli_query($conn, "UPDATE siswa SET `foto` = '$foto' WHERE id_siswa = $id");

    return mysqli_errno($conn) === 0 ? 1 : 0;
}

function tambah_prestasi($data, $id)
{
    global $conn;

    $prestasi = intval(($data["prestasi"]));
    $tgl_lomba = $data["tgl_prestasi"];
    $bukti = upload_doc();

    if (!$bukti) {
        return false;
    }

    $poin_bertambah = mysqli_query($conn, "SELECT poin_prestasi FROM ket_prestasi WHERE id_prestasi = $prestasi")->fetch_assoc();
    $poin_siswa = mysqli_query($conn, "SELECT jmlh_poin FROM siswa WHERE id_siswa = $id")->fetch_assoc();
    $poin_bertambah = $poin_bertambah["poin_prestasi"];
    $poin_siswa = $poin_siswa["jmlh_poin"];

    $poin_akhir = $poin_siswa + $poin_bertambah;

    mysqli_query($conn, "UPDATE siswa SET jmlh_poin = $poin_akhir WHERE id_siswa = $id");

    mysqli_query($conn, "INSERT INTO prestasi_siswa (`id_siswa`, `id_prestasi`, `poin_bertambah`, `tgl_prestasi`, `bukti`) VALUES ('$id', '$prestasi', '$poin_bertambah', '$tgl_lomba', '$bukti')");

    return mysqli_affected_rows($conn);
}

function reset_poin()
{
    global $conn;

    mysqli_query($conn, "UPDATE siswa SET `jmlh_poin` = 100");

    return mysqli_affected_rows($conn);
}

function upload()
{
    $namaFile = $_FILES["foto"]["name"];
    $ukuranFile = $_FILES["foto"]["size"];
    $error = $_FILES["foto"]["error"];
    $tmpName = $_FILES["foto"]["tmp_name"];

    // if ( $error === 4 ) {
    //     echo "<script>
    //           alert('Foto siswa wajib ada!');
    //           </script>";
    //     return false; // agar fungsi tambah tidak dijalankan
    // }

    $ekstensiFotoValid = ['jpg', 'jpeg', 'png'];
    $ekstensiFoto = explode(".", $namaFile);
    $ekstensiFoto = strtolower(end($ekstensiFoto));

    // fungsi in_array untuk mencari suatu kata di dalam array yang akan menghasilkan false jika tidak ada dan true jika ada
    if (!in_array($ekstensiFoto, $ekstensiFotoValid)) {
        echo "<script>
              alert('Jenis file dilarang!');
              </script>";
        return false; // agar fungsi tambah tidak dijalankan
    }

    // cek ukuran gambar
    if ($ukuranFile > 20480000) {
        echo "<script>
              alert('Ukuran file foto terlalu besar!');
              </script>";
        return false; // agar fungsi tambah tidak dijalankan
    }

    $namaFileBaru = uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiFoto;

    // destinasinya relatif terhadap file functions ini
    // move_uploaded_file($tmpName, 'C:/xampp/htdocs/website_pelanggaran_siswa/foto_siswa/' . $namaFile);
    move_uploaded_file($tmpName, '../foto_siswa/' . $namaFileBaru);

    // mengembalikan nama filenya untuk ditamngkap $gambar di function tambah() agar namanya disimpan di database
    return $namaFileBaru;
}

function upload_doc()
{
    $namaFile = $_FILES["dok"]["name"];
    $ukuranFile = $_FILES["dok"]["size"];
    $error = $_FILES["dok"]["error"];
    $tmpName = $_FILES["dok"]["tmp_name"];

    $ekstensiDokValid = ['docx', 'pdf', 'doc'];
    $ekstensiDok = explode(".", $namaFile);
    $ekstensiDok = strtolower(end($ekstensiDok));

    // fungsi in_array untuk mencari suatu kata di dalam array yang akan menghasilkan false jika tidak ada dan true jika ada
    if (!in_array($ekstensiDok, $ekstensiDokValid)) {
        echo "<script>
              alert('Jenis file dilarang!');
              </script>";
        return false; // agar fungsi tambah tidak dijalankan
    }

    // cek ukuran gambar
    if ($ukuranFile > 1000000000) {
        echo "<script>
              alert('Ukuran file foto terlalu besar!');
              </script>";
        return false; // agar fungsi tambah tidak dijalankan
    }

    $namaFileBaru = uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiDok;

    // destinasinya relatif terhadap file functions ini
    // move_uploaded_file($tmpName, 'C:/xampp/htdocs/website_pelanggaran_siswa/foto_siswa/' . $namaFile);
    move_uploaded_file($tmpName, '../dokumen/' . $namaFileBaru);

    // mengembalikan nama filenya untuk ditamngkap $gambar di function tambah() agar namanya disimpan di database
    return $namaFileBaru;
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
}
