<?php
session_start();
require '../functions.php';

if (!isset($_SESSION["login"])) {
    header('Location: ../login.php');
    exit;
}

if (!can_manage_siswa()) {
    header("Location: ../siswa.php");
    exit;
}

$user_name = get_logged_in_user_name();
$role_label = get_logged_in_role_label();

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
if ($id <= 0) {
    header("Location: ../siswa.php");
    exit;
}

$siswa_q = query("SELECT * FROM siswa WHERE id_siswa = $id");
if (empty($siswa_q)) {
    header("Location: ../siswa.php");
    exit;
}
$siswa = $siswa_q[0];

$kelas_sekolah = query("SELECT * FROM kelas ORDER BY id_kelas ASC");
$jurusan_sekolah = query("SELECT * FROM jurusan WHERE id_kelas = " . intval($siswa["id_kelas"]));

$orang_tua = query("SELECT * FROM orang_tua WHERE id_siswa = $id");
$ot = !empty($orang_tua) ? $orang_tua[0] : [
    "nama_orang_tua" => "",
    "nomor_whatsapp" => "",
    "id_skorkita_wa" => ""
];

// User display name for navbar
$user_name = get_logged_in_user_name();
$role_label = get_logged_in_role_label();

if (isset($_POST["ubah"])) {
    if (ubah_siswa($_POST) > 0) {
        echo "<script>
            alert('Data siswa berhasil diperbarui!');
            document.location.href = '../data_siswa.php?id=" . $id . "';
            </script>";
        exit;
    } else {
        echo "<script>
            alert('Tidak ada perubahan data atau pembaruan gagal.');
            document.location.href = '../data_siswa.php?id=" . $id . "';
            </script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Data Siswa: <?= htmlspecialchars($siswa["nama_siswa"]); ?> — SMKN 12</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" href="../../img/logosmk12.png">

    <!-- jQuery for AJAX -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', '-apple-system', 'BlinkMacSystemFont', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-full flex flex-col font-sans text-slate-800 bg-slate-50 antialiased selection:bg-blue-600 selection:text-white">

    <!-- Header Navigasi -->
    <header class="w-full bg-white/95 backdrop-blur border-b border-slate-200/80 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="../../index.php" class="flex items-center gap-3 group">
                <img src="../../img/logosmk12.png" alt="Logo SMKN 12 Jakarta" class="w-9 h-9 object-contain transition-transform group-hover:scale-105">
                <div class="flex flex-col">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">SMK Negeri 12 Jakarta</span>
                    <span class="text-sm font-extrabold tracking-tight text-slate-900 group-hover:text-blue-600 transition-colors">SKORKITA</span>
                </div>
            </a>

            <!-- Menu Desktop -->
            <div class="hidden md:flex items-center gap-1">
                <a href="../../index.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
                    Beranda
                </a>
                <a href="../siswa.php" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-900 text-white transition-colors">
                    Data Siswa
                </a>
                <a href="../guru.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors <?= can_view_guru() ? '' : 'hidden'; ?>">
                    Data Guru
                </a>
                <a href="../ktnpelanggaran.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
                    Ketentuan
                </a>
                <a href="../laporan.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
                    Rekap Laporan
                </a>

                <!-- User Dropdown -->
                <div class="relative ml-2" id="userMenuContainer">
                    <button type="button" onclick="toggleDropdown('userMenu')" class="inline-flex items-center gap-2 pl-2.5 pr-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-800 transition-all focus:outline-none focus:ring-2 focus:ring-blue-600/20 cursor-pointer">
                        <div class="w-5 h-5 rounded-md bg-blue-50 text-blue-700 flex items-center justify-center font-bold text-[11px]">
                            <?= strtoupper(substr($user_name, 0, 1)); ?>
                        </div>
                        <span class="max-w-[140px] truncate"><?= htmlspecialchars($user_name); ?></span>
                        <i class="bi bi-chevron-down text-[10px] text-slate-400"></i>
                    </button>

                    <div id="userMenu" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-lg border border-slate-200 py-1.5 z-50">
                        <div class="px-4 py-2 border-b border-slate-100 text-xs">
                            <p class="font-bold text-slate-900 truncate"><?= htmlspecialchars($user_name); ?></p>
                            <span class="inline-block mt-0.5 px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 text-[10px] font-bold border border-blue-200/60"><?= $role_label; ?></span>
                        </div>
                        <a href="../logout.php" class="w-full text-left flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-red-600 hover:bg-red-50 transition-colors">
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

        <!-- Panel Mobile -->
        <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-slate-200 px-4 py-3 space-y-1.5">
            <div class="pb-2 border-b border-slate-100 flex flex-col text-xs">
                <span class="font-bold text-slate-900 text-sm"><?= htmlspecialchars($user_name); ?></span>
                <span class="text-slate-500 text-[11px] font-mono mt-0.5"><?= $role_label; ?></span>
            </div>
            <a href="../../index.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Beranda</a>
            <a href="../siswa.php" class="block px-3 py-2 rounded-lg text-xs font-bold bg-slate-900 text-white">Data Siswa</a>
            <a href="../guru.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50 <?= can_view_guru() ? '' : 'hidden'; ?>">Data Guru</a>
            <a href="../ktnpelanggaran.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Ketentuan</a>
            <a href="../laporan.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Rekap Laporan</a>
            <div class="border-t border-slate-100 pt-2">
                <a href="../logout.php" class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-bold text-red-600 hover:bg-red-50">
                    <i class="bi bi-box-arrow-right"></i> Keluar
                </a>
            </div>
        </div>
    </header>

    <!-- Main Workspace -->
    <main class="flex-grow py-8 sm:py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <!-- Breadcrumb Navigation -->
            <div class="flex items-center justify-between">
                <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                    <a href="../siswa.php" class="hover:text-blue-600 transition-colors">Data Siswa</a>
                    <i class="bi bi-chevron-right text-[10px] text-slate-400"></i>
                    <a href="../data_siswa.php?id=<?= $id; ?>" class="hover:text-blue-600 transition-colors"><?= htmlspecialchars($siswa["nama_siswa"]); ?></a>
                    <i class="bi bi-chevron-right text-[10px] text-slate-400"></i>
                    <span class="text-slate-900 font-bold">Ubah Data</span>
                </nav>
                <a href="../data_siswa.php?id=<?= $id; ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-slate-200/90 text-slate-700 hover:bg-slate-100 text-xs font-bold transition-all shadow-sm">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali</span>
                </a>
            </div>

            <!-- Form Card -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/60 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-lg border border-blue-200/60">
                            <i class="bi bi-pencil-square"></i>
                        </div>
                        <div>
                            <h1 class="text-lg font-bold text-slate-900">Edit Data Siswa</h1>
                            <p class="text-xs text-slate-500">Perbarui informasi identitas dan data wali murid</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 font-mono text-xs font-semibold">
                        NIS: <?= htmlspecialchars($siswa["nis"]); ?>
                    </span>
                </div>

                <div class="p-6 sm:p-8">
                    <form action="" method="post" enctype="multipart/form-data" class="space-y-6">
                        <input type="hidden" name="id" value="<?= intval($siswa["id_siswa"]); ?>">
                        <input type="hidden" name="fotoLama" value="<?= htmlspecialchars($siswa["foto"] ?? ''); ?>">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <!-- Tingkat Kelas -->
                            <div>
                                <label for="kelas" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Tingkat Kelas</label>
                                <select name="kelas" id="kelas" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all cursor-pointer font-medium" required>
                                    <option value="">Pilih Tingkat</option>
                                    <?php foreach ($kelas_sekolah as $k) : ?>
                                        <option value="<?= $k["id_kelas"]; ?>" <?= ($k["id_kelas"] == $siswa["id_kelas"]) ? 'selected' : ''; ?>>
                                            Kelas <?= $k["nama_kelas"]; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Jurusan -->
                            <div>
                                <label for="jurusan" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Jurusan</label>
                                <select name="jurusan" id="jurusan" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all cursor-pointer font-medium" required>
                                    <?php foreach ($jurusan_sekolah as $j) : ?>
                                        <option value="<?= $j["id_jurusan"]; ?>" <?= ($j["id_jurusan"] == $siswa["id_jurusan"]) ? 'selected' : ''; ?>>
                                            <?= $j["kode_jurusan"]; ?> — <?= $j["nama_jurusan"]; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- NIS -->
                        <div>
                            <label for="nis" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nomor Induk Siswa (NIS)</label>
                            <input type="number" id="nis" name="nis" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all font-mono" required autocomplete="off" value="<?= htmlspecialchars($siswa["nis"]); ?>" placeholder="5 digit">
                        </div>

                        <!-- Nama Lengkap -->
                        <div>
                            <label for="nama" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nama Lengkap Siswa</label>
                            <input type="text" id="nama" name="nama" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all font-medium" required autocomplete="off" value="<?= htmlspecialchars($siswa["nama_siswa"]); ?>" placeholder="Nama lengkap siswa...">
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Alamat Email</label>
                            <input type="email" id="email" name="email" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all" required autocomplete="off" value="<?= htmlspecialchars($siswa["email"] ?? ''); ?>" placeholder="email@smkn12jakarta.sch.id">
                        </div>

                        <div class="pt-4 border-t border-slate-100">
                            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-4">Informasi Orang Tua / Wali</h2>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="nama_orang_tua" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nama Orang Tua / Wali</label>
                                    <input type="text" id="nama_orang_tua" name="nama_orang_tua" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all font-medium" required autocomplete="off" value="<?= htmlspecialchars($ot["nama_orang_tua"] ?? ''); ?>" placeholder="Nama lengkap orang tua...">
                                </div>
                                <div>
                                    <label for="nomor_whatsapp" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">No. WhatsApp Wali</label>
                                    <input type="text" id="nomor_whatsapp" name="nomor_whatsapp" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all font-mono" required autocomplete="off" value="<?= htmlspecialchars($ot["nomor_whatsapp"] ?? ''); ?>" placeholder="Contoh: 081234567890">
                                </div>
                            </div>
                        </div>

                        <!-- Avatar Inisial Siswa -->
                        <div class="pt-4 border-t border-slate-100">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Avatar Siswa</label>
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 rounded-2xl bg-blue-50 border border-blue-200/80 flex items-center justify-center shrink-0">
                                    <span class="text-xl font-black text-blue-600">
                                        <?= strtoupper(substr($siswa["nama_siswa"], 0, 2)); ?>
                                    </span>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-slate-800">Avatar Inisial Otomatis</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Sistem menggunakan inisial nama siswa secara terpadu.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="pt-6 border-t border-slate-100 flex flex-col-reverse sm:flex-row gap-3 justify-end">
                            <a href="../data_siswa.php?id=<?= $id; ?>" class="px-6 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-100 transition-colors text-center">
                                Batal
                            </a>
                            <button type="submit" name="ubah" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-sm shadow-blue-500/20 active:scale-[0.99] transition-all">
                                <i class="bi bi-check-lg"></i>
                                <span>Simpan Perubahan</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="mt-auto border-t border-slate-200/90 bg-white py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-semibold text-slate-600">
            <p>&copy; Copyright 2022, RPL A0204. All rights reserved.</p>
            <p>updated 2026, RPL R2809.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        function toggleDropdown(id) {
            const dropdown = document.getElementById(id);
            if (dropdown) dropdown.classList.toggle('hidden');
        }

        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobileMenu');
            if (mobileMenu) mobileMenu.classList.toggle('hidden');
        }

        window.addEventListener('click', function(e) {
            const container = document.getElementById('userMenuContainer');
            const menu = document.getElementById('userMenu');
            if (container && menu && !container.contains(e.target)) {
                menu.classList.add('hidden');
            }
        });

        // Dynamic AJAX loading for class to major
        $("#kelas").change(function() {
            const id_kelas = $("#kelas").val();
            if(id_kelas !== "") {
                $.ajax({
                    type: "POST",
                    dataType: "html",
                    url: "../data_lapor.php",
                    data: "kelas=" + id_kelas,
                    success: function(data) {
                        $("#jurusan").html(data);
                    }
                });
            }
        });
    </script>
</body>
</html>
