<?php
session_start();
require "./functions.php";

if (!isset($_SESSION["login"])) {
    header('Location: ./login.php');
    exit;
}

if (!can_view_guru()) {
    header("Location: ./../index.php");
    exit;
}

if (isset($_SESSION["admin"])) {
    $admin = "hidden";
} else {
    $admin = "";
}

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
if ($id <= 0) {
    header("Location: ./guru.php");
    exit;
}

$guru_q = query("SELECT * FROM guru_pembina WHERE id_guru = $id");
if (empty($guru_q)) {
    header("Location: ./guru.php");
    exit;
}
$guru = $guru_q[0];

$user_name = get_logged_in_user_name();
$role_label = get_logged_in_role_label();

// Ambil riwayat laporan yang dibuat guru ini
$nip_guru = mysqli_real_escape_string($conn, $guru["nip"]);
$riwayat_laporan = query("SELECT ps.*, s.nama_siswa, s.nis, k.nama_kelas, j.kode_jurusan 
    FROM pelanggaran_siswa ps 
    INNER JOIN siswa s ON ps.id_pelanggar = s.id_siswa 
    INNER JOIN kelas k ON s.id_kelas = k.id_kelas 
    INNER JOIN jurusan j ON s.id_jurusan = j.id_jurusan 
    WHERE ps.id_pelapor = '$nip_guru' 
    ORDER BY ps.waktu_pelanggaran DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Guru: <?= htmlspecialchars($guru["nama_guru"]); ?> — SMKN 12</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" href="../img/logosmk12.png">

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
            <a href="../index.php" class="flex items-center gap-3 group">
                <img src="../img/logosmk12.png" alt="Logo SMKN 12 Jakarta" class="w-9 h-9 object-contain transition-transform group-hover:scale-105">
                <div class="flex flex-col">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">SMK Negeri 12 Jakarta</span>
                    <span class="text-sm font-extrabold tracking-tight text-slate-900 group-hover:text-blue-600 transition-colors">SKORKITA</span>
                </div>
            </a>

            <!-- Menu Desktop -->
            <div class="hidden md:flex items-center gap-1">
                <a href="../index.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
                    Beranda
                </a>
                <a href="./siswa.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
                    Data Siswa
                </a>
                <a href="./guru.php" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-900 text-white transition-colors">
                    Data Guru
                </a>
                <a href="./ktnpelanggaran.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
                    Ketentuan
                </a>
                <a href="./laporan.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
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
                        <a href="#" onclick="openModal('ganti_pw')" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 transition-colors" <?= $admin; ?>>
                            <i class="bi bi-key text-slate-400"></i> Ganti Password
                        </a>
                        <div class="border-t border-slate-100 my-1"></div>
                        <a href="./logout.php" class="w-full text-left flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-red-600 hover:bg-red-50 transition-colors">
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
            <a href="../index.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Beranda</a>
            <a href="./siswa.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Data Siswa</a>
            <a href="./guru.php" class="block px-3 py-2 rounded-lg text-xs font-bold bg-slate-900 text-white">Data Guru</a>
            <a href="./ktnpelanggaran.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Ketentuan</a>
            <a href="./laporan.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Rekap Laporan</a>
            <div class="border-t border-slate-100 pt-2">
                <a href="./logout.php" class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-bold text-red-600 hover:bg-red-50">
                    <i class="bi bi-box-arrow-right"></i> Keluar
                </a>
            </div>
        </div>
    </header>

    <!-- Main Workspace -->
    <main class="flex-grow py-8 sm:py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <!-- Breadcrumbs & Quick Back -->
            <div class="flex items-center justify-between">
                <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                    <a href="../index.php" class="hover:text-blue-600 transition-colors">Beranda</a>
                    <i class="bi bi-chevron-right text-[10px] text-slate-400"></i>
                    <a href="./guru.php" class="hover:text-blue-600 transition-colors">Data Guru</a>
                    <i class="bi bi-chevron-right text-[10px] text-slate-400"></i>
                    <span class="text-slate-900 font-bold truncate max-w-[200px]"><?= htmlspecialchars($guru["nama_guru"]); ?></span>
                </nav>
                <a href="./guru.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-slate-200/90 text-slate-700 hover:bg-slate-100 text-xs font-bold transition-all shadow-sm">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali ke Direktori</span>
                </a>
            </div>

            <!-- Profile Hero Card (Minimalist Swiss Style) -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row gap-6 items-start">
                    
                    <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl bg-blue-50 border border-blue-200/70 text-blue-700 flex items-center justify-center font-bold text-3xl shrink-0 shadow-sm">
                        <?= strtoupper(substr($guru["nama_guru"], 0, 1)); ?>
                    </div>

                    <div class="flex-grow space-y-4 w-full">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                            <div>
                                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                                    <?= htmlspecialchars($guru["nama_guru"]); ?>
                                </h1>
                                <p class="text-xs sm:text-sm text-slate-500 font-mono mt-1">
                                    NIP / NUPTK: <span class="font-bold text-slate-800"><?= htmlspecialchars($guru["nip"]); ?></span>
                                </p>
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold self-start <?= (strtolower($guru["role"]) === 'admin') ? 'bg-indigo-50 text-indigo-700 border border-indigo-200/70' : 'bg-blue-50 text-blue-700 border border-blue-200/70'; ?>">
                                <?= htmlspecialchars($guru["role"] ?: 'Guru / Pembina'); ?>
                            </span>
                        </div>

                        <!-- Data Specs -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/60">
                                <span class="text-slate-600 font-bold uppercase tracking-wider block mb-1">Email Resmi</span>
                                <span class="font-bold text-slate-900 text-sm truncate block"><?= htmlspecialchars($guru["email"] ?: '-'); ?></span>
                            </div>
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/60">
                                <span class="text-slate-600 font-bold uppercase tracking-wider block mb-1">Status Pengguna</span>
                                <span class="font-bold text-emerald-700 text-sm flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Aktif Terdaftar
                                </span>
                            </div>
                        </div>

                        <!-- Action Toolbar -->
                        <?php if (can_manage_guru()) : ?>
                            <div class="flex flex-wrap items-center gap-2.5 pt-2">
                                <a href="./ubah/ubah_guru.php?id=<?= $id; ?>" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm shadow-blue-500/20 active:scale-[0.99] transition-all">
                                    <i class="bi bi-pencil-fill"></i> Ubah Data
                                </a>
                                <button onclick="openModal('ganti_pw')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all border border-slate-200/80" <?= $admin; ?>>
                                    <i class="bi bi-key-fill"></i> Reset Password
                                </button>
                                <a href="./hapus/hapus_guru.php?id=<?= $id; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data guru ini?')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold border border-rose-200/80 transition-all">
                                    <i class="bi bi-trash-fill"></i> Hapus Guru
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>

            <!-- Teacher Activity / Reports Log Section -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/60 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-sm border border-blue-200/60">
                            <i class="bi bi-clipboard-data-fill"></i>
                        </div>
                        <h2 class="font-bold text-slate-900 text-base">Riwayat Laporan Kedisiplinan oleh Guru Ini</h2>
                    </div>
                    <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 border border-slate-200/60">
                        <?= count($riwayat_laporan); ?> Catatan Terbaru
                    </span>
                </div>

                <div class="divide-y divide-slate-100">
                    <?php if (!empty($riwayat_laporan)) : ?>
                        <?php foreach ($riwayat_laporan as $lap) : ?>
                            <div class="p-4 sm:p-5 hover:bg-slate-50/70 transition-colors flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                                <div>
                                    <div class="flex items-center gap-2 mb-1">
                                        <a href="./data_siswa.php?id=<?= $lap["id_pelanggar"]; ?>" class="font-bold text-slate-900 hover:text-blue-600 transition-colors text-sm">
                                            <?= htmlspecialchars($lap["nama_siswa"]); ?>
                                        </a>
                                        <span class="text-slate-400">•</span>
                                        <span class="font-semibold text-slate-500">Kelas <?= htmlspecialchars($lap["nama_kelas"]); ?> (<?= htmlspecialchars($lap["kode_jurusan"]); ?>)</span>
                                    </div>
                                    <p class="text-slate-600">
                                        Waktu: <?= date('d M Y, H:i', strtotime($lap["waktu_pelanggaran"])); ?> WIB
                                    </p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200/70">
                                        -<?= $lap["poin_berkurang"]; ?> Poin
                                    </span>
                                    <a href="./data_siswa.php?id=<?= $lap["id_pelanggar"]; ?>" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-blue-50 text-slate-700 hover:text-blue-600 font-bold transition-all border border-slate-200/60">
                                        <span>Lihat Siswa</span>
                                        <i class="bi bi-chevron-right text-[10px]"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <div class="py-12 text-center text-slate-400">
                            <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                <i class="bi bi-inbox text-2xl"></i>
                            </div>
                            <p class="font-bold text-slate-700 text-sm">Belum ada riwayat input laporan</p>
                            <p class="text-xs text-slate-400 mt-1">Guru ini belum pernah mencatat laporan pelanggaran siswa.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </main>

    <!-- Modal Ganti Password -->
    <div id="ganti_pw" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-pw-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" onclick="closeModal('ganti_pw')"></div>
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-200">
                <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <h3 class="text-base font-bold text-slate-900" id="modal-pw-title">Reset Password Guru</h3>
                    <button type="button" onclick="closeModal('ganti_pw')" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors">
                        <i class="bi bi-x-lg text-sm"></i>
                    </button>
                </div>
                <div class="p-6">
                    <form action="./ubah/ubah_password.php?id=<?= $id; ?>" method="post" id="form_ganti_pw" class="space-y-4">
                        <input type="hidden" name="username" value="<?= htmlspecialchars($guru["nip"]); ?>">
                        <div>
                            <label for="pw_lama" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Password Lama</label>
                            <input type="password" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all" id="pw_lama" placeholder="Password lama..." name="pw_lama" required autocomplete="off">
                        </div>
                        <div>
                            <label for="pw_baru" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Password Baru</label>
                            <input type="password" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all" id="pw_baru" name="pw_baru" required placeholder="Password baru..." autocomplete="off">
                        </div>
                        <div>
                            <label for="con_pw_baru" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Konfirmasi Password Baru</label>
                            <input type="password" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all" id="con_pw_baru" name="con_pw_baru" required placeholder="Ulangi password baru..." autocomplete="off">
                        </div>
                    </form>
                </div>
                <div class="bg-slate-50 px-6 py-4 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5 border-t border-slate-100">
                    <button type="button" onclick="closeModal('ganti_pw')" class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-100 transition-colors">Batal</button>
                    <button type="submit" form="form_ganti_pw" name="ganti" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-sm shadow-blue-500/20 transition-all">Simpan</button>
                </div>
            </div>
        </div>
    </div>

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

        function openModal(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }
    </script>
</body>
</html>
