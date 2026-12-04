<?php
session_start();

if (!isset($_SESSION["login"])) {
    header('Location: ./php/login.php');
    exit;
}

if (isset($_SESSION["guru"])) {
    $guru = "hidden";
    $username = $_SESSION["nip"] ?? "";
    $id = $_SESSION["id"] ?? "";
    $role_label = "Guru / Pembina";
} else {
    $guru = "";
}

if (isset($_SESSION["osis"])) {
    $osis = "hidden";
    $username = $_SESSION["nis"] ?? "";
    $id = $_SESSION["id_siswa"] ?? "";
    $role_label = "Pengurus OSIS";
} else {
    $osis = "";
}

if (isset($_SESSION["k3"])) {
    $k3 = "hidden";
    $username = $_SESSION["nis"] ?? "";
    $id = $_SESSION["id_siswa"] ?? "";
    $role_label = "Petugas K3";
} else {
    $k3 = "";
}

if (isset($_SESSION["siswa"])) {
    header("Location: ./php/data_siswa.php?id=" . $_SESSION["id_siswa"]);
    exit;
}

if (isset($_SESSION["admsis"])) {
    $admin = "hidden";
    $username = $_SESSION["nis"] ?? "";
    $id = $_SESSION["id_siswa"] ?? "";
    $role_label = "Administrator Siswa";
} else {
    $admin = "";
}

if (isset($_SESSION["admgr"])) {
    $admin = "hidden";
    $username = $_SESSION["nip"] ?? "";
    $id = $_SESSION["id"] ?? "";
    $role_label = "Administrator Guru";
}

if (!isset($role_label)) {
    $role_label = "Petugas";
}

require "php/functions.php";

$user_name = get_logged_in_user_name();
$role_label = get_logged_in_role_label();

// Handler Ubah Foto Carousel Login
if (isset($_POST["ubah_carousel"])) {
    if (!can_manage_komponen()) {
        die("Akses ditolak: Anda tidak memiliki izin mengelola slider.");
    }
    if (ubah_carousel($_FILES) > 0) {
        echo "<script>alert('Foto carousel login berhasil diubah');</script>";
    } else {
        echo "<script>alert('Foto carousel login gagal diubah');</script>";
    }
}

// Handler Ubah Foto Index Beranda
if (isset($_POST["ubah_fotoIndex"])) {
    if (!can_manage_komponen()) {
        die("Akses ditolak: Anda tidak memiliki izin mengelola slider.");
    }
    if (ubah_fotoIndex($_FILES) > 0) {
        echo "<script>alert('Foto slider beranda berhasil diubah');</script>";
    } else {
        echo "<script>alert('Foto slider beranda gagal diubah');</script>";
    }
}

// Handler Fallback jika ubah_foto dipanggil
if (isset($_POST["ubah_foto"])) {
    $uid = !empty($_SESSION["id_siswa"]) ? intval($_SESSION["id_siswa"]) : intval($_SESSION["id"] ?? 0);
    if ($uid > 0 && isset($_FILES) && function_exists('ubah_foto')) {
        ubah_foto($_FILES, $uid);
    }
}

$carousel_q = mysqli_query($conn, "SELECT * FROM komponen WHERE nama_komponen = 'login_carousel'");
$carousel = $carousel_q ? $carousel_q->fetch_assoc() : null;

$foto_index_q = mysqli_query($conn, "SELECT * FROM komponen WHERE nama_komponen = 'foto_index'");
$foto_index = $foto_index_q ? $foto_index_q->fetch_assoc() : null;
$raw_slider_items = !empty($foto_index["isi_komponen"]) ? array_filter(array_map('trim', explode(',', $foto_index["isi_komponen"]))) : [];
$slider_items = array_values(array_filter($raw_slider_items, function ($img) {
    return is_file(__DIR__ . '/img/' . basename($img));
}));
?>
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Portal | Skorkita SMKN 12 Jakarta</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" type="image/png" href="img/logosmk12.png">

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

    <!-- Header Navigasi Selaras -->
    <header class="w-full bg-white/95 backdrop-blur border-b border-slate-200/80 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="index.php" class="flex items-center gap-3 group">
                <img src="./img/logosmk12.png" alt="Logo SMKN 12 Jakarta" class="w-9 h-9 object-contain transition-transform group-hover:scale-105">
                <div class="flex flex-col">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">SMK Negeri 12 Jakarta</span>
                    <span class="text-sm font-extrabold tracking-tight text-slate-900 group-hover:text-blue-600 transition-colors">SKORKITA</span>
                </div>
            </a>

            <!-- Menu Desktop -->
            <div class="hidden md:flex items-center gap-1">
                <a href="index.php" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-900 text-white transition-colors">
                    Beranda
                </a>
                <a href="./php/siswa.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
                    Data Siswa
                </a>
                <a href="./php/guru.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors <?= can_view_guru() ? '' : 'hidden'; ?>">
                    Data Guru
                </a>
                <a href="./php/ktnpelanggaran.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
                    Ketentuan
                </a>
                <a href="./php/laporan.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
                    Rekap Laporan
                </a>

                <!-- Dropdown Akun Pengguna -->
                <div class="relative ml-2" id="userMenuContainer">
                    <button type="button" onclick="toggleDropdown()" class="inline-flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-800 transition-all focus:outline-none focus:ring-2 focus:ring-blue-600/20 cursor-pointer">
                        <div class="w-6 h-6 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center font-extrabold text-[11px]">
                            <?= strtoupper(substr($user_name, 0, 1)); ?>
                        </div>
                        <span class="max-w-[150px] truncate"><?= htmlspecialchars($user_name); ?></span>
                        <i class="bi bi-chevron-down text-[10px] text-slate-400"></i>
                    </button>

                    <div id="userMenu" class="hidden absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-lg border border-slate-200 py-2 z-50">
                        <div class="px-4 py-2 border-b border-slate-100 text-xs">
                            <p class="font-bold text-slate-900 truncate"><?= htmlspecialchars($user_name); ?></p>
                            <span class="inline-block mt-0.5 px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 text-[10px] font-bold border border-blue-200/60"><?= $role_label; ?></span>
                        </div>

                        <button type="button" onclick="openModal('ganti_pw')" class="w-full text-left flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-blue-600 transition-colors cursor-pointer">
                            <i class="bi bi-key text-slate-400"></i> Ganti Password
                        </button>
                        
                        <?php if (can_manage_komponen()) : ?>
                        <div>
                            <button type="button" onclick="openModal('ganti_carousel')" class="w-full text-left flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-blue-600 transition-colors cursor-pointer">
                                <i class="bi bi-images text-slate-400"></i> Kelola Slider Login
                            </button>
                            <button type="button" onclick="openModal('ganti_foto_index')" class="w-full text-left flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-blue-600 transition-colors cursor-pointer">
                                <i class="bi bi-card-image text-slate-400"></i> Kelola Slider Beranda
                            </button>
                        </div>
                        <?php endif; ?>

                        <div class="border-t border-slate-100 my-1"></div>

                        <a href="./php/logout.php" class="w-full text-left flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-red-600 hover:bg-red-50 transition-colors">
                            <i class="bi bi-box-arrow-right"></i> Keluar
                        </a>
                    </div>
                </div>
            </div>

            <!-- Hamburger Mobile -->
            <div class="md:hidden flex items-center">
                <button type="button" onclick="toggleMobileMenu()" class="p-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-lg focus:outline-none">
                    <i class="bi bi-list text-2xl"></i>
                </button>
            </div>
        </div>

        <!-- Panel Navigasi Mobile -->
        <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-slate-200 px-4 py-3 space-y-1.5">
            <div class="pb-2 border-b border-slate-100 flex flex-col text-xs">
                <span class="font-bold text-slate-900 text-sm"><?= htmlspecialchars($user_name); ?></span>
                <span class="text-slate-500 text-[11px] font-mono mt-0.5"><?= $role_label; ?></span>
            </div>
            <a href="index.php" class="block px-3 py-2 rounded-lg text-xs font-bold bg-slate-900 text-white">Beranda</a>
            <a href="./php/siswa.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Data Siswa</a>
            <a href="./php/guru.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50 <?= can_view_guru() ? '' : 'hidden'; ?>">Data Guru</a>
            <a href="./php/ktnpelanggaran.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Ketentuan</a>
            <a href="./php/laporan.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Rekap Laporan</a>
            <div class="border-t border-slate-100 pt-1.5">
                <button type="button" onclick="openModal('ganti_pw')" class="w-full text-left px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 flex items-center gap-2">
                    <i class="bi bi-key text-slate-400"></i> Ganti Password
                </button>
                <?php if (can_manage_komponen()) : ?>
                <div>
                    <button type="button" onclick="openModal('ganti_carousel')" class="w-full text-left px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 flex items-center gap-2">
                        <i class="bi bi-images text-slate-400"></i> Kelola Slider Login
                    </button>
                    <button type="button" onclick="openModal('ganti_foto_index')" class="w-full text-left px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 flex items-center gap-2">
                        <i class="bi bi-card-image text-slate-400"></i> Kelola Slider Beranda
                    </button>
                </div>
                <?php endif; ?>
                <a href="./php/logout.php" class="block px-3 py-2 text-xs font-bold text-red-600 hover:bg-red-50 rounded-lg">
                    <i class="bi bi-box-arrow-right mr-1"></i> Keluar
                </a>
            </div>
        </div>
    </header>

    <!-- Konten Utama Dashboard (Desain Lega & Terbuka Tanpa Enclosing Box) -->
    <main class="flex-grow w-full max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-6 sm:py-10 space-y-12">

        <!-- 1. Hero Section: Terbuka & Luas Tanpa Kotak Kontainer -->
        <section class="w-full py-4 sm:py-8 lg:py-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                
                <!-- Kolom Kiri: Teks & Aksi Utama -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200/60 text-xs font-bold w-fit">
                        <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                        Sistem Monitoring Kedisiplinan Terpadu
                    </div>

                    <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 tracking-tight leading-[1.12]">
                        Membangun Karakter, <br>
                        <span class="text-blue-600">Disiplin & Integritas.</span>
                    </h1>

                    <p class="text-sm sm:text-base lg:text-lg text-slate-600 leading-relaxed max-w-2xl">
                        Selamat datang di portal <strong class="text-slate-900">Skorkita SMKN 12 Jakarta</strong>. Layanan pencatatan, pemantauan poin kedisiplinan, dan apresiasi prestasi siswa secara objektif, transparan, dan terstruktur.
                    </p>

                    <div class="flex flex-wrap items-center gap-3.5 pt-2">
                        <a href="./php/lapor.php" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-xs sm:text-sm font-bold shadow-md shadow-blue-600/10 transition-all cursor-pointer">
                            <i class="bi bi-plus-circle-fill text-base"></i>
                            <span>Buat Laporan</span>
                        </a>
                        <a href="./php/laporan.php" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-slate-800 text-xs sm:text-sm font-bold shadow-sm transition-all cursor-pointer">
                            <i class="bi bi-file-earmark-bar-graph text-base"></i>
                            <span>Rekap Riwayat Laporan</span>
                        </a>
                    </div>
                </div>

                <!-- Kolom Kanan: Slider Foto Dokumentasi Sekolah -->
                <div class="lg:col-span-5">
                    <div class="relative rounded-2xl overflow-hidden border border-slate-200/80 bg-slate-100 shadow-xl shadow-slate-200/60 aspect-[16/10] sm:aspect-[4/3] flex items-center justify-center">
                        <div id="imageCarousel" class="relative w-full h-full">
                            <?php if (!empty($slider_items)) : ?>
                                <?php foreach ($slider_items as $index => $img) : ?>
                                    <?php 
                                    $activeClass = $index === 0 ? "opacity-100 z-10 scale-100" : "opacity-0 z-0 scale-105";
                                    ?>
                                    <img src="img/<?= htmlspecialchars($img); ?>" 
                                         alt="Dokumentasi SMKN 12" 
                                         class="carousel-slide absolute inset-0 w-full h-full object-cover transition-all duration-1000 ease-out <?= $activeClass; ?>">
                                <?php endforeach; ?>
                            <?php else : ?>
                                <div class="text-center p-6">
                                    <img src="./img/logosmk12.png" alt="Logo SMKN 12" class="w-20 h-20 mx-auto object-contain opacity-30 mb-2">
                                    <span class="text-xs text-slate-400 font-medium">Dokumentasi Aktivitas Sekolah</span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Gradient Scrim Bawah -->
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent pointer-events-none z-20"></div>
                        <div class="absolute bottom-3.5 left-4 right-4 text-white z-20 flex items-center justify-between text-xs">
                            <span class="font-bold tracking-tight">SMK Negeri 12 Jakarta</span>
                            <span class="text-[10px] bg-white/20 backdrop-blur-sm px-2.5 py-0.5 rounded-full font-medium">Aktivitas Terkini</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- 2. Grid Navigasi Utama (Quick Access Modules) -->
        <section class="space-y-6 pt-4 pb-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-4 border-b border-slate-200/70">
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Modul Pengelolaan Sistem</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">Pilih modul tugas operasional yang ingin Anda akses.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                
                <!-- Card 1: Lapor Pelanggaran -->
                <a href="./php/lapor.php" class="group bg-white rounded-2xl border border-slate-200/90 p-5 shadow-sm hover:shadow-md hover:border-blue-300 transition-all flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-red-50 text-red-600 flex items-center justify-center group-hover:scale-105 transition-transform">
                            <i class="bi bi-shield-exclamation text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900 group-hover:text-blue-600 transition-colors">
                                Input Pelanggaran
                            </h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                Catat pelanggaran siswa dengan sistem pemilihan jenis aturan dan pengurangan poin otomatis.
                            </p>
                        </div>
                    </div>
                    <div class="pt-4 mt-3 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-blue-600">
                        <span>Buka Formulir</span>
                        <i class="bi bi-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </div>
                </a>

                <!-- Card 2: Rekap Laporan -->
                <a href="./php/laporan.php" class="group bg-white rounded-2xl border border-slate-200/90 p-5 shadow-sm hover:shadow-md hover:border-blue-300 transition-all flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center group-hover:scale-105 transition-transform">
                            <i class="bi bi-journal-text text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900 group-hover:text-blue-600 transition-colors">
                                Rekap Laporan
                            </h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                Telusuri seluruh riwayat laporan kedisiplinan dan cetak rekap surat pemanggilan orang tua.
                            </p>
                        </div>
                    </div>
                    <div class="pt-4 mt-3 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-blue-600">
                        <span>Lihat Riwayat</span>
                        <i class="bi bi-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </div>
                </a>

                <!-- Card 3: Data Siswa -->
                <a href="./php/siswa.php" class="group bg-white rounded-2xl border border-slate-200/90 p-5 shadow-sm hover:shadow-md hover:border-blue-300 transition-all flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:scale-105 transition-transform">
                            <i class="bi bi-people-fill text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900 group-hover:text-blue-600 transition-colors">
                                Manajemen Siswa
                            </h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                Kelola direktori siswa, data orang tua, sisa poin aktif, serta penambahan catatan prestasi.
                            </p>
                        </div>
                    </div>
                    <div class="pt-4 mt-3 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-blue-600">
                        <span>Kelola Siswa</span>
                        <i class="bi bi-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </div>
                </a>

                <!-- Card 4: Ketentuan & Tata Tertib -->
                <a href="./php/ktnpelanggaran.php" class="group bg-white rounded-2xl border border-slate-200/90 p-5 shadow-sm hover:shadow-md hover:border-blue-300 transition-all flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:scale-105 transition-transform">
                            <i class="bi bi-card-checklist text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900 group-hover:text-blue-600 transition-colors">
                                Ketentuan Poin
                            </h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                Panduan dan kelola master tabel jenis pelanggaran serta bobot poin penghargaan prestasi.
                            </p>
                        </div>
                    </div>
                    <div class="pt-4 mt-3 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-blue-600">
                        <span>Buka Ketentuan</span>
                        <i class="bi bi-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </div>
                </a>

            </div>
        </section>

    </main>

    <!-- Footer Terstandarisasi -->
    <footer class="w-full bg-white border-t border-slate-200/80 py-4 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500 text-center sm:text-left">
            <span class="font-medium text-slate-700">&copy; Copyright 2022, RPL A0204. All rights reserved.</span>
            <span class="text-slate-400">updated 2026, RPL R2809.</span>
        </div>
    </footer>

    <!-- MODALS -->

    <!-- Modal 1: Ganti Password -->
    <div id="ganti_pw" class="hidden fixed inset-0 z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" onclick="closeModal('ganti_pw')"></div>
        <div class="fixed inset-0 z-10 overflow-y-auto flex items-center justify-center p-4">
            <div class="relative w-full max-w-md bg-white rounded-2xl shadow-xl border border-slate-200 p-6 text-left transform transition-all">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                            <i class="bi bi-key-fill text-sm"></i>
                        </div>
                        <h3 class="text-base font-extrabold text-slate-900 tracking-tight" id="modal-title">Ganti Kata Sandi</h3>
                    </div>
                    <button type="button" onclick="closeModal('ganti_pw')" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                        <i class="bi bi-x-lg text-sm"></i>
                    </button>
                </div>

                <form action="php/ubah/ubah_password.php?id=<?= $id; ?>" method="post" id="form_ganti_pw" class="mt-4 space-y-4">
                    <input type="hidden" name="username" value="<?= htmlspecialchars($username); ?>">
                    
                    <div>
                        <label for="pw_lama" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Password Lama <span class="text-red-500">*</span>
                        </label>
                        <input type="password" id="pw_lama" name="pw_lama" required autocomplete="off" 
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all font-medium" 
                               placeholder="Masukkan password saat ini">
                    </div>

                    <div>
                        <label for="pw_baru" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Password Baru <span class="text-red-500">*</span>
                        </label>
                        <input type="password" id="pw_baru" name="pw_baru" required minlength="6" autocomplete="off" 
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all font-medium" 
                               placeholder="Minimal 6 karakter baru">
                    </div>

                    <div>
                        <label for="con_pw_baru" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Konfirmasi Password Baru <span class="text-red-500">*</span>
                        </label>
                        <input type="password" id="con_pw_baru" name="con_pw_baru" required autocomplete="off" 
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all font-medium" 
                               placeholder="Ulangi password baru">
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                        <button type="button" onclick="closeModal('ganti_pw')" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" form="form_ganti_pw" name="ganti" class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 transition-all shadow-sm cursor-pointer">
                            Simpan Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal 2: Kelola Slider Login -->
    <div id="ganti_carousel" class="hidden fixed inset-0 z-50" aria-labelledby="modal-carousel-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" onclick="closeModal('ganti_carousel')"></div>
        <div class="fixed inset-0 z-10 overflow-y-auto flex items-center justify-center p-4">
            <div class="relative w-full max-w-md bg-white rounded-2xl shadow-xl border border-slate-200 p-6 text-left transform transition-all">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                            <i class="bi bi-images text-sm"></i>
                        </div>
                        <h3 class="text-base font-extrabold text-slate-900 tracking-tight" id="modal-carousel-title">Kelola Slider Halaman Login</h3>
                    </div>
                    <button type="button" onclick="closeModal('ganti_carousel')" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                        <i class="bi bi-x-lg text-sm"></i>
                    </button>
                </div>

                <form action="" method="post" enctype="multipart/form-data" id="form_ganti_carousel" class="mt-4 space-y-4">
                    <div>
                        <label for="foto_carousel" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Unggah Foto Slider <span class="text-slate-400 font-normal lowercase">(maksimal 5 file)</span>
                        </label>
                        <input type="file" id="foto_carousel" name="foto[]" multiple autocomplete="off" 
                               class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer border border-slate-300 rounded-xl">
                    </div>

                    <div class="pt-3 border-t border-slate-100">
                        <p class="text-xs font-bold text-slate-700 mb-2">Foto Saat Ini:</p>
                        <div class="flex gap-2 flex-wrap">
                            <?php $foto_c = !empty($carousel["isi_komponen"]) ? explode(',', $carousel["isi_komponen"]) : []; ?>
                            <?php foreach ($foto_c as $img) : ?>
                                <?php if (!empty(trim($img))) : ?>
                                    <div class="w-14 h-14 rounded-lg overflow-hidden border border-slate-200 shadow-sm">
                                        <img src="img/<?= htmlspecialchars(trim($img)); ?>" alt="carousel" class="w-full h-full object-cover">
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                        <button type="button" onclick="closeModal('ganti_carousel')" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" form="form_ganti_carousel" name="ubah_carousel" class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 transition-all shadow-sm cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal 3: Kelola Slider Beranda -->
    <div id="ganti_foto_index" class="hidden fixed inset-0 z-50" aria-labelledby="modal-index-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" onclick="closeModal('ganti_foto_index')"></div>
        <div class="fixed inset-0 z-10 overflow-y-auto flex items-center justify-center p-4">
            <div class="relative w-full max-w-md bg-white rounded-2xl shadow-xl border border-slate-200 p-6 text-left transform transition-all">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                            <i class="bi bi-card-image text-sm"></i>
                        </div>
                        <h3 class="text-base font-extrabold text-slate-900 tracking-tight" id="modal-index-title">Kelola Slider Beranda</h3>
                    </div>
                    <button type="button" onclick="closeModal('ganti_foto_index')" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                        <i class="bi bi-x-lg text-sm"></i>
                    </button>
                </div>

                <form action="" method="post" enctype="multipart/form-data" id="form_ganti_foto_index" class="mt-4 space-y-4">
                    <div>
                        <label for="foto_index_input" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Unggah Foto Slider <span class="text-slate-400 font-normal lowercase">(maksimal 5 file)</span>
                        </label>
                        <input type="file" id="foto_index_input" name="foto[]" multiple autocomplete="off" 
                               class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer border border-slate-300 rounded-xl">
                    </div>

                    <div class="pt-3 border-t border-slate-100">
                        <p class="text-xs font-bold text-slate-700 mb-2">Foto Saat Ini:</p>
                        <div class="flex gap-2 flex-wrap">
                            <?php $foto_i = !empty($foto_index["isi_komponen"]) ? explode(',', $foto_index["isi_komponen"]) : []; ?>
                            <?php foreach ($foto_i as $img) : ?>
                                <?php if (!empty(trim($img))) : ?>
                                    <div class="w-14 h-14 rounded-lg overflow-hidden border border-slate-200 shadow-sm">
                                        <img src="img/<?= htmlspecialchars(trim($img)); ?>" alt="index" class="w-full h-full object-cover">
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                        <button type="button" onclick="closeModal('ganti_foto_index')" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" form="form_ganti_foto_index" name="ubah_fotoIndex" class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 transition-all shadow-sm cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script Interaktif -->
    <script>
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            document.getElementById('userMenu')?.classList.add('hidden');
            document.getElementById('mobileMenu')?.classList.add('hidden');
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
            document.body.style.overflow = '';
        }

        function toggleDropdown() {
            document.getElementById('userMenu').classList.toggle('hidden');
        }
        
        function toggleMobileMenu() {
            document.getElementById('mobileMenu').classList.toggle('hidden');
        }

        window.addEventListener('click', function(e) {
            if (!document.getElementById('userMenuContainer')?.contains(e.target)) {
                const userMenu = document.getElementById('userMenu');
                if (userMenu && !userMenu.classList.contains('hidden')) {
                    userMenu.classList.add('hidden');
                }
            }
        });

        // Carousel Slider Beranda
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
    </script>
</body>
</html>
