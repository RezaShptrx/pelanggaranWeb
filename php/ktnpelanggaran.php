<?php
session_start();

if (!isset($_SESSION["login"])) {
    header('Location: ./login.php');
    exit;
}

if (isset($_SESSION["guru"])) {
    $guru = "hidden";
    $role_label = "Guru / Pembina";
} else {
    $guru = "";
}

if (isset($_SESSION["osis"])) {
    $osis = "hidden";
    $role_label = "Pengurus OSIS";
} else {
    $osis = "";
}

if (isset($_SESSION["k3"])) {
    $k3 = "hidden";
    $role_label = "Petugas K3";
} else {
    $k3 = "";
}

if (isset($_SESSION["siswa"])) {
    $siswa = "hidden";
    $link = "./halaman_siswa.php";
    $role_label = "Siswa";
} else {
    $siswa = "";
    $link = "./../index.php";
}

if (isset($_SESSION["admin"])) {
    $admin = "hidden";
    $role_label = "Administrator";
} else {
    $admin = "";
}

if (!isset($role_label)) {
    $role_label = "Petugas";
}

include('./functions.php');

// User display name for navbar
$user_name = get_logged_in_user_name();
$role_label = get_logged_in_role_label();

$ktnpelanggaran = query("SELECT * FROM ket_pelanggaran ORDER BY jenis_pelanggaran ASC, poin_pelanggaran ASC");
$ktnprestasi = query("SELECT * FROM ket_prestasi ORDER BY poin_prestasi DESC");

if (isset($_POST["tambah_prestasi"])) {
    if (tambah_ketprestasi($_POST) > 0) {
        echo "<script>
              alert('Ketentuan prestasi berhasil ditambahkan!');
              document.location.href = './ktnpelanggaran.php';
              </script>";
        exit;
    } else {
        echo "<script>
             alert('Gagal menambahkan ketentuan prestasi!');
             document.location.href = './ktnpelanggaran.php';
             </script>";
        exit;
    }
}

if (isset($_POST["tambah_plgr"])) {
    if (tambah_pelanggaran($_POST) > 0) {
        echo "<script>
              alert('Ketentuan pelanggaran berhasil ditambahkan!');
              document.location.href = './ktnpelanggaran.php';
              </script>";
        exit;
    } else {
        echo "<script>
             alert('Gagal menambahkan ketentuan pelanggaran!');
             document.location.href = './ktnpelanggaran.php';
             </script>";
        exit;
    }
}

// Group pelanggaran by type
$grouped_pelanggaran = [];
foreach ($ktnpelanggaran as $plgr) {
    $jenis = ucwords(trim($plgr["jenis_pelanggaran"]));
    if (empty($jenis)) $jenis = "Umum";
    $grouped_pelanggaran[$jenis][] = $plgr;
}
?>
<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Ketentuan Poin — SMKN 12 Jakarta</title>
    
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
            <a href="<?= $link; ?>" class="flex items-center gap-3 group">
                <img src="../img/logosmk12.png" alt="Logo SMKN 12 Jakarta" class="w-9 h-9 object-contain transition-transform group-hover:scale-105">
                <div class="flex flex-col">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">SMK Negeri 12 Jakarta</span>
                    <span class="text-sm font-extrabold tracking-tight text-slate-900 group-hover:text-blue-600 transition-colors">SKORKITA</span>
                </div>
            </a>

            <!-- Menu Desktop -->
            <div class="hidden md:flex items-center gap-1">
                <a href="../index.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors" <?= $siswa; ?>>
                    Beranda
                </a>
                <a href="./siswa.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors" <?= $siswa; ?>>
                    Data Siswa
                </a>
                <a href="./guru.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors <?= can_view_guru() ? '' : 'hidden'; ?>">
                    Data Guru
                </a>
                <a href="./ktnpelanggaran.php" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-900 text-white transition-colors">
                    Ketentuan
                </a>
                <a href="./laporan.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors" <?= $siswa; ?>>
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
            <a href="../index.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50" <?= $siswa; ?>>Beranda</a>
            <a href="./siswa.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50" <?= $siswa; ?>>Data Siswa</a>
            <a href="./guru.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50 <?= can_view_guru() ? '' : 'hidden'; ?>">Data Guru</a>
            <a href="./ktnpelanggaran.php" class="block px-3 py-2 rounded-lg text-xs font-bold bg-slate-900 text-white">Ketentuan</a>
            <a href="./laporan.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50" <?= $siswa; ?>>Rekap Laporan</a>
            <div class="border-t border-slate-100 pt-2">
                <a href="./logout.php" class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-bold text-red-600 hover:bg-red-50">
                    <i class="bi bi-box-arrow-right"></i> Keluar
                </a>
            </div>
        </div>
    </header>

    <!-- Main Workspace -->
    <main class="flex-grow py-8 sm:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <!-- Page Header (Unboxed, spacious Swiss layout) -->
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 pb-2 border-b border-slate-200/70">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-bold border border-blue-200/60 mb-2">
                        <i class="bi bi-journal-bookmark-fill text-blue-600"></i>
                        <span>Pedoman & Master Regulasi</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">Ketentuan Poin Tata Tertib</h1>
                    <p class="text-sm sm:text-base text-slate-500 mt-1 max-w-2xl">
                        Daftar master acuan bobot pengurangan poin pelanggaran serta penambahan poin penghargaan prestasi siswa.
                    </p>
                </div>

                <!-- Top Quick Actions -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <?php if (can_manage_ketentuan()) : ?>
                        <button onclick="openModal('upload_excel')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-sm shadow-emerald-600/20 active:scale-[0.99] transition-all">
                            <i class="bi bi-file-earmark-excel-fill text-base"></i>
                            <span>Import Excel</span>
                        </button>
                    <?php endif; ?>
                    <?php if (can_add_ketentuan()) : ?>
                        <button onclick="openModal('tambah_plgr')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-bold shadow-sm shadow-rose-600/20 active:scale-[0.99] transition-all">
                            <i class="bi bi-plus-circle-fill text-base"></i>
                            <span>Tambah Pelanggaran</span>
                        </button>
                        <button onclick="openModal('tambah_prestasi')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-sm shadow-blue-600/20 active:scale-[0.99] transition-all">
                            <i class="bi bi-plus-circle-fill text-base"></i>
                            <span>Tambah Prestasi</span>
                        </button>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Segmented Control Switcher & Live Search Filter -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
                
                <!-- Tab Switcher -->
                <div class="inline-flex p-1.5 rounded-2xl bg-slate-200/70 border border-slate-300/50 shadow-inner w-full sm:w-auto">
                    <button id="tabBtnPelanggaran" onclick="switchTab('pelanggaran')" class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all bg-white text-slate-900 shadow-sm">
                        <i class="bi bi-exclamation-triangle-fill text-rose-600"></i>
                        <span>Pelanggaran (<?= count($ktnpelanggaran); ?>)</span>
                    </button>
                    <button id="tabBtnPrestasi" onclick="switchTab('prestasi')" class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all text-slate-600 hover:text-slate-900">
                        <i class="bi bi-trophy-fill text-blue-600"></i>
                        <span>Prestasi (<?= count($ktnprestasi); ?>)</span>
                    </button>
                </div>

                <!-- Instant Live Search Box -->
                <div class="relative w-full sm:w-80">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="bi bi-search text-xs"></i>
                    </div>
                    <input type="text" id="liveSearchInput" onkeyup="filterKetentuan()" placeholder="Filter ketentuan secara langsung..." class="w-full pl-9 pr-4 py-2.5 text-xs bg-white border border-slate-200 rounded-xl focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all placeholder:text-slate-400 shadow-sm font-medium">
                </div>

            </div>

            <!-- TAB 1: KETENTUAN PELANGGARAN -->
            <div id="sectionPelanggaran" class="space-y-6">
                <?php foreach ($grouped_pelanggaran as $kategori => $items) : ?>
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden rule-group-card">
                        <div class="px-6 py-3.5 bg-slate-50/80 border-b border-slate-200/80 flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                                <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">
                                    Kategori: <?= htmlspecialchars($kategori); ?>
                                </h2>
                            </div>
                            <span class="text-xs font-semibold text-slate-500"><?= count($items); ?> butir aturan</span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="text-[11px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-100 bg-white">
                                        <th class="py-3 px-4 w-12 text-center">No</th>
                                        <th class="py-3 px-5">Deskripsi Pelanggaran Tata Tertib</th>
                                        <th class="py-3 px-4 w-32 text-center">Pengurangan</th>
                                        <th class="py-3 px-4 w-28 text-center" <?php if (!can_manage_ketentuan()) echo 'style="display:none;"'; ?>>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-xs text-slate-700">
                                    <?php $no = 1; ?>
                                    <?php foreach ($items as $plgr) : ?>
                                        <tr class="hover:bg-slate-50/70 transition-colors rule-row">
                                            <td class="py-3 px-4 text-center text-slate-400 font-semibold"><?= $no++; ?></td>
                                            <td class="py-3 px-5 font-medium text-slate-900 rule-desc">
                                                <?= htmlspecialchars(ucfirst($plgr["det_pelanggaran"])); ?>
                                            </td>
                                            <td class="py-3 px-4 text-center">
                                                <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200/70">
                                                    -<?= $plgr["poin_pelanggaran"]; ?> Poin
                                                </span>
                                            </td>
                                            <td class="py-3 px-4 text-center" <?php if (!can_manage_ketentuan()) echo 'style="display:none;"'; ?>>
                                                <div class="flex items-center justify-center gap-1.5">
                                                    <a href="./ubah/ubah_plgr.php?id=<?= $plgr["id_pelanggaran"]; ?>" class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-slate-100 hover:bg-blue-50 text-slate-600 hover:text-blue-600 text-xs font-bold transition-all border border-slate-200/60 hover:border-blue-200" title="Ubah Aturan">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <a href="./hapus/hapus_plgr.php?id=<?= $plgr["id_pelanggaran"]; ?>" onclick="return confirm('Hapus butir pelanggaran ini?')" class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 text-xs font-bold transition-all border border-slate-200/60 hover:border-rose-200" title="Hapus Aturan">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- TAB 2: KETENTUAN PRESTASI -->
            <div id="sectionPrestasi" class="hidden space-y-6">
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden rule-group-card">
                    <div class="px-6 py-3.5 bg-slate-50/80 border-b border-slate-200/80 flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span>
                            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">
                                Daftar Ketentuan Penghargaan Prestasi
                            </h2>
                        </div>
                        <span class="text-xs font-semibold text-slate-500"><?= count($ktnprestasi); ?> butir ketentuan</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-[11px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-100 bg-white">
                                    <th class="py-3 px-4 w-12 text-center">No</th>
                                    <th class="py-3 px-5">Kategori / Kualifikasi Prestasi</th>
                                    <th class="py-3 px-4 w-32 text-center">Bonus Poin</th>
                                    <th class="py-3 px-4 w-28 text-center" <?php if (!can_manage_ketentuan()) echo 'style="display:none;"'; ?>>Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs text-slate-700">
                                <?php $np = 1; ?>
                                <?php foreach ($ktnprestasi as $prestasi) : ?>
                                    <tr class="hover:bg-slate-50/70 transition-colors rule-row">
                                        <td class="py-3 px-4 text-center text-slate-400 font-semibold"><?= $np++; ?></td>
                                        <td class="py-3 px-5 font-medium text-slate-900 rule-desc">
                                            <?= htmlspecialchars(ucfirst($prestasi["det_prestasi"])); ?>
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200/70">
                                                +<?= $prestasi["poin_prestasi"]; ?> Poin
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-center" <?php if (!can_manage_ketentuan()) echo 'style="display:none;"'; ?>>
                                            <div class="flex items-center justify-center gap-1.5">
                                                <a href="./ubah/ubah_prestasi.php?id=<?= $prestasi["id_prestasi"]; ?>" class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-slate-100 hover:bg-blue-50 text-slate-600 hover:text-blue-600 text-xs font-bold transition-all border border-slate-200/60 hover:border-blue-200" title="Ubah">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="./hapus/hapus_prestasi.php?id=<?= $prestasi["id_prestasi"]; ?>" onclick="return confirm('Hapus kategori prestasi ini?')" class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 text-xs font-bold transition-all border border-slate-200/60 hover:border-rose-200" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- Modal Tambah Pelanggaran -->
    <div id="tambah_plgr" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-plgr-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" onclick="closeModal('tambah_plgr')"></div>
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-200">
                <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center font-bold text-lg border border-rose-200/60">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900" id="modal-plgr-title">Tambah Butir Pelanggaran</h3>
                            <p class="text-xs text-slate-500">Definisikan aturan dan bobot poin sanksi</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeModal('tambah_plgr')" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors">
                        <i class="bi bi-x-lg text-sm"></i>
                    </button>
                </div>

                <div class="p-6">
                    <form action="" method="post" id="form_tambah_plgr" class="space-y-4">
                        <div>
                            <label for="jenis_plgr" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Kategori / Jenis Pelanggaran</label>
                            <input type="text" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all placeholder:text-slate-400 font-medium" id="jenis_plgr" placeholder="Contoh: Kerapian, Kedisiplinan, Berat" name="jenis_plgr" required autocomplete="off">
                        </div>

                        <div>
                            <label for="det_plgr" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Deskripsi Pelanggaran</label>
                            <textarea class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all placeholder:text-slate-400 font-medium resize-none" id="det_plgr" name="det_plgr" rows="3" required placeholder="Jelaskan tindakan pelanggaran secara spesifik..." autocomplete="off"></textarea>
                        </div>

                        <div>
                            <label for="poin_plgr" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Bobot Poin Pengurangan</label>
                            <input type="number" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all placeholder:text-slate-400 font-mono" id="poin_plgr" name="poin" required placeholder="Contoh: 5, 10, 25" min="1" autocomplete="off">
                        </div>
                    </form>
                </div>

                <div class="bg-slate-50 px-6 py-4 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5 border-t border-slate-100">
                    <button type="button" onclick="closeModal('tambah_plgr')" class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-100 transition-colors">
                        Batal
                    </button>
                    <button type="submit" form="form_tambah_plgr" name="tambah_plgr" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-bold shadow-sm shadow-rose-500/20 transition-all">
                        Simpan Pelanggaran
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Prestasi -->
    <div id="tambah_prestasi" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-pres-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" onclick="closeModal('tambah_prestasi')"></div>
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-200">
                <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-lg border border-blue-200/60">
                            <i class="bi bi-trophy-fill"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900" id="modal-pres-title">Tambah Ketentuan Prestasi</h3>
                            <p class="text-xs text-slate-500">Definisikan penghargaan prestasi dan bonus poin</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeModal('tambah_prestasi')" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors">
                        <i class="bi bi-x-lg text-sm"></i>
                    </button>
                </div>

                <div class="p-6">
                    <form action="" method="post" id="form_tambah_prestasi" class="space-y-4">
                        <div>
                            <label for="det_prestasi" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Deskripsi / Tingkat Prestasi</label>
                            <input type="text" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all placeholder:text-slate-400 font-medium" id="det_prestasi" name="det_prestasi" required placeholder="Contoh: Juara 1 Lomba Tingkat Provinsi" autocomplete="off">
                        </div>

                        <div>
                            <label for="poin_prestasi" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Poin Penghargaan (Bonus)</label>
                            <input type="number" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all placeholder:text-slate-400 font-mono" id="poin_prestasi" name="poin" required placeholder="Contoh: 15, 25, 50" min="1" autocomplete="off">
                        </div>
                    </form>
                </div>

                <div class="bg-slate-50 px-6 py-4 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5 border-t border-slate-100">
                    <button type="button" onclick="closeModal('tambah_prestasi')" class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-100 transition-colors">
                        Batal
                    </button>
                    <button type="submit" form="form_tambah_prestasi" name="tambah_prestasi" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-sm shadow-blue-500/20 transition-all">
                        Simpan Prestasi
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Upload Excel Pelanggaran -->
    <div id="upload_excel" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-excel-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" onclick="closeModal('upload_excel')"></div>
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-200">
                <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-lg border border-emerald-200/60">
                            <i class="bi bi-file-earmark-excel-fill"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900" id="modal-excel-title">Import Ketentuan (Excel)</h3>
                            <p class="text-xs text-slate-500">Unggah berkas spreadsheet format .xlsx</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeModal('upload_excel')" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors">
                        <i class="bi bi-x-lg text-sm"></i>
                    </button>
                </div>

                <div class="p-6 space-y-4">
                    <div class="p-4 rounded-xl bg-blue-50/70 border border-blue-200/60 text-xs text-slate-700 leading-relaxed">
                        <div class="flex items-center justify-between mb-2 pb-2 border-b border-blue-200/40">
                            <span class="font-bold text-slate-900">Format Kolom Excel:</span>
                            <a href="download_template.php?type=pelanggaran" class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg shadow-sm transition-colors text-[11px]">
                                <i class="bi bi-download"></i> Unduh Format
                            </a>
                        </div>
                        <ul class="space-y-1 list-disc list-inside text-slate-600">
                            <li><strong class="text-slate-800">Kolom 1:</strong> Jenis (misal: ringan / sedang / berat)</li>
                            <li><strong class="text-slate-800">Kolom 2:</strong> Detail Deskripsi Pelanggaran</li>
                            <li><strong class="text-slate-800">Kolom 3:</strong> Bobot Poin (Angka)</li>
                        </ul>
                    </div>

                    <form action="./import_plgr.php" method="post" enctype="multipart/form-data" id="form_upload_excel" class="space-y-3">
                        <label for="file_excel" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Pilih Berkas (.xlsx)</label>
                        <input type="file" class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer border border-slate-200 rounded-xl" id="file_excel" name="file_excel" accept=".xlsx" required>
                    </form>
                </div>

                <div class="bg-slate-50 px-6 py-4 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5 border-t border-slate-100">
                    <button type="button" onclick="closeModal('upload_excel')" class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-100 transition-colors">
                        Batal
                    </button>
                    <button type="submit" form="form_upload_excel" name="upload" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-sm shadow-emerald-500/20 transition-all">
                        Unggah & Import
                    </button>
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

        // Tab Switcher
        function switchTab(tab) {
            const secPlgr = document.getElementById('sectionPelanggaran');
            const secPres = document.getElementById('sectionPrestasi');
            const btnPlgr = document.getElementById('tabBtnPelanggaran');
            const btnPres = document.getElementById('tabBtnPrestasi');

            if (tab === 'pelanggaran') {
                secPlgr.classList.remove('hidden');
                secPres.classList.add('hidden');
                btnPlgr.className = 'flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all bg-white text-slate-900 shadow-sm';
                btnPres.className = 'flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all text-slate-600 hover:text-slate-900';
            } else {
                secPres.classList.remove('hidden');
                secPlgr.classList.add('hidden');
                btnPres.className = 'flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all bg-white text-slate-900 shadow-sm';
                btnPlgr.className = 'flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all text-slate-600 hover:text-slate-900';
            }
            filterKetentuan();
        }

        // Real-time client-side live filter
        function filterKetentuan() {
            const filter = document.getElementById('liveSearchInput').value.toLowerCase();
            const activeSection = document.getElementById('sectionPelanggaran').classList.contains('hidden') ? 
                                  document.getElementById('sectionPrestasi') : document.getElementById('sectionPelanggaran');

            const groups = activeSection.querySelectorAll('.rule-group-card');
            groups.forEach(group => {
                let anyVisible = false;
                const rows = group.querySelectorAll('.rule-row');
                rows.forEach(row => {
                    const desc = row.querySelector('.rule-desc')?.textContent.toLowerCase() || '';
                    if (desc.includes(filter)) {
                        row.style.display = '';
                        anyVisible = true;
                    } else {
                        row.style.display = 'none';
                    }
                });
                group.style.display = anyVisible ? '' : 'none';
            });
        }
    </script>
</body>
</html>
