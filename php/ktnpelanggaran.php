<?php
session_start();

if (!isset($_SESSION["login"])) {
    header('Location: ./login.php');
    exit;
}

if (isset($_SESSION["guru"])) {
    $guru = "hidden";
<<<<<<< HEAD
    $role_label = "Guru / Pembina";
=======
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
} else {
    $guru = "";
}

if (isset($_SESSION["osis"])) {
    $osis = "hidden";
<<<<<<< HEAD
    $role_label = "Pengurus OSIS";
=======
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
} else {
    $osis = "";
}

<<<<<<< HEAD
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
=======
if (isset($_SESSION["siswa"])) {
    $siswa = "hidden";
    $link = "./halaman_siswa.php";
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
} else {
    $siswa = "";
    $link = "./../index.php";
}

if (isset($_SESSION["admin"])) {
    $admin = "hidden";
<<<<<<< HEAD
    $role_label = "Administrator";
=======
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
} else {
    $admin = "";
}

<<<<<<< HEAD
if (!isset($role_label)) {
    $role_label = "Petugas";
}

include('./functions.php');

// User display name for navbar
$user_name = get_logged_in_user_name();
$role_label = get_logged_in_role_label();

$ktnpelanggaran = query("SELECT * FROM ket_pelanggaran ORDER BY jenis_pelanggaran ASC, poin_pelanggaran ASC");
$ktnprestasi = query("SELECT * FROM ket_prestasi ORDER BY poin_prestasi DESC");
=======
include('./functions.php');

$ktnpelanggaran = query("SELECT * FROM ket_pelanggaran");
$ktnprestasi = query("SELECT * FROM ket_prestasi");
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa

if (isset($_POST["tambah_prestasi"])) {
    if (tambah_ketprestasi($_POST) > 0) {
        echo "<script>
<<<<<<< HEAD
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
=======
              alert('Data berhasil ditambahkan!');
              document.location.href = './ktnpelanggaran.php';
              </script>";
    } else {
        echo "<script>
             alert('Data gagal ditambahkan!');
             document.location.href = './ktnpelanggaran.php';
             </script>";
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
    }
}

if (isset($_POST["tambah_plgr"])) {
    if (tambah_pelanggaran($_POST) > 0) {
        echo "<script>
<<<<<<< HEAD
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
=======
              alert('Data berhasil ditambahkan!');
              document.location.href = './ktnpelanggaran.php';
              </script>";
    } else {
        echo "<script>
             alert('Data gagal ditambahkan!');
             document.location.href = './ktnpelanggaran.php';
             </script>";
    }
}

?>

<!DOCTYPE html>
<html lang="id">
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<<<<<<< HEAD
    <title>Master Ketentuan Poin — SMKN 12 Jakarta</title>
=======
    <title>Ketentuan | SMKN 12 JAKARTA</title>
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<<<<<<< HEAD
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
=======
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
    <link rel="icon" href="../img/logosmk12.png">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
<<<<<<< HEAD
                        sans: ['"Plus Jakarta Sans"', '-apple-system', 'BlinkMacSystemFont', 'sans-serif'],
=======
                        sans: ['"Inter"', 'sans-serif'],
                        serif: ['"Lora"', 'serif'],
                    },
                    colors: {
                        primary: '#aacddc',
                        secondary: '#6FA8BF',
                        tertiary: '#EFBE9D',
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
                    }
                }
            }
        }
    </script>
<<<<<<< HEAD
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
=======
    <style>
        .custom-scrollbar::-webkit-scrollbar { height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        /* Accordion transition */
        .accordion-content {
            transition: max-height 0.4s ease-in-out, opacity 0.4s ease-in-out;
            max-height: 0;
            opacity: 0;
            overflow: hidden;
        }
        .accordion-content.expanded {
            max-height: 15000px; /* arbitrary large value */
            opacity: 1;
        }
    </style>
</head>
<body class="bg-[#fcfcfd] text-gray-800 font-sans antialiased selection:bg-primary selection:text-white flex flex-col min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100 shadow-[0_4px_30px_rgba(0,0,0,0.02)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-24 items-center">
                <!-- Logo -->
                <a href="<?= $link; ?>" class="flex items-center gap-4 group">
                    <div class="w-14 h-14 rounded-2xl bg-gray-50 flex items-center justify-center p-2 shadow-inner group-hover:shadow-md transition-all">
                        <img src="../img/logosmk12.png" alt="Logo" class="w-full h-full object-contain">
                    </div>
                    <span class="font-serif font-bold text-2xl tracking-wide text-gray-900 group-hover:text-primary transition-colors">OSIS SMKN 12</span>
                </a>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="../index.php" class="text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors py-2 px-1" <?= $siswa; ?>>Beranda</a>
                    <a href="./siswa.php" class="text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors py-2 px-1" <?= $siswa; ?>>Siswa</a>
                    <a href="./guru.php" class="text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors py-2 px-1" <?= $guru; ?> <?= $osis; ?> <?= $siswa; ?>>Guru</a>
                    <a href="./ktnpelanggaran.php" class="text-sm font-semibold text-primary border-b-2 border-primary py-2 px-1">Ketentuan</a>
                    
                    <!-- Dropdown -->
                    <div class="relative ml-4" id="userMenuContainer">
                        <button onclick="toggleDropdown('userMenu')" class="flex items-center justify-center w-10 h-10 rounded-full hover:bg-gray-100 transition-colors focus:ring-2 focus:ring-primary focus:outline-none">
                            <i class="bi bi-list text-xl text-gray-600"></i>
                        </button>
                        <div id="userMenu" class="hidden absolute right-0 mt-3 w-48 bg-white rounded-2xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.1)] border border-gray-100 py-2 z-50 transform origin-top-right transition-all">
                            <?php if (isset($_SESSION["login"])) : ?>
                                <a href="./logout.php" class="w-full flex items-center gap-3 px-5 py-3 text-sm text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors font-medium"><i class="bi bi-box-arrow-right"></i> Keluar</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button onclick="toggleDropdown('mobileMenu')" class="text-gray-500 hover:text-gray-900 p-2 focus:outline-none focus:ring-2 focus:ring-primary rounded-lg">
                        <i class="bi bi-list text-3xl"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile Menu Panel -->
        <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-gray-100 px-4 pt-4 pb-6 space-y-2 shadow-xl">
            <a href="../index.php" class="block px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-50 font-medium" <?= $siswa; ?>>Beranda</a>
            <a href="./siswa.php" class="block px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-50 font-medium" <?= $siswa; ?>>Siswa</a>
            <a href="./guru.php" class="block px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-50 font-medium" <?= $guru; ?> <?= $osis; ?> <?= $siswa; ?>>Guru</a>
            <a href="./ktnpelanggaran.php" class="block px-4 py-3 rounded-xl bg-primary/10 text-primary font-semibold">Ketentuan</a>
            <?php if (isset($_SESSION["login"])) : ?>
                <div class="border-t border-gray-100 my-4 pt-2"></div>
                <a href="./logout.php" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-600 hover:bg-red-50 font-bold"><i class="bi bi-box-arrow-right"></i> Keluar</a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow pt-12 pb-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-[2rem] shadow-[0_8px_30px_rgba(0,0,0,0.04)] border border-gray-100 overflow-hidden">
                <!-- Header -->
                <div class="bg-gradient-to-r from-gray-50 to-white px-8 py-10 border-b border-gray-100 relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1 bg-primary"></div>
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div>
                            <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-primary/10 text-primary mb-4">
                                <i class="bi bi-journal-text text-xl"></i>
                            </div>
                            <h2 class="font-serif text-3xl font-bold text-gray-900 mb-2">Ketentuan</h2>
                            <p class="text-gray-500">Daftar ketentuan prestasi dan pelanggaran tata tertib sekolah.</p>
                        </div>
                        
                        <div class="flex flex-col sm:flex-row gap-3">
                            <button onclick="openModal('upload_excel')" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-emerald-600 text-white font-bold transition-all hover:bg-emerald-700 focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2" <?= $osis; ?><?= $siswa; ?>>
                                <i class="bi bi-file-earmark-excel-fill"></i> Upload Excel (Pelanggaran)
                            </button>
                            <button onclick="openModal('tambah_prestasi')" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-blue-600 text-white font-bold transition-all hover:bg-blue-700 focus:ring-2 focus:ring-blue-600 focus:ring-offset-2" <?= $osis; ?><?= $siswa; ?>>
                                <i class="bi bi-award-fill"></i> Tambah Prestasi
                            </button>
                            <button onclick="openModal('tambah_plgr')" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-red-600 text-white font-bold transition-all hover:bg-red-700 focus:ring-2 focus:ring-red-600 focus:ring-offset-2" <?= $osis; ?><?= $siswa; ?>>
                                <i class="bi bi-exclamation-triangle-fill"></i> Tambah Pelanggaran
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Accordions -->
                <div class="p-8 space-y-6">
                    
                    <!-- Accordion Prestasi -->
                    <div class="border border-gray-200 rounded-2xl overflow-hidden bg-white">
                        <button onclick="toggleAccordion('prestasi-content', 'prestasi-icon')" class="w-full flex items-center justify-between px-6 py-4 bg-gray-50 hover:bg-gray-100 transition-colors focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary">
                            <span class="font-bold text-gray-900 font-serif">Ketentuan Prestasi</span>
                            <i id="prestasi-icon" class="bi bi-chevron-down text-gray-500 transition-transform duration-300 transform rotate-180"></i>
                        </button>
                        
                        <div id="prestasi-content" class="accordion-content expanded bg-white border-t border-gray-100">
                            <div class="p-4 sm:p-6 bg-gray-50/30">

                                <?php
                                $batas_prestasi = 25;
                                $halaman_prestasi = isset($_GET["halaman_prestasi"]) ? (int)$_GET["halaman_prestasi"] : 1;
                                $halaman_awal_prestasi = ($halaman_prestasi > 1) ? ($halaman_prestasi * $batas_prestasi) - $batas_prestasi : 0;
                                $previous_prestasi = $halaman_prestasi - 1;
                                $next_prestasi = $halaman_prestasi + 1;

                                $jumlah_data_prestasi = count($ktnprestasi);
                                $total_halaman_prestasi = ceil($jumlah_data_prestasi / $batas_prestasi);

                                $data_ktnprestasi = query("SELECT * FROM ket_prestasi ORDER BY poin_prestasi DESC LIMIT $halaman_awal_prestasi, $batas_prestasi");
                                ?>

                                <!-- Desktop Table -->
                                <div class="hidden md:block overflow-x-auto border border-gray-200 rounded-xl bg-white shadow-sm">
                                    <table class="w-full text-left border-collapse">
                                        <thead>
                                            <tr class="bg-gray-50 border-b border-gray-200 text-sm text-gray-600">
                                                <th class="py-4 px-6 font-bold tracking-wider uppercase text-center w-20">No</th>
                                                <th class="py-4 px-6 font-bold tracking-wider uppercase">Prestasi</th>
                                                <th class="py-4 px-6 font-bold tracking-wider uppercase text-center w-32">Poin</th>
                                                <th class="py-4 px-6 font-bold tracking-wider uppercase text-center w-32" <?= $osis; ?><?= $siswa; ?>>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100">
                                            <?php $n = $halaman_awal_prestasi + 1; ?>
                                            <?php foreach ($data_ktnprestasi as $prestasi) : ?>
                                                <tr class="hover:bg-gray-50/80 transition-colors">
                                                    <td class="py-4 px-6 text-sm text-gray-500 text-center font-medium"><?= $n++; ?></td>
                                                    <td class="py-4 px-6 text-sm text-gray-800 font-medium"><?= ucfirst($prestasi["det_prestasi"]); ?></td>
                                                    <td class="py-4 px-6 text-center">
                                                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-bold ring-1 ring-inset ring-blue-600/20">
                                                            +<?= $prestasi["poin_prestasi"]; ?>
                                                        </span>
                                                    </td>
                                                    <td class="py-4 px-6 text-center relative dropdown-container" <?= $osis; ?><?= $siswa; ?>>
                                                        <button onclick="toggleDropdown('actionMenuPrestasi_<?= $prestasi["id_prestasi"]; ?>')" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-colors focus:outline-none focus:ring-2 focus:ring-primary">
                                                            <i class="bi bi-three-dots-vertical"></i>
                                                        </button>
                                                        <div id="actionMenuPrestasi_<?= $prestasi["id_prestasi"]; ?>" class="hidden absolute right-12 top-8 mt-1 w-32 bg-white rounded-xl shadow-[0_4px_20px_rgba(0,0,0,0.1)] border border-gray-100 py-1 z-50 text-left">
                                                            <a href="./ubah/ubah_prestasi.php?id=<?= $prestasi["id_prestasi"]; ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary transition-colors">Ubah</a>
                                                            <a href="./hapus/hapus_prestasi.php?id=<?= $prestasi["id_prestasi"]; ?>" onclick="return confirm('Hapus data?')" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">Hapus</a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Mobile Cards -->
                                <div class="md:hidden space-y-3">
                                    <?php $n = $halaman_awal_prestasi + 1; ?>
                                    <?php foreach ($data_ktnprestasi as $prestasi) : ?>
                                    <div class="bg-white border border-gray-200 p-4 rounded-xl shadow-sm flex flex-col gap-3 relative overflow-hidden">
                                        <div class="absolute left-0 top-0 bottom-0 w-1 bg-blue-500"></div>
                                        <div class="flex justify-between items-start pl-2">
                                            <span class="text-xs font-bold text-gray-400">#<?= $n++; ?></span>
                                            <div class="flex items-center gap-2">
                                                <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 text-xs font-bold ring-1 ring-inset ring-blue-600/20">+<?= $prestasi["poin_prestasi"]; ?> Poin</span>
                                                <div class="relative dropdown-container" <?= $osis; ?><?= $siswa; ?>>
                                                    <button onclick="toggleDropdown('actionMenuPrestasiMob_<?= $prestasi["id_prestasi"]; ?>')" class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-colors focus:outline-none">
                                                        <i class="bi bi-three-dots-vertical"></i>
                                                    </button>
                                                    <div id="actionMenuPrestasiMob_<?= $prestasi["id_prestasi"]; ?>" class="hidden absolute right-0 top-8 mt-1 w-32 bg-white rounded-xl shadow-[0_4px_20px_rgba(0,0,0,0.1)] border border-gray-100 py-1 z-50 text-left">
                                                        <a href="./ubah/ubah_prestasi.php?id=<?= $prestasi["id_prestasi"]; ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary transition-colors">Ubah</a>
                                                        <a href="./hapus/hapus_prestasi.php?id=<?= $prestasi["id_prestasi"]; ?>" onclick="return confirm('Hapus data?')" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">Hapus</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <p class="text-sm text-gray-800 font-semibold pl-2 leading-relaxed"><?= ucfirst($prestasi["det_prestasi"]); ?></p>
                                    </div>
                                    <?php endforeach; ?>
                                </div>

                                <!-- Pagination Prestasi -->
                                <?php if($total_halaman_prestasi > 1): ?>
                                <div class="mt-8 flex justify-center overflow-x-auto pb-4 custom-scrollbar">
                                    <nav class="inline-flex rounded-xl shadow-sm -space-x-px w-max" aria-label="Pagination">
                                        <?php 
                                        $halaman_param = isset($_GET['halaman']) ? '&halaman=' . $_GET['halaman'] : '';
                                        ?>
                                        <a <?php if ($halaman_prestasi > 1) { echo "href='?halaman_prestasi=$previous_prestasi" . $halaman_param . "'"; } ?> class="relative inline-flex items-center px-4 py-2 rounded-l-xl border border-gray-200 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 cursor-pointer">
                                            <span class="sr-only">Previous</span>
                                            <i class="bi bi-chevron-left"></i>
                                        </a>
                                        
                                        <?php for ($i = 1; $i <= $total_halaman_prestasi; $i++) : ?>
                                            <?php if($i == $halaman_prestasi): ?>
                                                <a href="?halaman_prestasi=<?= $i; ?><?= $halaman_param; ?>" class="relative inline-flex items-center px-4 py-2 border border-primary bg-primary text-sm font-bold text-white z-10"><?= $i; ?></a>
                                            <?php else: ?>
                                                <a href="?halaman_prestasi=<?= $i; ?><?= $halaman_param; ?>" class="relative inline-flex items-center px-4 py-2 border border-gray-200 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50"><?= $i; ?></a>
                                            <?php endif; ?>
                                        <?php endfor; ?>
                                        
                                        <a <?php if ($halaman_prestasi < $total_halaman_prestasi) { echo "href='?halaman_prestasi=$next_prestasi" . $halaman_param . "'"; } ?> class="relative inline-flex items-center px-4 py-2 rounded-r-xl border border-gray-200 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 cursor-pointer">
                                            <span class="sr-only">Next</span>
                                            <i class="bi bi-chevron-right"></i>
                                        </a>
                                    </nav>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Accordion Pelanggaran -->
                    <div class="border border-gray-200 rounded-2xl overflow-hidden bg-white">
                        <button onclick="toggleAccordion('pelanggaran-content', 'pelanggaran-icon')" class="w-full flex items-center justify-between px-6 py-4 bg-gray-50 hover:bg-gray-100 transition-colors focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary">
                            <span class="font-bold text-gray-900 font-serif">Ketentuan Pelanggaran</span>
                            <i id="pelanggaran-icon" class="bi bi-chevron-down text-gray-500 transition-transform duration-300 transform rotate-180"></i>
                        </button>
                        
                        <div id="pelanggaran-content" class="accordion-content expanded bg-white border-t border-gray-100">
                            <div class="p-4 sm:p-6 bg-gray-50/30">
                                
                                <?php
                                $batas = 25;
                                $halaman = isset($_GET["halaman"]) ? (int)$_GET["halaman"] : 1;
                                $halaman_awal = ($halaman > 1) ? ($halaman * $batas) - $batas : 0;
                                $previous = $halaman - 1;
                                $next = $halaman + 1;

                                $jumlah_data = count($ktnpelanggaran);
                                $total_halaman = ceil($jumlah_data / $batas);

                                $data_kntplgr = query("SELECT * FROM ket_pelanggaran ORDER BY poin_pelanggaran LIMIT $halaman_awal, $batas");
                                ?>

                                <!-- Desktop Table -->
                                <div class="hidden md:block overflow-x-auto border border-gray-200 rounded-xl bg-white shadow-sm">
                                    <table class="w-full text-left border-collapse">
                                        <thead>
                                            <tr class="bg-gray-50 border-b border-gray-200 text-sm text-gray-600">
                                                <th class="py-4 px-6 font-bold tracking-wider uppercase text-center w-20">No</th>
                                                <th class="py-4 px-6 font-bold tracking-wider uppercase w-48">Jenis</th>
                                                <th class="py-4 px-6 font-bold tracking-wider uppercase">Pelanggaran</th>
                                                <th class="py-4 px-6 font-bold tracking-wider uppercase text-center w-32">Poin</th>
                                                <th class="py-4 px-6 font-bold tracking-wider uppercase text-center w-32" <?= $osis; ?><?= $siswa; ?>>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100">
                                            <?php $n = $halaman_awal + 1; ?>
                                            <?php foreach ($data_kntplgr as $plgr) : ?>
                                                <tr class="hover:bg-gray-50/80 transition-colors">
                                                    <td class="py-4 px-6 text-sm text-gray-500 text-center font-medium"><?= $n++; ?></td>
                                                    <td class="py-4 px-6 text-sm text-gray-900 font-bold"><?= ucwords($plgr["jenis_pelanggaran"]); ?></td>
                                                    <td class="py-4 px-6 text-sm text-gray-800 font-medium"><?= ucfirst($plgr["det_pelanggaran"]); ?></td>
                                                    <td class="py-4 px-6 text-center">
                                                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-red-50 text-red-700 text-xs font-bold ring-1 ring-inset ring-red-600/10">
                                                            -<?= $plgr["poin_pelanggaran"]; ?>
                                                        </span>
                                                    </td>
                                                    <td class="py-4 px-6 text-center relative dropdown-container" <?= $osis; ?><?= $siswa; ?>>
                                                        <button onclick="toggleDropdown('actionMenuPlgr_<?= $plgr["id_pelanggaran"]; ?>')" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-colors focus:outline-none focus:ring-2 focus:ring-primary">
                                                            <i class="bi bi-three-dots-vertical"></i>
                                                        </button>
                                                        <div id="actionMenuPlgr_<?= $plgr["id_pelanggaran"]; ?>" class="hidden absolute right-12 top-8 mt-1 w-32 bg-white rounded-xl shadow-[0_4px_20px_rgba(0,0,0,0.1)] border border-gray-100 py-1 z-50 text-left">
                                                            <a href="./ubah/ubah_plgr.php?id=<?= $plgr["id_pelanggaran"]; ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary transition-colors">Ubah</a>
                                                            <a href="./hapus/hapus_plgr.php?id=<?= $plgr["id_pelanggaran"]; ?>" onclick="return confirm('Hapus data?')" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">Hapus</a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Mobile Cards -->
                                <div class="md:hidden space-y-3">
                                    <?php $n = $halaman_awal + 1; ?>
                                    <?php foreach ($data_kntplgr as $plgr) : ?>
                                    <div class="bg-white border border-gray-200 p-4 rounded-xl shadow-sm flex flex-col gap-3 relative overflow-hidden">
                                        <div class="absolute left-0 top-0 bottom-0 w-1 bg-red-500"></div>
                                        <div class="flex justify-between items-start pl-2">
                                            <div class="flex items-center gap-2">
                                                <span class="text-xs font-bold text-gray-400">#<?= $n++; ?></span>
                                                <span class="text-xs font-bold text-gray-600 bg-gray-100 px-2 py-0.5 rounded"><?= ucwords($plgr["jenis_pelanggaran"]); ?></span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-md bg-red-50 text-red-700 text-xs font-bold ring-1 ring-inset ring-red-600/10">-<?= $plgr["poin_pelanggaran"]; ?> Poin</span>
                                                <div class="relative dropdown-container" <?= $osis; ?><?= $siswa; ?>>
                                                    <button onclick="toggleDropdown('actionMenuPlgrMob_<?= $plgr["id_pelanggaran"]; ?>')" class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-colors focus:outline-none">
                                                        <i class="bi bi-three-dots-vertical"></i>
                                                    </button>
                                                    <div id="actionMenuPlgrMob_<?= $plgr["id_pelanggaran"]; ?>" class="hidden absolute right-0 top-8 mt-1 w-32 bg-white rounded-xl shadow-[0_4px_20px_rgba(0,0,0,0.1)] border border-gray-100 py-1 z-50 text-left">
                                                        <a href="./ubah/ubah_plgr.php?id=<?= $plgr["id_pelanggaran"]; ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary transition-colors">Ubah</a>
                                                        <a href="./hapus/hapus_plgr.php?id=<?= $plgr["id_pelanggaran"]; ?>" onclick="return confirm('Hapus data?')" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">Hapus</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <p class="text-sm text-gray-800 font-semibold pl-2 leading-relaxed"><?= ucfirst($plgr["det_pelanggaran"]); ?></p>
                                    </div>
                                    <?php endforeach; ?>
                                </div>

                                <!-- Pagination Pelanggaran -->
                                <?php if($total_halaman > 1): ?>
                                <div class="mt-8 flex justify-center overflow-x-auto pb-4 custom-scrollbar">
                                    <nav class="inline-flex rounded-xl shadow-sm -space-x-px w-max" aria-label="Pagination">
                                        <a <?php if ($halaman > 1) { echo "href='?halaman=$previous'"; } ?> class="relative inline-flex items-center px-4 py-2 rounded-l-xl border border-gray-200 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 cursor-pointer">
                                            <span class="sr-only">Previous</span>
                                            <i class="bi bi-chevron-left"></i>
                                        </a>
                                        
                                        <?php for ($i = 1; $i <= $total_halaman; $i++) : ?>
                                            <?php if($i == $halaman): ?>
                                                <a href="?halaman=<?= $i; ?>" class="relative inline-flex items-center px-4 py-2 border border-primary bg-primary text-sm font-bold text-white z-10"><?= $i; ?></a>
                                            <?php else: ?>
                                                <a href="?halaman=<?= $i; ?>" class="relative inline-flex items-center px-4 py-2 border border-gray-200 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50"><?= $i; ?></a>
                                            <?php endif; ?>
                                        <?php endfor; ?>
                                        
                                        <a <?php if ($halaman < $total_halaman) { echo "href='?halaman=$next'"; } ?> class="relative inline-flex items-center px-4 py-2 rounded-r-xl border border-gray-200 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 cursor-pointer">
                                            <span class="sr-only">Next</span>
                                            <i class="bi bi-chevron-right"></i>
                                        </a>
                                    </nav>
                                </div>
                                <?php endif; ?>
                                
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-100 mt-auto pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-12 mb-16">
                <div class="md:col-span-5">
                    <div class="flex items-center gap-3 mb-6">
                        <img src="../img/logosmk12.png" alt="Logo" class="w-12 h-12 object-contain">
                        <h5 class="font-serif font-bold text-xl text-gray-900">OSIS SMKN 12 JAKARTA</h5>
                    </div>
                    <p class="text-gray-500 leading-relaxed max-w-sm">
                        Menjaga ketertiban dan kedisiplinan demi mewujudkan lingkungan belajar yang nyaman dan kondusif bagi seluruh siswa.
                    </p>
                </div>
                
                <div class="md:col-span-3">
                    <h6 class="font-bold text-gray-900 mb-6 font-serif tracking-wide">Sosial Media</h6>
                    <ul class="space-y-4">
                        <li>
                            <a href="#" class="flex items-center gap-3 text-gray-500 hover:text-blue-600 transition-colors font-medium">
                                <i class="bi bi-meta text-xl"></i> Meta
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center gap-3 text-gray-500 hover:text-pink-600 transition-colors font-medium">
                                <i class="bi bi-instagram text-xl"></i> Instagram
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center gap-3 text-gray-500 hover:text-red-600 transition-colors font-medium">
                                <i class="bi bi-youtube text-xl"></i> Youtube
                            </a>
                        </li>
                    </ul>
                </div>
                
                <div class="md:col-span-4">
                    <h6 class="font-bold text-gray-900 mb-6 font-serif tracking-wide">Tautan Cepat</h6>
                    <ul class="space-y-4">
                        <li><a href="#" class="text-gray-500 hover:text-primary transition-colors font-medium">Tentang Kami</a></li>
                        <li><a href="#" class="text-gray-500 hover:text-primary transition-colors font-medium">Pertanyaan Umum (FAQs)</a></li>
                        <li><a href="./ktnpelanggaran.php" class="text-gray-500 hover:text-primary transition-colors font-medium">Ketentuan Pelanggaran</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="pt-8 border-t border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-gray-400 text-sm font-medium">&copy; Copyright 2022, RPL A0204. All rights reserved.</p>
                <p class="text-gray-400 text-sm font-medium">updated 2026, RPL R2809.</p>
            </div>
        </div>
    </footer>

    <!-- Modal Tambah Prestasi -->
    <div id="tambah_prestasi" class="hidden fixed inset-0 z-[100]" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity" onclick="closeModal('tambah_prestasi')"></div>
        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-gray-100">
                    <div class="bg-white px-6 pb-6 pt-8">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-4">
                            <h3 class="text-xl font-serif font-bold text-gray-900" id="modal-title">Tambah Prestasi</h3>
                            <button type="button" onclick="closeModal('tambah_prestasi')" class="text-gray-400 hover:text-gray-500 focus:outline-none">
                                <i class="bi bi-x-lg text-xl"></i>
                            </button>
                        </div>
                        <div class="mt-4">
                            <form action="" method="post" id="form_tambah_prestasi" class="space-y-4">
                                <div>
                                    <label for="det_prestasi" class="block text-sm font-semibold text-gray-700 mb-1.5">Detail Prestasi</label>
                                    <input type="text" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-2.5 border outline-none transition-all" id="det_prestasi" name="det_prestasi" required placeholder="Juara 17-an..." autocomplete="off">
                                </div>
                                
                                <div>
                                    <label for="poin_prestasi" class="block text-sm font-semibold text-gray-700 mb-1.5">Poin Prestasi</label>
                                    <input type="number" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-2.5 border outline-none transition-all" id="poin_prestasi" name="poin" required placeholder="1 / 2 / ..." autocomplete="off">
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="bg-gray-50/80 px-6 py-4 sm:flex sm:flex-row-reverse">
                        <button type="submit" form="form_tambah_prestasi" name="tambah_prestasi" class="inline-flex w-full justify-center rounded-xl bg-primary px-6 py-3 text-sm font-bold text-white shadow-sm hover:bg-secondary sm:ml-3 sm:w-auto transition-colors">Tambah</button>
                        <button type="button" onclick="closeModal('tambah_prestasi')" class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-6 py-3 text-sm font-bold text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">Batal</button>
                    </div>
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
                </div>
            </div>
        </div>
    </div>

<<<<<<< HEAD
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
=======
    <!-- Modal Tambah Pelanggaran -->
    <div id="tambah_plgr" class="hidden fixed inset-0 z-[100]" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity" onclick="closeModal('tambah_plgr')"></div>
        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-gray-100">
                    <div class="bg-white px-6 pb-6 pt-8">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-4">
                            <h3 class="text-xl font-serif font-bold text-gray-900" id="modal-title">Tambah Pelanggaran</h3>
                            <button type="button" onclick="closeModal('tambah_plgr')" class="text-gray-400 hover:text-gray-500 focus:outline-none">
                                <i class="bi bi-x-lg text-xl"></i>
                            </button>
                        </div>
                        <div class="mt-4">
                            <form action="" method="post" id="form_tambah_plgr" class="space-y-4">
                                <div>
                                    <label for="jenis_plgr" class="block text-sm font-semibold text-gray-700 mb-1.5">Jenis Pelanggaran</label>
                                    <input type="text" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-2.5 border outline-none transition-all" id="jenis_plgr" placeholder="kedisiplinan, kerapian..." name="jenis_plgr" required autocomplete="off" autofocus>
                                </div>
                                
                                <div>
                                    <label for="det_plgr" class="block text-sm font-semibold text-gray-700 mb-1.5">Detail Pelanggaran</label>
                                    <input type="text" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-2.5 border outline-none transition-all" id="det_plgr" name="det_plgr" required placeholder="datang terlambat..." autocomplete="off">
                                </div>
                                
                                <div>
                                    <label for="poin_plgr" class="block text-sm font-semibold text-gray-700 mb-1.5">Poin Pelanggaran</label>
                                    <input type="number" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-2.5 border outline-none transition-all" id="poin_plgr" name="poin" required placeholder="1 / 2 / ..." autocomplete="off">
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="bg-gray-50/80 px-6 py-4 sm:flex sm:flex-row-reverse">
                        <button type="submit" form="form_tambah_plgr" name="tambah_plgr" class="inline-flex w-full justify-center rounded-xl bg-red-600 px-6 py-3 text-sm font-bold text-white shadow-sm hover:bg-red-700 sm:ml-3 sm:w-auto transition-colors">Tambah</button>
                        <button type="button" onclick="closeModal('tambah_plgr')" class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-6 py-3 text-sm font-bold text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">Batal</button>
                    </div>
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Upload Excel Pelanggaran -->
<<<<<<< HEAD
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
=======
    <div id="upload_excel" class="hidden fixed inset-0 z-[100]" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity" onclick="closeModal('upload_excel')"></div>
        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-gray-100">
                    <div class="bg-white px-6 pb-6 pt-8">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-4">
                            <h3 class="text-xl font-serif font-bold text-gray-900">Upload Ketentuan Pelanggaran (Excel)</h3>
                            <button type="button" onclick="closeModal('upload_excel')" class="text-gray-400 hover:text-gray-500 focus:outline-none">
                                <i class="bi bi-x-lg text-xl"></i>
                            </button>
                        </div>
                        <div class="mt-4">
                            <div class="mb-4 p-4 rounded-xl bg-emerald-50 border border-emerald-100 text-sm text-emerald-800 leading-relaxed">
                                <div class="flex justify-between items-start mb-2">
                                    <strong>Format Kolom Excel (.xlsx):</strong>
                                    <a href="download_template.php?type=pelanggaran" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 text-white text-xs font-bold rounded-lg hover:bg-emerald-700 transition-colors shadow-sm">
                                        <i class="bi bi-download"></i> Download Template
                                    </a>
                                </div>
                                Baris pertama adalah header/judul kolom (akan otomatis diabaikan sistem).<br><br>
                                <ul class="list-disc list-inside">
                                    <li><strong>Kolom 1:</strong> Jenis Pelanggaran (misal: "ringan", "sedang", "berat")</li>
                                    <li><strong>Kolom 2:</strong> Detail Pelanggaran (Teks deskripsi)</li>
                                    <li><strong>Kolom 3:</strong> Poin (Angka)</li>
                                </ul>
                            </div>
                            <form action="./import_plgr.php" method="post" enctype="multipart/form-data" id="form_upload_excel" class="space-y-4">
                                <div>
                                    <label for="file_excel" class="block text-sm font-semibold text-gray-700 mb-1.5">Pilih File (.xlsx)</label>
                                    <input type="file" class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-emerald-100 file:text-emerald-700 hover:file:bg-emerald-200 cursor-pointer border border-gray-200 rounded-xl transition-colors" id="file_excel" name="file_excel" accept=".xlsx" required>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="bg-gray-50/80 px-6 py-4 sm:flex sm:flex-row-reverse">
                        <button type="submit" form="form_upload_excel" name="upload" class="inline-flex w-full justify-center rounded-xl bg-emerald-600 px-6 py-3 text-sm font-bold text-white shadow-sm hover:bg-emerald-700 sm:ml-3 sm:w-auto transition-colors">Upload & Import</button>
                        <button type="button" onclick="closeModal('upload_excel')" class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-6 py-3 text-sm font-bold text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">Batal</button>
                    </div>
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
                </div>
            </div>
        </div>
    </div>

<<<<<<< HEAD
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
=======
    <script>
        // Dropdown functions
        function toggleDropdown(id) {
            const dropdown = document.getElementById(id);
            // close other dropdowns
            document.querySelectorAll('[id^="actionMenuPrestasi_"], [id^="actionMenuPlgr_"], #userMenu, #mobileMenu').forEach(el => {
                if(el.id !== id && !el.classList.contains('hidden')) {
                    el.classList.add('hidden');
                }
            });
            dropdown.classList.toggle('hidden');
        }

        window.addEventListener('click', function(e) {
            // Close dropdowns if clicked outside
            if (!e.target.closest('.relative') && !e.target.closest('.dropdown-container') && !e.target.closest('#userMenuContainer')) {
                document.querySelectorAll('[id^="actionMenuPrestasi_"], [id^="actionMenuPlgr_"], #userMenu').forEach(el => {
                    if(!el.classList.contains('hidden')) el.classList.add('hidden');
                });
            }
        });

        // Modal functions
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            document.querySelectorAll('[id^="actionMenu"], #userMenu, #mobileMenu').forEach(el => el.classList.add('hidden'));
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
            document.body.style.overflow = '';
        }
        
        // Accordion functionality
        function toggleAccordion(contentId, iconId) {
            const content = document.getElementById(contentId);
            const icon = document.getElementById(iconId);
            
            content.classList.toggle('expanded');
            if (content.classList.contains('expanded')) {
                icon.classList.add('rotate-180');
            } else {
                icon.classList.remove('rotate-180');
            }
        }
    </script>
</body>
</html>
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
