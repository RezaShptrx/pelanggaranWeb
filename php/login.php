<?php
session_start();
require 'functions.php';

<<<<<<< HEAD
// Auto-login via cookie guru
if (isset($_COOKIE["gk"]) && isset($_COOKIE["gu"])) {
    $gk = intval($_COOKIE["gk"]);
    $gu = $_COOKIE["gu"];

    if ($gk > 0) {
        $stmt = mysqli_prepare($conn, "SELECT id_guru, nip, nama_guru, role FROM guru_pembina WHERE id_guru = ?");
        mysqli_stmt_bind_param($stmt, "i", $gk);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $result = $res ? mysqli_fetch_assoc($res) : null;
        mysqli_stmt_close($stmt);

        if ($result && $gu === hash('gost', $result["nip"])) {
            $role_db = strtolower(trim($result["role"]));
            $_SESSION["login"] = true;
            $_SESSION[$role_db] = true;
            $_SESSION["id"] = $result["id_guru"];
            $_SESSION["nip"] = $result["nip"];
            $_SESSION["nama"] = $result["nama_guru"];
            header("Location: ./login.php");
            exit;
        }
    }
}

// Auto-login via cookie siswa
if (isset($_COOKIE["sk"]) && isset($_COOKIE["su"])) {
    $sk = intval($_COOKIE["sk"]);
    $su = $_COOKIE["su"];

    if ($sk > 0) {
        $stmt = mysqli_prepare($conn, "SELECT id_siswa, nis, nama_siswa, role FROM siswa WHERE id_siswa = ?");
        mysqli_stmt_bind_param($stmt, "i", $sk);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $result = $res ? mysqli_fetch_assoc($res) : null;
        mysqli_stmt_close($stmt);

        if ($result && $su === hash('gost', $result["nis"])) {
            $role_db = strtolower(trim($result["role"]));
            $_SESSION["login"] = true;
            $_SESSION[$role_db] = true;
            $_SESSION["id_siswa"] = $result["id_siswa"];
            $_SESSION["nis"] = $result["nis"];
            $_SESSION["id"] = $result["id_siswa"];
            $_SESSION["nama"] = $result["nama_siswa"];
            header("Location: ./login.php");
            exit;
        }
    }
}

// Jika sudah ada sesi aktif, langsung arahkan ke index
=======
$carousel = mysqli_query($conn, "SELECT isi_komponen FROM komponen WHERE nama_komponen = 'login_carousel'")->fetch_assoc();

if (isset($_COOKIE["gk"]) && isset($_COOKIE["gu"]) && isset($_COOKIE["gr"])) {
    $gk = $_COOKIE["gk"];
    $gu = $_COOKIE["gu"];
    $gr = $_COOKIE["gr"];

    $query = mysqli_query($conn, "SELECT * FROM guru_pembina WHERE id_guru = $gk");
    $result = mysqli_fetch_assoc($query);

    if ($gu === hash('gost', $result["nip"])) {
        $_SESSION["login"] = true;
        $_SESSION["$gr"] = true;
        $_SESSION["id"] = $result["id_guru"];
        $_SESSION["nip"] = $result["nip"];
    }

    header("Location: ./login.php");
}

if (isset($_COOKIE["sk"]) && isset($_COOKIE["su"]) && isset($_COOKIE["sr"])) {
    $sk = $_COOKIE["sk"];
    $su = $_COOKIE["su"];
    $sr = $_COOKIE["sr"];

    $query = mysqli_query($conn, "SELECT * FROM siswa WHERE id_siswa = $sk");
    $result = mysqli_fetch_assoc($query);

    if ($su === hash('gost', $result["nis"])) {
        $_SESSION["login"] = true;
        $_SESSION["$sr"] = true;
        $_SESSION["id_siswa"] = $result["id_siswa"];
        $_SESSION["nis"] = $result["nis"];
        $_SESSION["id"] = $id_siswa;
    }
    header("Location: ./login.php");
}

>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
if (isset($_SESSION["login"])) {
    header('Location: ./../index.php');
    exit;
}

<<<<<<< HEAD
// Proses autentikasi
if (isset($_POST["login"])) {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    // 16 atau 18 digit: Akun Guru / Staf
    if (strlen($username) === 16 || strlen($username) === 18) {
        $stmt = mysqli_prepare($conn, "SELECT `id_guru`, `nip`, `nama_guru`, `role`, `password` FROM guru_pembina WHERE nip = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);

        if ($res && mysqli_num_rows($res) === 1) {
            $result = mysqli_fetch_assoc($res);
            mysqli_stmt_close($stmt);

            $stored_pw = $result["password"];
            $valid = password_verify($password, $stored_pw) || ($password === $stored_pw);

            if ($valid) {
                // Auto-upgrade plain password to secure bcrypt hash
                if ($password === $stored_pw) {
                    $new_hash = password_hash($password, PASSWORD_DEFAULT);
                    $upd_stmt = mysqli_prepare($conn, "UPDATE guru_pembina SET `password` = ? WHERE id_guru = ?");
                    mysqli_stmt_bind_param($upd_stmt, "si", $new_hash, $result["id_guru"]);
                    mysqli_stmt_execute($upd_stmt);
                    mysqli_stmt_close($upd_stmt);
                }

                $role_lower = strtolower(trim($result["role"]));
                $_SESSION["login"] = true;
                $_SESSION["id"] = $result["id_guru"];
                $_SESSION["nip"] = $result["nip"];
                $_SESSION["nama"] = $result["nama_guru"];

                if ($role_lower === "admin") {
                    $_SESSION["admin"] = true;
                    $_SESSION["admgr"] = true;
                } else {
                    $_SESSION["guru"] = true;
                }

                $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
                $role = $result["role"];
                $nama_user = $result["nama_guru"];

                if (isset($_POST["remember"])) {
                    setcookie('gk', (string)$result["id_guru"], ['expires' => time() + 60 * 30, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
                    setcookie('gu', hash('gost', $username), ['expires' => time() + 60 * 30, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
                }

                $log_stmt = mysqli_prepare($conn, "INSERT INTO `user_log` (`ip_user`, `username`, `nama_user`, `role`) VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($log_stmt, "ssss", $ip, $username, $nama_user, $role);
                mysqli_stmt_execute($log_stmt);
                mysqli_stmt_close($log_stmt);

                header('Location: ./../index.php');
                exit;
            } else {
                $error = true;
            }
        } else {
            mysqli_stmt_close($stmt);
            $error = true;
        }
    // 5 digit: Akun Siswa / OSIS / K3
    } elseif (strlen($username) === 5) {
        $stmt = mysqli_prepare($conn, "SELECT `id_siswa`, `nis`, `nama_siswa`, `role`, `password` FROM siswa WHERE nis = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);

        if ($res && mysqli_num_rows($res) === 1) {
            $result = mysqli_fetch_assoc($res);
            mysqli_stmt_close($stmt);

            $stored_pw = $result["password"];
            $valid = password_verify($password, $stored_pw) || ($password === $stored_pw);

            if ($valid) {
                // Auto-upgrade plain password to secure bcrypt hash
                if ($password === $stored_pw) {
                    $new_hash = password_hash($password, PASSWORD_DEFAULT);
                    $upd_stmt = mysqli_prepare($conn, "UPDATE siswa SET `password` = ? WHERE id_siswa = ?");
                    mysqli_stmt_bind_param($upd_stmt, "si", $new_hash, $result["id_siswa"]);
                    mysqli_stmt_execute($upd_stmt);
                    mysqli_stmt_close($upd_stmt);
                }

                $id_siswa = $result["id_siswa"];
                $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
                $role_lower = strtolower(trim($result["role"]));
                $nama_user = $result["nama_siswa"];

                $_SESSION["login"] = true;
                $_SESSION["nis"] = $result["nis"];
                $_SESSION["nama"] = $result["nama_siswa"];
                $_SESSION["id_siswa"] = $id_siswa;
                $_SESSION["id"] = $id_siswa;

                if ($role_lower === "admin") {
                    $_SESSION["admin"] = true;
                    $_SESSION["admsis"] = true;
                } elseif ($role_lower === "osis") {
                    $_SESSION["osis"] = true;
                } elseif ($role_lower === "k3") {
                    $_SESSION["k3"] = true;
                } else {
                    $_SESSION["siswa"] = true;
                }

                if (isset($_POST["remember"])) {
                    setcookie('sk', (string)$id_siswa, ['expires' => time() + 60 * 30, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
                    setcookie('su', hash('gost', $username), ['expires' => time() + 60 * 30, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
                }

                $log_stmt = mysqli_prepare($conn, "INSERT INTO `user_log` (`ip_user`, `username`, `nama_user`, `role`) VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($log_stmt, "ssss", $ip, $username, $nama_user, $role_lower);
                mysqli_stmt_execute($log_stmt);
                mysqli_stmt_close($log_stmt);

                if (isset($_SESSION["siswa"])) {
                    header("Location: ./halaman_siswa.php");
                } else {
                    header('Location: ./../index.php');
                }
                exit;
            } else {
                $error = true;
            }
        } else {
            mysqli_stmt_close($stmt);
=======
if (isset($_POST["login"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    if (strlen($username) === 16 || strlen($username) === 18) {
        $query = mysqli_query($conn, "SELECT `id_guru`, `nip`, `nama_guru`, `role` FROM guru_pembina WHERE nip = '$username' AND password = '$password'");

        if (mysqli_num_rows($query) === 1) {
            $result = mysqli_fetch_assoc($query);

            if ($result["role"] === "admin") {
                $_SESSION["admin"] = true;
                $_SESSION["admgr"] = true;
                $_SESSION["login"] = true;
                $_SESSION["id"] = $result["id_guru"];
                $_SESSION["nip"] = $result["nip"];
            } else {
                $_SESSION["login"] = true;
                $_SESSION["guru"] = true;
                $_SESSION["id"] = $result["id_guru"];
                $_SESSION["nip"] = $result["nip"];
            }

            $ip = $_SERVER['REMOTE_ADDR'];
            $role = $result["role"];
            $nama_user = $result["nama_guru"];

            if (isset($_POST["remember"])) {
                setcookie('gk', $result["id_guru"], time() + 60 * 30);
                setcookie('gu', hash('gost', $username), time() + 60 * 30);
                setcookie('gr', $role, time() + 60 * 30);
            }
            mysqli_query($conn, "INSERT INTO `user_log` (`ip_user`, `username`, `nama_user`, `role`) VALUES ('$ip', '$username', '$nama_user', '$role')");
            header('Location: ./../index.php');
        } else {
            $error = true;
        }
    } elseif (strlen($username) === 5) {
        $query = mysqli_query($conn, "SELECT `id_siswa`, `nis`, `nama_siswa`, `role` FROM siswa WHERE nis = '$username' AND password = '$password'");

        if (mysqli_num_rows($query) === 1) {
            $result = mysqli_fetch_assoc($query);

            $_SESSION["login"] = true;
            $_SESSION["nis"] = $result["nis"];

            $id_siswa = $result["id_siswa"];
            $ip = $_SERVER['REMOTE_ADDR'];
            $role = $result["role"];
            $nama_user = $result["nama_siswa"];
            $role = $result["role"];

            if ($role === "admin") {
                $_SESSION["admin"] = true;
                $_SESSION["login"] = true;
                $_SESSION["admsis"] = true;
                $_SESSION["id_siswa"] = $id_siswa;
            }

            if ($role === "osis") {
                $_SESSION["osis"] = true;
                $_SESSION["id_siswa"] = $id_siswa;
            }

            if ($role === "siswa") {
                $_SESSION["siswa"] = true;
                $_SESSION["id_siswa"] = $id_siswa;
            }

            if (isset($_POST["remember"])) {
                setcookie('sk', $id_siswa, time() + 60 * 30);
                setcookie('su', hash('gost', $username), time() + 60 * 30);
                setcookie('sr', $role, time() + 60 * 30);
            }

            mysqli_query($conn, "INSERT INTO `user_log` (`ip_user`, `username`, `nama_user`, `role`) VALUES ('$ip', '$username', '$nama_user', '$role')");
            if (isset($_SESSION["siswa"])) {
                header("Location: ./halaman_siswa.php");
            } else {
                header('Location: ./../index.php');
            }
        } else {
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
            $error = true;
        }
    } else {
        $unknown = true;
    }
}
<<<<<<< HEAD
?>
<!DOCTYPE html>
<html lang="id" class="h-full">
=======

?>

<!DOCTYPE html>
<html lang="id">
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<<<<<<< HEAD
    <title>Masuk | Skorkita SMKN 12 Jakarta</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" type="image/png" href="../img/logosmk12.png">

    <!-- Tailwind CSS CDN -->
=======
    <title>Masuk | OSIS SMKN 12 JAKARTA</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <link rel="icon" href="../img/logosmk12.png">

    <!-- Tailwind CSS -->
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
<<<<<<< HEAD
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
=======
                        sans: ['"Inter"', 'sans-serif'],
                        serif: ['"Lora"', 'serif'],
                    },
                    colors: {
                        primary: '#aacddc',
                        secondary: '#6FA8BF',
                        hover: '#5e8d9fff',
                        tertiary: '#EFBE9D',
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
                    }
                }
            }
        }
    </script>
</head>
<<<<<<< HEAD
<body class="bg-slate-50 text-slate-900 font-sans antialiased min-h-full flex flex-col justify-between selection:bg-blue-600 selection:text-white">

    <!-- Header Navigasi Minimalis -->
    <header class="w-full bg-white/95 backdrop-blur border-b border-slate-200/80 sticky top-0 z-30">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="../index.php" class="flex items-center gap-3 group">
                <img src="../img/logosmk12.png" alt="Logo SMKN 12 Jakarta" class="w-9 h-9 object-contain transition-transform group-hover:scale-105">
                <div class="flex flex-col">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">SMK Negeri 12 Jakarta</span>
                    <span class="text-sm font-extrabold tracking-tight text-slate-900 group-hover:text-blue-600 transition-colors">SKORKITA</span>
                </div>
            </a>

            <a href="../index.php" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 px-3 py-1.5 rounded-lg hover:bg-slate-100 transition-colors">
                <i class="bi bi-arrow-left text-sm"></i>
                <span class="hidden sm:inline">Kembali ke Beranda</span>
                <span class="sm:hidden">Beranda</span>
            </a>
        </div>
    </header>

    <!-- Kartu Login Terpusat (Centered Minimal Card) -->
    <main class="flex-grow flex items-center justify-center px-4 sm:px-6 py-10 sm:py-16">
        <div class="w-full max-w-[440px]">
            
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-[0_10px_30px_-15px_rgba(15,23,42,0.08)] p-6 sm:p-8">
                
                <!-- Identitas & Judul -->
                <div class="text-center mb-6">
                    <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-slate-50 border border-slate-200/80 p-2.5 mb-3.5 shadow-sm">
                        <img src="../img/logosmk12.png" alt="Logo SMKN 12 Jakarta" class="w-full h-full object-contain">
                    </div>
                    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Masuk ke Portal</h1>
                    <p class="text-xs text-slate-500 mt-1">Sistem Poin Kedisiplinan & Prestasi Terpadu</p>
                </div>

                <!-- Segmented Role Helper (Memudahkan Siswa / Guru) -->
                <div class="bg-slate-100/90 p-1 rounded-xl flex items-center gap-1 mb-5 border border-slate-200/60" role="tablist">
                    <button type="button" id="tab-siswa" onclick="setRole('siswa')" role="tab" aria-selected="true"
                        class="flex-1 py-1.5 px-3 text-xs font-bold rounded-lg bg-white text-slate-900 shadow-sm border border-slate-200 transition-all cursor-pointer">
                        <i class="bi bi-mortarboard-fill mr-1 text-blue-600"></i> Siswa / Osis
                    </button>
                    <button type="button" id="tab-guru" onclick="setRole('guru')" role="tab" aria-selected="false"
                        class="flex-1 py-1.5 px-3 text-xs font-semibold rounded-lg text-slate-500 hover:text-slate-800 transition-all cursor-pointer">
                        <i class="bi bi-person-workspace mr-1"></i> Guru / Staff
                    </button>
                </div>

                <!-- Notifikasi Kesalahan -->
                <?php if (isset($error)) : ?>
                    <div class="mb-5 p-3 rounded-xl bg-red-50 border border-red-200/90 text-red-700 text-xs font-medium flex items-start gap-2.5" role="alert">
                        <i class="bi bi-exclamation-circle-fill text-red-500 text-base shrink-0 mt-0.5"></i>
                        <div class="leading-relaxed">
                            <span class="font-bold block text-red-800">Autentikasi Gagal</span>
                            Username atau kata sandi tidak cocok. Silakan cek kembali data Anda.
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (isset($unknown)) : ?>
                    <div class="mb-5 p-3 rounded-xl bg-amber-50 border border-amber-200/90 text-amber-800 text-xs font-medium flex items-start gap-2.5" role="alert">
                        <i class="bi bi-exclamation-triangle-fill text-amber-600 text-base shrink-0 mt-0.5"></i>
                        <div class="leading-relaxed">
                            <span class="font-bold block text-amber-900">Format Tidak Dikenal</span>
                            Gunakan 5 digit NIS (Siswa) atau 16/18 digit NIP (Guru).
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Form Login -->
                <form action="" method="post" class="space-y-4">
                    <!-- Input Username -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="username" id="username-label" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                                NIS Siswa (5 Digit)
                            </label>
                            <span id="role-badge" class="text-[10px] font-semibold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-full border border-blue-200/50">
                                5 Digit
                            </span>
                        </div>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="bi bi-person-badge text-base"></i>
                            </span>
                            <input type="text" name="username" id="username" required autofocus autocomplete="username" inputmode="numeric"
                                class="w-full pl-10 pr-4 py-2.5 text-sm bg-white border border-slate-300 rounded-xl text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all font-medium"
                                placeholder="Contoh: 12345">
                        </div>
                        <p id="username-hint" class="mt-1 text-[11px] text-slate-500">
                            Masukkan 5 digit Nomor Induk Siswa terdaftar
                        </p>
                    </div>

                    <!-- Input Password -->
                    <div>
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="bi bi-key text-base"></i>
                            </span>
                            <input type="password" name="password" id="password" required autocomplete="current-password"
                                class="w-full pl-10 pr-11 py-2.5 text-sm bg-white border border-slate-300 rounded-xl text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all font-medium"
                                placeholder="Masukkan kata sandi">
                            <button type="button" onclick="togglePassword('password', this)" aria-label="Tampilkan atau sembunyikan kata sandi"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none transition-colors cursor-pointer">
                                <i class="bi bi-eye text-base"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between pt-0.5">
                        <label class="flex items-center gap-2 cursor-pointer select-none">
                            <input type="checkbox" name="remember" id="remember"
                                class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500/20 cursor-pointer">
                            <span class="text-xs font-medium text-slate-600">Ingat sesi saya</span>
                        </label>
                    </div>

                    <!-- Tombol Submit -->
                    <button type="submit" name="login"
                        class="w-full mt-2 py-2.5 px-4 rounded-xl text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-200 transition-all shadow-sm cursor-pointer flex items-center justify-center gap-2">
                        <span>Masuk ke Akun</span>
                        <i class="bi bi-arrow-right text-base"></i>
                    </button>
                </form>

                <!-- Footer Bantuan Di Dalam Kartu -->
                <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                    <span class="inline-flex items-center gap-1 text-slate-400">
                        <i class="bi bi-lock-fill text-slate-400"></i> Sesi Aman
                    </span>
                    <span class="text-slate-600 font-medium">Bantuan: Tim Kesiswaan</span>
                </div>

            </div>

        </div>
    </main>

    <!-- Footer Bersih Institusional -->
    <footer class="w-full bg-white border-t border-slate-200/80 py-4">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500 text-center sm:text-left">
            <span class="font-medium text-slate-700">&copy; Copyright 2022, RPL A0204. All rights reserved.</span>
            <span class="text-slate-400">updated 2026, RPL R2809.</span>
        </div>
    </footer>

    <!-- Script Pengubah Peran & Toggle Password -->
    <script>
        function setRole(role) {
            const tabSiswa = document.getElementById('tab-siswa');
            const tabGuru = document.getElementById('tab-guru');
            const usernameInput = document.getElementById('username');
            const usernameLabel = document.getElementById('username-label');
            const usernameHint = document.getElementById('username-hint');
            const roleBadge = document.getElementById('role-badge');

            if (role === 'siswa') {
                tabSiswa.className = "flex-1 py-1.5 px-3 text-xs font-bold rounded-lg bg-white text-slate-900 shadow-sm border border-slate-200 transition-all cursor-pointer";
                tabSiswa.setAttribute('aria-selected', 'true');
                tabGuru.className = "flex-1 py-1.5 px-3 text-xs font-semibold rounded-lg text-slate-500 hover:text-slate-800 transition-all cursor-pointer";
                tabGuru.setAttribute('aria-selected', 'false');
                
                usernameLabel.textContent = "NIS Siswa (5 Digit)";
                roleBadge.textContent = "5 Digit";
                roleBadge.className = "text-[10px] font-semibold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-full border border-blue-200/50";
                usernameInput.placeholder = "Contoh: 12345";
                usernameHint.textContent = "Masukkan 5 digit Nomor Induk Siswa terdaftar";
            } else {
                tabGuru.className = "flex-1 py-1.5 px-3 text-xs font-bold rounded-lg bg-white text-slate-900 shadow-sm border border-slate-200 transition-all cursor-pointer";
                tabGuru.setAttribute('aria-selected', 'true');
                tabSiswa.className = "flex-1 py-1.5 px-3 text-xs font-semibold rounded-lg text-slate-500 hover:text-slate-800 transition-all cursor-pointer";
                tabSiswa.setAttribute('aria-selected', 'false');
                
                usernameLabel.textContent = "NIP Guru / Staf (16/18 Digit)";
                roleBadge.textContent = "16/18 Digit";
                roleBadge.className = "text-[10px] font-semibold text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded-full border border-indigo-200/50";
                usernameInput.placeholder = "Contoh: 198501012010011001";
                usernameHint.textContent = "Masukkan 16 atau 18 digit Nomor Induk Pegawai";
            }
            usernameInput.focus();
        }

=======
<body class="bg-[#fcfcfd] text-gray-800 font-sans antialiased selection:bg-primary selection:text-white flex flex-col min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100 shadow-[0_4px_30px_rgba(0,0,0,0.02)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-24 items-center">
                <!-- Logo -->
                <a href="../index.php" class="flex items-center gap-4 group">
                    <div class="w-14 h-14 rounded-2xl bg-gray-50 flex items-center justify-center p-2 shadow-inner group-hover:shadow-md transition-all">
                        <img src="../img/logosmk12.png" alt="Logo" class="w-full h-full object-contain">
                    </div>
                    <span class="font-serif font-bold text-2xl tracking-wide text-gray-900 group-hover:text-primary transition-colors hidden sm:block">OSIS SMKN 12</span>
                </a>

                <!-- Install App Button -->
                <a href="#" class="flex items-center gap-2 px-4 md:px-5 py-2.5 bg-secondary hover:bg-hover hover:text-white text-white rounded-xl transition-all font-bold text-sm shadow-sm hover:shadow-md">
                    <div class="bg-white rounded-full p-1 shadow-sm flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" fill="#3DDC84" class="w-4 h-4"><path d="M420.22 167.5l42.4-73.43a8.16 8.16 0 0 0-3-11.13 8.16 8.16 0 0 0-11.12 3l-43.2 74.88c-32.96-15.02-69.58-23.4-108.3-23.4s-75.34 8.38-108.3 23.4l-43.2-74.88a8.16 8.16 0 0 0-11.12-3 8.16 8.16 0 0 0-3 11.13l42.4 73.43C124.7 197.8 89.04 246.5 76 304h424c-13.04-57.5-48.7-106.2-99.78-136.5zM186 256a22 22 0 1 1-44 0 22 22 0 0 1 44 0zm248 0a22 22 0 1 1-44 0 22 22 0 0 1 44 0zm117 84H25v120c0 17.67 14.33 32 32 32h21v48c0 26.51 21.49 48 48 48h16c26.51 0 48-21.49 48-48v-48h196v48c0 26.51 21.49 48 48 48h16c26.51 0 48-21.49 48-48v-48h21c17.67 0 32-14.33 32-32V340z"/></svg>
                    </div>
                    <span class="sm:block">Install App</span>
                </a>
            </div>
        </div>
    </nav>

    <main class="flex-grow flex items-center py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="bg-white rounded-[2rem] shadow-[0_8px_30px_rgba(0,0,0,0.04)] border border-gray-100 overflow-hidden flex flex-col md:flex-row">
                
                <!-- Left: Form -->
                <div class="w-full md:w-1/2 p-10 md:p-16 flex flex-col justify-center">
                    <div class="mb-8">
                        <h1 class="font-serif text-3xl font-bold text-gray-900 mb-2">Halaman Masuk</h1>
                        <p class="text-gray-500 text-sm">Silakan masuk menggunakan akun Anda.</p>
                    </div>

                    <?php if (isset($error)) : ?>
                        <div class="bg-red-50 text-red-600 px-4 py-3 rounded-xl text-sm font-medium border border-red-100 mb-6 flex items-center gap-2">
                            <i class="bi bi-exclamation-circle-fill"></i> Username atau password salah!
                        </div>
                    <?php endif; ?>

                    <?php if (isset($unknown)) : ?>
                        <div class="bg-red-50 text-red-600 px-4 py-3 rounded-xl text-sm font-medium border border-red-100 mb-6 flex items-center gap-2">
                            <i class="bi bi-exclamation-circle-fill"></i> Format data tidak sesuai!
                        </div>
                    <?php endif; ?>

                    <form action="" method="post" class="space-y-6">
                        <div>
                            <label for="username" class="block text-sm font-semibold text-gray-700 mb-2">Username</label>
                            <input type="text" name="username" id="username" required autofocus autocomplete="off" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-3 border outline-none transition-all" placeholder="Masukkan username...">
                        </div>
                        
                        <div>
                            <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                            <div class="relative">
                                <input type="password" name="password" id="password" required autocomplete="off" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-3 pr-10 border outline-none transition-all" placeholder="••••••••">
                                <button type="button" onclick="togglePassword('password', this)" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                                    <i class="bi bi-eye text-lg"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="flex items-center">
                            <input type="checkbox" name="remember" id="remember" class="w-4 h-4 rounded border-gray-300 text-primary focus:ring-primary">
                            <label for="remember" class="ml-2 text-sm font-medium text-gray-600 cursor-pointer">Ingat Saya</label>
                        </div>
                        
                        <button type="submit" name="login" class="w-full flex justify-center py-3.5 px-4 rounded-xl shadow-sm text-sm font-bold text-white bg-secondary hover:bg-hover transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                            Masuk
                        </button>
                    </form>
                </div>

                <!-- Right: Carousel -->
                <div class="hidden md:block w-full md:w-1/2 relative bg-gray-50 min-h-[500px]">
                    <div id="loginCarousel" class="absolute inset-0 w-full h-full overflow-hidden">
                        <?php 
                        $foto = explode(',', $carousel["isi_komponen"]);
                        $hasPhotos = false;
                        foreach($foto as $index => $img) {
                            if (!empty(trim($img))) {
                                $hasPhotos = true;
                                $activeClass = $index === 0 ? "opacity-100 z-10 scale-100" : "opacity-0 z-0 scale-105";
                                
                                // Handling weird old image string concatenation from original file
                                $imgSrc = "../img/" . trim($img);
                                
                                echo '<img src="' . $imgSrc . '" class="carousel-slide absolute inset-0 w-full h-full object-cover transition-all duration-1000 ease-[cubic-bezier(0.4,0,0.2,1)] ' . $activeClass . '">';
                            }
                        }
                        if (!$hasPhotos) {
                            echo '<div class="absolute inset-0 flex items-center justify-center bg-gray-100 text-gray-400 font-medium"><img src="../img/logosmk12.png" class="w-32 h-32 opacity-20"></div>';
                        }
                        ?>
                        <!-- Overlay gradient -->
                        <div class="absolute inset-0 bg-gradient-to-t from-gray-900/40 via-transparent to-transparent z-20 pointer-events-none"></div>
                    </div>
                </div>
                
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-100 mt-auto pt-8 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="flex items-center gap-3">
                    <img src="../img/logosmk12.png" alt="Logo" class="w-10 h-10 object-contain">
                    <h5 class="font-serif font-bold text-lg text-gray-900">OSIS SMKN 12 JAKARTA</h5>
                </div>
                <p class="text-gray-400 text-sm font-medium">&copy; Copyright 2022, RPL A0204. All rights reserved.</p>
                <p class="text-gray-400 text-sm font-medium">updated 2026, RPL R2809.</p>
            </div>
        </div>
    </footer>

    <!-- Carousel Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const slides = document.querySelectorAll('.carousel-slide');
            if (slides.length > 1) {
                let current = 0;
                setInterval(() => {
                    slides[current].classList.remove('opacity-100', 'z-10', 'scale-100');
                    slides[current].classList.add('opacity-0', 'z-0', 'scale-105');
                    
                    current = (current + 1) % slides.length;
                    
                    slides[current].classList.remove('opacity-0', 'z-0', 'scale-105');
                    slides[current].classList.add('opacity-100', 'z-10', 'scale-100');
                }, 5000);
            }
        });
        // Toggle password visibility
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
<<<<<<< HEAD
                btn.setAttribute('aria-label', 'Sembunyikan kata sandi');
=======
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
<<<<<<< HEAD
                btn.setAttribute('aria-label', 'Tampilkan kata sandi');
=======
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
            }
        }
    </script>
</body>
<<<<<<< HEAD
</html>
=======
</html>
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
