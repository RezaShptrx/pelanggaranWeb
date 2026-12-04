<?php
session_start();
require 'functions.php';

$is_https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['SERVER_PORT'] ?? 80) == 443);

// Auto-login via cookie guru
if (!isset($_SESSION["login"]) && isset($_COOKIE["gk"]) && isset($_COOKIE["gu"])) {
    $gk = intval($_COOKIE["gk"]);
    $gu = $_COOKIE["gu"];

    if ($gk > 0) {
        $stmt = mysqli_prepare($conn, "SELECT id_guru, nip, nama_guru, role FROM guru_pembina WHERE id_guru = ?");
        mysqli_stmt_bind_param($stmt, "i", $gk);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $result = $res ? mysqli_fetch_assoc($res) : null;
        mysqli_stmt_close($stmt);

        if ($result && verify_remember_token($result["id_guru"], $result["nip"], $gu)) {
            $role_db = strtolower(trim($result["role"]));
            session_regenerate_id(true);
            $_SESSION["login"] = true;
            if ($role_db === "admin") {
                $_SESSION["admin"] = true;
                $_SESSION["admgr"] = true;
            } else {
                $_SESSION["guru"] = true;
            }
            $_SESSION["id"] = $result["id_guru"];
            $_SESSION["nip"] = $result["nip"];
            $_SESSION["nama"] = $result["nama_guru"];
            header("Location: ./../index.php");
            exit;
        }
    }
}

// Auto-login via cookie siswa
if (!isset($_SESSION["login"]) && isset($_COOKIE["sk"]) && isset($_COOKIE["su"])) {
    $sk = intval($_COOKIE["sk"]);
    $su = $_COOKIE["su"];

    if ($sk > 0) {
        $stmt = mysqli_prepare($conn, "SELECT id_siswa, nis, nama_siswa, role FROM siswa WHERE id_siswa = ?");
        mysqli_stmt_bind_param($stmt, "i", $sk);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $result = $res ? mysqli_fetch_assoc($res) : null;
        mysqli_stmt_close($stmt);

        if ($result && verify_remember_token($result["id_siswa"], $result["nis"], $su)) {
            $role_db = strtolower(trim($result["role"]));
            session_regenerate_id(true);
            $_SESSION["login"] = true;
            if ($role_db === "admin") {
                $_SESSION["admin"] = true;
                $_SESSION["admsis"] = true;
            } elseif ($role_db === "osis") {
                $_SESSION["osis"] = true;
            } elseif ($role_db === "k3") {
                $_SESSION["k3"] = true;
            } else {
                $_SESSION["siswa"] = true;
            }
            $_SESSION["id_siswa"] = $result["id_siswa"];
            $_SESSION["nis"] = $result["nis"];
            $_SESSION["id"] = $result["id_siswa"];
            $_SESSION["nama"] = $result["nama_siswa"];
            if (isset($_SESSION["siswa"])) {
                header("Location: ./halaman_siswa.php");
            } else {
                header("Location: ./../index.php");
            }
            exit;
        }
    }
}

// Jika sudah ada sesi aktif, langsung arahkan ke index
if (isset($_SESSION["login"])) {
    header('Location: ./../index.php');
    exit;
}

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

                session_regenerate_id(true);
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
                    $token = make_remember_token($result["id_guru"], $result["nip"]);
                    setcookie('gk', (string)$result["id_guru"], ['expires' => time() + 60 * 30, 'path' => '/', 'secure' => $is_https, 'httponly' => true, 'samesite' => 'Lax']);
                    setcookie('gu', $token, ['expires' => time() + 60 * 30, 'path' => '/', 'secure' => $is_https, 'httponly' => true, 'samesite' => 'Lax']);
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

                session_regenerate_id(true);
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
                    $token = make_remember_token($id_siswa, $result["nis"]);
                    setcookie('sk', (string)$id_siswa, ['expires' => time() + 60 * 30, 'path' => '/', 'secure' => $is_https, 'httponly' => true, 'samesite' => 'Lax']);
                    setcookie('su', $token, ['expires' => time() + 60 * 30, 'path' => '/', 'secure' => $is_https, 'httponly' => true, 'samesite' => 'Lax']);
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
            $error = true;
        }
    } else {
        $unknown = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | Skorkita SMKN 12 Jakarta</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" type="image/png" href="../img/logosmk12.png">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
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

        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
                btn.setAttribute('aria-label', 'Sembunyikan kata sandi');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
                btn.setAttribute('aria-label', 'Tampilkan kata sandi');
            }
        }
    </script>
</body>
</html>
