<?php
// Set timezone
date_default_timezone_set('Asia/Jakarta');

/**
 * Muat variabel lingkungan dari file .env di root proyek (jika ada)
 */
function load_env_file($envPath)
{
    if (!is_file($envPath) || !is_readable($envPath)) {
        return;
    }
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
            continue;
        }
        [$name, $value] = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);
        if ($value !== '' && (($value[0] === '"' && substr($value, -1) === '"') || ($value[0] === "'" && substr($value, -1) === "'"))) {
            $value = substr($value, 1, -1);
        }
        if ($name !== '' && getenv($name) === false && !isset($_ENV[$name])) {
            putenv("$name=$value");
            $_ENV[$name] = $value;
        }
    }
}

function env_val($key, $default = '')
{
    $val = getenv($key);
    if ($val !== false) {
        return $val;
    }
    return $_ENV[$key] ?? $default;
}

load_env_file(dirname(__DIR__) . '/.env');

$appDebug = filter_var(env_val('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOLEAN);
if (!$appDebug) {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
}

// Koneksi ke database
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $dbHost = env_val('DB_HOST', 'localhost');
    $dbUser = env_val('DB_USER', 'root');
    $dbPass = env_val('DB_PASS', '');
    $dbName = env_val('DB_NAME', 'db_skorkita_development');
    $dbPort = intval(env_val('DB_PORT', '3306')) ?: 3306;

    $conn = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName, $dbPort);
    mysqli_set_charset($conn, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log('SKORKITA DB connection error: ' . $e->getMessage());
    http_response_code(500);
    if ($appDebug) {
        die('Koneksi database gagal: ' . htmlspecialchars($e->getMessage()));
    }
    die('Sistem sedang mengalami gangguan koneksi database. Silakan hubungi administrator.');
}

/**
 * Kunci rahasia aplikasi untuk tanda tangan cookie Remember Me
 */
function get_app_secret()
{
    $key = env_val('APP_KEY', '');
    if ($key !== '' && $key !== 'ganti_dengan_random_secret_key_minimal_32_karakter_acak') {
        return $key;
    }
    return hash('sha256', __FILE__ . '|' . env_val('DB_NAME', 'db_skorkita_development') . '|' . php_uname('n'));
}

function make_remember_token($id, $identifier)
{
    return hash_hmac('sha256', intval($id) . '|' . trim((string)$identifier), get_app_secret());
}

function verify_remember_token($id, $identifier, $token)
{
    if (empty($token) || !is_string($token)) {
        return false;
    }
    return hash_equals(make_remember_token($id, $identifier), $token);
}

/**
 * Eksekusi query SELECT dan kembalikan array asosiatif
 */
function query($query)
{
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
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
function lapor($data, $pelapor)
{
    global $conn;

    if (empty($data["pelanggaran"]) || empty($data["nama"])) {
        return 0;
    }

    $id_pelanggar = intval($data["nama"]);
    $waktu_pelanggaran = date("Y-m-d H:i:s");
    $pelapor_clean = trim((string)$pelapor);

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
function tambah_guru($data)
{
    global $conn;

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
function tambah_siswa($data)
{
    global $conn;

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
    $hashed_password = password_hash($nis, PASSWORD_DEFAULT);

    $stmt_ins = mysqli_prepare($conn, "INSERT INTO siswa (`id_kelas`, `id_jurusan`, `nis`, `nama_siswa`, `email`, `jmlh_poin`, `role`, `foto`, `password`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt_ins, "iisssisss", $kelas, $jurusan, $nis, $nama_clean, $email, $default_poin, $role, $foto, $hashed_password);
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
function tambah_pelanggaran($data)
{
    global $conn;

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
function hapus_plgr($id)
{
    global $conn;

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
function hapus_ketprestasi($id)
{
    global $conn;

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
function hapus_guru($id)
{
    global $conn;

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
function hapus_siswa($id)
{
    global $conn;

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

    $stmt4 = mysqli_prepare($conn, "DELETE FROM prestasi WHERE id_siswa = ?");
    mysqli_stmt_bind_param($stmt4, "i", $id);
    mysqli_stmt_execute($stmt4);
    mysqli_stmt_close($stmt4);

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
function ubah_plgr($data)
{
    global $conn;

    if (!can_manage_ketentuan()) {
        return 0;
    }

    $id = intval($data["id"] ?? 0);
    $jenis_plgr = strtolower(trim($data["jenis_plgr"] ?? ""));
    $det_plgr = ucfirst(trim($data["det_plgr"] ?? ""));
    $poin = intval($data["poin"] ?? 0);

    if ($id <= 0 || empty($det_plgr) || $poin <= 0) {
        return 0;
    }

    try {
        $stmt = mysqli_prepare($conn, "UPDATE ket_pelanggaran SET jenis_pelanggaran = ?, det_pelanggaran = ?, poin_pelanggaran = ? WHERE id_pelanggaran = ?");
        mysqli_stmt_bind_param($stmt, "ssii", $jenis_plgr, $det_plgr, $poin, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return 1;
    } catch (mysqli_sql_exception $e) {
        error_log('ubah_plgr error: ' . $e->getMessage());
        return 0;
    }
}

/**
 * Ubah ketentuan prestasi (Admin & Guru)
 */
function ubah_ketprestasi($data)
{
    global $conn;

    if (!can_manage_ketentuan()) {
        return 0;
    }

    $id = intval($data["id"] ?? 0);
    $det_prestasi = ucfirst(trim($data["det_prestasi"] ?? ""));
    $poin = intval($data["poin"] ?? 0);

    if ($id <= 0 || empty($det_prestasi) || $poin <= 0) {
        return 0;
    }

    try {
        $stmt = mysqli_prepare($conn, "UPDATE ket_prestasi SET det_prestasi = ?, poin_prestasi = ? WHERE id_prestasi = ?");
        mysqli_stmt_bind_param($stmt, "sii", $det_prestasi, $poin, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return 1;
    } catch (mysqli_sql_exception $e) {
        error_log('ubah_ketprestasi error: ' . $e->getMessage());
        return 0;
    }
}

/**
 * Validasi gambar yang diunggah (ekstensi, ukuran, dan MIME type)
 */
function validate_uploaded_image($tmpName, $origName, $size, $maxBytes = 5242880)
{
    $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
        return [false, 'Format file tidak didukung! Gunakan jpg, jpeg, png, atau webp.'];
    }
    if ($size <= 0 || $size > $maxBytes) {
        return [false, 'Ukuran file gambar maksimal 5MB!'];
    }
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $tmpName);
        finfo_close($finfo);
        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return [false, 'Format MIME file gambar tidak valid!'];
        }
    }
    return [true, $ext];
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

        $count = min(5, count($_FILES["foto"]["name"]));
        for ($i = 0; $i < $count; $i++) {
            if (($_FILES["foto"]["error"][$i] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                continue;
            }
            $name = $_FILES["foto"]["name"][$i];
            $tmp = $_FILES["foto"]["tmp_name"][$i];
            $size = $_FILES["foto"]["size"][$i] ?? 0;

            [$ok, $info] = validate_uploaded_image($tmp, $name, $size);
            if (!$ok) {
                echo "<script>alert(" . json_encode($info) . ");</script>";
                return 0;
            }

            $safe_name = 'carousel_' . bin2hex(random_bytes(8)) . '.' . $info;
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

        $count = min(5, count($_FILES["foto"]["name"]));
        for ($i = 0; $i < $count; $i++) {
            if (($_FILES["foto"]["error"][$i] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                continue;
            }
            $name = $_FILES["foto"]["name"][$i];
            $tmp = $_FILES["foto"]["tmp_name"][$i];
            $size = $_FILES["foto"]["size"][$i] ?? 0;

            [$ok, $info] = validate_uploaded_image($tmp, $name, $size);
            if (!$ok) {
                echo "<script>alert(" . json_encode($info) . ");</script>";
                return 0;
            }

            $safe_name = 'index_' . bin2hex(random_bytes(8)) . '.' . $info;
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
function ubah_guru($data)
{
    global $conn;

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
    try {
        $stmt = mysqli_prepare($conn, "UPDATE guru_pembina SET nip = ?, nama_guru = ?, email = ? WHERE id_guru = ?");
        mysqli_stmt_bind_param($stmt, "sssi", $nip, $nama_clean, $email, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return 1;
    } catch (mysqli_sql_exception $e) {
        error_log('ubah_guru error: ' . $e->getMessage());
        return 0;
    }
}

/**
 * Ubah biodata siswa (Admin & Guru)
 */
function ubah_siswa($data)
{
    global $conn;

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

    if ($id <= 0 || $kelas <= 0 || $jurusan <= 0 || empty($nis) || empty($nama)) {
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
    try {
        $stmt = mysqli_prepare($conn, "UPDATE siswa SET id_kelas = ?, id_jurusan = ?, nis = ?, nama_siswa = ?, email = ?, foto = ? WHERE id_siswa = ?");
        mysqli_stmt_bind_param($stmt, "iissssi", $kelas, $jurusan, $nis, $nama_clean, $email, $foto, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        // Update / insert data orang tua
        $cek_ortu = query("SELECT id_orang_tua FROM orang_tua WHERE id_siswa = $id");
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

        return 1;
    } catch (mysqli_sql_exception $e) {
        error_log('ubah_siswa error: ' . $e->getMessage());
        return 0;
    }
}

/**
 * Ubah password pengguna
 */
function ubah_password($data, $id)
{
    global $conn;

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

    if (isset($_SESSION["admin"])) {
        $is_guru = (strlen($username) === 16 || strlen($username) === 18);
    } else {
        $is_guru = !empty($_SESSION["nip"]) && empty($_SESSION["id_siswa"]);
    }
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

    try {
        $stmt = mysqli_prepare($conn, "UPDATE siswa SET `email` = ? WHERE id_siswa = ?");
        mysqli_stmt_bind_param($stmt, "si", $email_baru, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return 1;
    } catch (mysqli_sql_exception $e) {
        error_log('ubah_email error: ' . $e->getMessage());
        return 0;
    }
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

    try {
        $stmt = mysqli_prepare($conn, "UPDATE siswa SET `foto` = ? WHERE id_siswa = ?");
        mysqli_stmt_bind_param($stmt, "si", $foto, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return 1;
    } catch (mysqli_sql_exception $e) {
        error_log('ubah_foto error: ' . $e->getMessage());
        return 0;
    }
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

    $p_row = query("SELECT poin_prestasi FROM ket_prestasi WHERE id_prestasi = $prestasi");
    if (empty($p_row)) return 0;
    $poin_bertambah = intval($p_row[0]["poin_prestasi"]);

    $bukti = upload_doc();
    if (!$bukti) {
        return 0;
    }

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
            return false;
        }
    }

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

    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $tmpName);
        finfo_close($finfo);
        $allowed_mimes = [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/zip',
            'application/octet-stream',
            'image/jpeg',
            'image/png',
        ];
        if (!in_array($mime, $allowed_mimes, true)) {
            echo "<script>alert('Format MIME dokumen tidak valid!');</script>";
            return false;
        }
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
}
