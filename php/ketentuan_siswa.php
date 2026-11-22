<?php
session_start();

if (!isset($_SESSION["login"])) {
    header('Location: ./login.php');
    exit;
}

if (!isset($_SESSION["siswa"])) {
    header("Location: ./../index.php"); 
    exit;
}

$link = "./halaman_siswa.php";
<<<<<<< HEAD
include('./functions.php');

$user_name = get_logged_in_user_name();

$ktnpelanggaran = query("SELECT * FROM ket_pelanggaran");
$ktnprestasi = query("SELECT * FROM ket_prestasi");

// Pagination Pelanggaran
$batas = 25;
$halaman = isset($_GET["halaman"]) ? (int)$_GET["halaman"] : 1;
$halaman_awal = ($halaman > 1) ? ($halaman * $batas) - $batas : 0;
$previous = $halaman - 1;
$next = $halaman + 1;
$jumlah_data = count($ktnpelanggaran);
$total_halaman = ceil($jumlah_data / $batas);
$data_kntplgr = query("SELECT * FROM ket_pelanggaran ORDER BY poin_pelanggaran LIMIT $halaman_awal, $batas");

// Pagination Prestasi
$batas_prestasi = 25;
$halaman_prestasi = isset($_GET["halaman_prestasi"]) ? (int)$_GET["halaman_prestasi"] : 1;
$halaman_awal_prestasi = ($halaman_prestasi > 1) ? ($halaman_prestasi * $batas_prestasi) - $batas_prestasi : 0;
$previous_prestasi = $halaman_prestasi - 1;
$next_prestasi = $halaman_prestasi + 1;
$jumlah_data_prestasi = count($ktnprestasi);
$total_halaman_prestasi = ceil($jumlah_data_prestasi / $batas_prestasi);
$data_ktnprestasi = query("SELECT * FROM ket_prestasi ORDER BY poin_prestasi DESC LIMIT $halaman_awal_prestasi, $batas_prestasi");

// Default tab aktif
$active_tab = isset($_GET["halaman_prestasi"]) ? 'prestasi' : 'pelanggaran';
?>
<!DOCTYPE html>
<html lang="id" class="h-full">
=======

include('./functions.php');

$ktnpelanggaran = query("SELECT * FROM ket_pelanggaran");
$ktnprestasi = query("SELECT * FROM ket_prestasi");
?>

<!DOCTYPE html>
<html lang="id">
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<<<<<<< HEAD
    <title>Ketentuan Poin & Tata Tertib | SMKN 12 Jakarta</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" type="image/png" href="../img/logosmk12.png">

    <!-- Tailwind CSS CDN -->
=======
    <title>Ketentuan | SMKN 12 JAKARTA</title>
    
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
                        tertiary: '#EFBE9D',
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
                    }
                }
            }
        }
    </script>
<<<<<<< HEAD
</head>
<body class="bg-slate-50 text-slate-900 font-sans antialiased min-h-full flex flex-col justify-between selection:bg-blue-600 selection:text-white">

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
                <a href="./halaman_siswa.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
                    Portal Siswa
                </a>
                <a href="./riwayat_pelanggaran.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
                    Riwayat Pelanggaran
                </a>
                <a href="./ketentuan_siswa.php" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-900 text-white transition-colors">
                    Ketentuan Tata Tertib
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
                            <span class="inline-block mt-0.5 px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 text-[10px] font-bold border border-blue-200/60">Siswa</span>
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
                <span class="text-slate-500 text-[11px] font-mono mt-0.5">Siswa</span>
            </div>
            <a href="./halaman_siswa.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Portal Siswa</a>
            <a href="./riwayat_pelanggaran.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Riwayat Pelanggaran</a>
            <a href="./ketentuan_siswa.php" class="block px-3 py-2 rounded-lg text-xs font-bold bg-slate-900 text-white">Ketentuan Tata Tertib</a>
            <div class="border-t border-slate-100 pt-2">
                <a href="./logout.php" class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-bold text-red-600 hover:bg-red-50">
                    <i class="bi bi-box-arrow-right"></i> Keluar
                </a>
            </div>
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="flex-grow max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        
        <!-- Header Halaman & Judul -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200/50 mb-2">
                        <i class="bi bi-journal-bookmark-fill"></i> Buku Pedoman Tata Tertib
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Ketentuan Poin & Tata Tertib
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-2xl leading-relaxed">
                        Daftar resmi bobot poin pengurangan atas pelanggaran tata tertib serta poin penambahan atas apresiasi prestasi siswa SMKN 12 Jakarta.
                    </p>
                </div>

                <!-- Live Search -->
                <div class="w-full md:w-72 shrink-0">
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="bi bi-search text-xs"></i>
                        </span>
                        <input type="text" id="liveSearch" onkeyup="filterKetentuan()" placeholder="Cari aturan atau kata kunci..." 
                               class="w-full pl-9 pr-4 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:bg-white focus:ring-2 focus:ring-blue-600/20 transition-all font-medium">
                    </div>
                </div>
            </div>

            <!-- Segmented Tab Switcher (Pelanggaran vs Prestasi) -->
            <div class="mt-6 pt-5 border-t border-slate-100 flex flex-wrap gap-2" role="tablist">
                <button type="button" id="tab-btn-pelanggaran" onclick="switchTab('pelanggaran')" role="tab"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer <?= $active_tab === 'pelanggaran' ? 'bg-slate-900 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/80'; ?>">
                    <i class="bi bi-exclamation-triangle-fill <?= $active_tab === 'pelanggaran' ? 'text-amber-400' : 'text-slate-400'; ?>"></i>
                    <span>Ketentuan Pelanggaran</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] <?= $active_tab === 'pelanggaran' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700'; ?>">
                        <?= $jumlah_data; ?>
                    </span>
                </button>

                <button type="button" id="tab-btn-prestasi" onclick="switchTab('prestasi')" role="tab"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer <?= $active_tab === 'prestasi' ? 'bg-slate-900 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/80'; ?>">
                    <i class="bi bi-trophy-fill <?= $active_tab === 'prestasi' ? 'text-blue-400' : 'text-slate-400'; ?>"></i>
                    <span>Ketentuan Prestasi</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] <?= $active_tab === 'prestasi' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700'; ?>">
                        <?= $jumlah_data_prestasi; ?>
                    </span>
                </button>
            </div>
        </div>

        <!-- TAB 1: KETENTUAN PELANGGARAN -->
        <section id="panel-pelanggaran" class="<?= $active_tab === 'pelanggaran' ? '' : 'hidden'; ?> space-y-4">
            
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                <!-- Tabel Desktop Pelanggaran -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="table-pelanggaran">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold text-slate-600 uppercase tracking-wider">
                                <th class="py-3.5 px-6 text-center w-16">No</th>
                                <th class="py-3.5 px-6 w-48">Kategori</th>
                                <th class="py-3.5 px-6">Rincian Pelanggaran</th>
                                <th class="py-3.5 px-6 text-center w-36">Bobot Poin</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            <?php $n = $halaman_awal + 1; ?>
                            <?php foreach ($data_kntplgr as $plgr) : ?>
                                <tr class="hover:bg-slate-50/70 transition-colors rule-row" data-search="<?= strtolower(htmlspecialchars($plgr["jenis_pelanggaran"] . ' ' . $plgr["det_pelanggaran"])); ?>">
                                    <td class="py-3.5 px-6 text-center font-mono text-slate-400"><?= $n++; ?></td>
                                    <td class="py-3.5 px-6 font-bold text-slate-900">
                                        <span class="inline-block bg-slate-100 text-slate-700 px-2.5 py-1 rounded-md text-[11px]">
                                            <?= htmlspecialchars(ucwords($plgr["jenis_pelanggaran"])); ?>
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-6 font-medium text-slate-800 leading-relaxed">
                                        <?= htmlspecialchars(ucfirst($plgr["det_pelanggaran"])); ?>
                                    </td>
                                    <td class="py-3.5 px-6 text-center">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-mono font-extrabold bg-red-50 text-red-700 border border-red-200/60">
                                            -<?= intval($plgr["poin_pelanggaran"]); ?> Poin
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Kartu Mobile Pelanggaran -->
                <div class="md:hidden divide-y divide-slate-100" id="cards-pelanggaran">
                    <?php $n = $halaman_awal + 1; ?>
                    <?php foreach ($data_kntplgr as $plgr) : ?>
                        <div class="p-4 space-y-2 rule-card" data-search="<?= strtolower(htmlspecialchars($plgr["jenis_pelanggaran"] . ' ' . $plgr["det_pelanggaran"])); ?>">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="text-[11px] font-mono text-slate-400">#<?= $n++; ?></span>
                                    <span class="text-[10px] font-bold bg-slate-100 text-slate-700 px-2 py-0.5 rounded">
                                        <?= htmlspecialchars(ucwords($plgr["jenis_pelanggaran"])); ?>
                                    </span>
                                </div>
                                <span class="text-xs font-mono font-extrabold bg-red-50 text-red-700 border border-red-200/60 px-2.5 py-0.5 rounded-full">
                                    -<?= intval($plgr["poin_pelanggaran"]); ?> Poin
                                </span>
                            </div>
                            <p class="text-xs font-medium text-slate-800 leading-relaxed">
                                <?= htmlspecialchars(ucfirst($plgr["det_pelanggaran"])); ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- State Pencarian Kosong -->
                <div id="empty-search-pelanggaran" class="hidden text-center py-12 px-4">
                    <i class="bi bi-search text-2xl text-slate-300 mb-2 block"></i>
                    <p class="text-xs font-bold text-slate-700">Tidak ada pelanggaran yang cocok</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Coba gunakan kata kunci lain.</p>
                </div>

                <!-- Pagination Pelanggaran -->
                <?php if ($total_halaman > 1) : ?>
                    <div id="pagination-pelanggaran" class="p-4 border-t border-slate-100 flex items-center justify-between gap-2 flex-wrap text-xs">
                        <span class="text-slate-500 text-[11px]">
                            Halaman <strong class="text-slate-800"><?= $halaman; ?></strong> dari <strong class="text-slate-800"><?= $total_halaman; ?></strong>
                        </span>

                        <div class="inline-flex rounded-lg shadow-sm gap-1" aria-label="Pagination">
                            <a <?php if ($halaman > 1) { echo "href='?halaman=$previous'"; } ?> 
                               class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white font-medium text-slate-600 hover:bg-slate-50 transition-colors <?= $halaman <= 1 ? 'opacity-40 pointer-events-none' : ''; ?>">
                                <i class="bi bi-chevron-left text-[10px]"></i>
                            </a>

                            <?php for ($i = 1; $i <= $total_halaman; $i++) : ?>
                                <a href="?halaman=<?= $i; ?>" 
                                   class="px-3 py-1.5 rounded-lg text-xs font-bold transition-colors <?= $i == $halaman ? 'bg-slate-900 text-white' : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50'; ?>">
                                    <?= $i; ?>
                                </a>
                            <?php endfor; ?>

                            <a <?php if ($halaman < $total_halaman) { echo "href='?halaman=$next'"; } ?> 
                               class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white font-medium text-slate-600 hover:bg-slate-50 transition-colors <?= $halaman >= $total_halaman ? 'opacity-40 pointer-events-none' : ''; ?>">
                                <i class="bi bi-chevron-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- TAB 2: KETENTUAN PRESTASI -->
        <section id="panel-prestasi" class="<?= $active_tab === 'prestasi' ? '' : 'hidden'; ?> space-y-4">
            
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                <!-- Tabel Desktop Prestasi -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="table-prestasi">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold text-slate-600 uppercase tracking-wider">
                                <th class="py-3.5 px-6 text-center w-16">No</th>
                                <th class="py-3.5 px-6">Kategori & Rincian Prestasi</th>
                                <th class="py-3.5 px-6 text-center w-36">Tambahan Poin</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            <?php $n = $halaman_awal_prestasi + 1; ?>
                            <?php foreach ($data_ktnprestasi as $prestasi) : ?>
                                <tr class="hover:bg-slate-50/70 transition-colors rule-row" data-search="<?= strtolower(htmlspecialchars($prestasi["det_prestasi"])); ?>">
                                    <td class="py-3.5 px-6 text-center font-mono text-slate-400"><?= $n++; ?></td>
                                    <td class="py-3.5 px-6 font-semibold text-slate-900 leading-relaxed">
                                        <?= htmlspecialchars(ucfirst($prestasi["det_prestasi"])); ?>
                                    </td>
                                    <td class="py-3.5 px-6 text-center">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-mono font-extrabold bg-blue-50 text-blue-700 border border-blue-200/60">
                                            +<?= intval($prestasi["poin_prestasi"]); ?> Poin
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Kartu Mobile Prestasi -->
                <div class="md:hidden divide-y divide-slate-100" id="cards-prestasi">
                    <?php $n = $halaman_awal_prestasi + 1; ?>
                    <?php foreach ($data_ktnprestasi as $prestasi) : ?>
                        <div class="p-4 space-y-2 rule-card" data-search="<?= strtolower(htmlspecialchars($prestasi["det_prestasi"])); ?>">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-mono text-slate-400">#<?= $n++; ?></span>
                                <span class="text-xs font-mono font-extrabold bg-blue-50 text-blue-700 border border-blue-200/60 px-2.5 py-0.5 rounded-full">
                                    +<?= intval($prestasi["poin_prestasi"]); ?> Poin
                                </span>
                            </div>
                            <p class="text-xs font-semibold text-slate-800 leading-relaxed">
                                <?= htmlspecialchars(ucfirst($prestasi["det_prestasi"])); ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- State Pencarian Kosong -->
                <div id="empty-search-prestasi" class="hidden text-center py-12 px-4">
                    <i class="bi bi-search text-2xl text-slate-300 mb-2 block"></i>
                    <p class="text-xs font-bold text-slate-700">Tidak ada prestasi yang cocok</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Coba gunakan kata kunci lain.</p>
                </div>

                <!-- Pagination Prestasi -->
                <?php if ($total_halaman_prestasi > 1) : ?>
                    <div id="pagination-prestasi" class="p-4 border-t border-slate-100 flex items-center justify-between gap-2 flex-wrap text-xs">
                        <span class="text-slate-500 text-[11px]">
                            Halaman <strong class="text-slate-800"><?= $halaman_prestasi; ?></strong> dari <strong class="text-slate-800"><?= $total_halaman_prestasi; ?></strong>
                        </span>

                        <div class="inline-flex rounded-lg shadow-sm gap-1" aria-label="Pagination">
                            <a <?php if ($halaman_prestasi > 1) { echo "href='?halaman_prestasi=$previous_prestasi'"; } ?> 
                               class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white font-medium text-slate-600 hover:bg-slate-50 transition-colors <?= $halaman_prestasi <= 1 ? 'opacity-40 pointer-events-none' : ''; ?>">
                                <i class="bi bi-chevron-left text-[10px]"></i>
                            </a>

                            <?php for ($i = 1; $i <= $total_halaman_prestasi; $i++) : ?>
                                <a href="?halaman_prestasi=<?= $i; ?>" 
                                   class="px-3 py-1.5 rounded-lg text-xs font-bold transition-colors <?= $i == $halaman_prestasi ? 'bg-slate-900 text-white' : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50'; ?>">
                                    <?= $i; ?>
                                </a>
                            <?php endfor; ?>

                            <a <?php if ($halaman_prestasi < $total_halaman_prestasi) { echo "href='?halaman_prestasi=$next_prestasi'"; } ?> 
                               class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white font-medium text-slate-600 hover:bg-slate-50 transition-colors <?= $halaman_prestasi >= $total_halaman_prestasi ? 'opacity-40 pointer-events-none' : ''; ?>">
                                <i class="bi bi-chevron-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>

    </main>

    <!-- Footer Selaras -->
    <footer class="w-full bg-white border-t border-slate-200/80 py-4 mt-auto">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500 text-center sm:text-left">
            <span class="font-medium text-slate-700">&copy; Copyright 2022, RPL A0204. All rights reserved.</span>
            <span class="text-slate-400">updated 2026, RPL R2809.</span>
        </div>
    </footer>

    <!-- Script Tab & Pencarian Real-time -->
    <script>
        let currentTab = '<?= $active_tab; ?>';

        function switchTab(tab) {
            currentTab = tab;
            const panelPlgr = document.getElementById('panel-pelanggaran');
            const panelPrst = document.getElementById('panel-prestasi');
            const btnPlgr = document.getElementById('tab-btn-pelanggaran');
            const btnPrst = document.getElementById('tab-btn-prestasi');

            if (tab === 'pelanggaran') {
                panelPlgr.classList.remove('hidden');
                panelPrst.classList.add('hidden');
                btnPlgr.className = "inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer bg-slate-900 text-white shadow-sm";
                btnPrst.className = "inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer bg-slate-100 text-slate-600 hover:bg-slate-200/80";
                btnPlgr.querySelector('i').className = "bi bi-exclamation-triangle-fill text-amber-400";
                btnPrst.querySelector('i').className = "bi bi-trophy-fill text-slate-400";
            } else {
                panelPrst.classList.remove('hidden');
                panelPlgr.classList.add('hidden');
                btnPrst.className = "inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer bg-slate-900 text-white shadow-sm";
                btnPlgr.className = "inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer bg-slate-100 text-slate-600 hover:bg-slate-200/80";
                btnPrst.querySelector('i').className = "bi bi-trophy-fill text-blue-400";
                btnPlgr.querySelector('i').className = "bi bi-exclamation-triangle-fill text-slate-400";
            }

            // Jalankan filter jika ada teks di input
            filterKetentuan();
        }

        // Live Search Realtime
        function filterKetentuan() {
            const query = document.getElementById('liveSearch').value.toLowerCase().trim();
            const activePanel = document.getElementById('panel-' + currentTab);
            const rows = activePanel.querySelectorAll('.rule-row');
            const cards = activePanel.querySelectorAll('.rule-card');
            const pagination = document.getElementById('pagination-' + currentTab);
            const emptyState = document.getElementById('empty-search-' + currentTab);

            let visibleCount = 0;

            rows.forEach(row => {
                const text = row.getAttribute('data-search') || '';
                if (text.includes(query)) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            cards.forEach(card => {
                const text = card.getAttribute('data-search') || '';
                if (text.includes(query)) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });

            // Tampilkan atau sembunyikan pagination & state kosong
            if (query.length > 0) {
                if (pagination) pagination.style.display = 'none';
                if (emptyState) emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
            } else {
                if (pagination) pagination.style.display = '';
                if (emptyState) emptyState.style.display = 'none';
            }
        }
        function toggleDropdown(id = 'userMenu') {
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
            max-height: 15000px;
            opacity: 1;
        }
    </style>
</head>
<body class="bg-[#fcfcfd] text-gray-800 font-sans antialiased selection:bg-primary selection:text-white flex flex-col min-h-screen">

    <!-- Top Navbar -->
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
                
                <!-- Action -->
                <div class="flex items-center">
                    <a href="<?= $link; ?>" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gray-50 text-gray-700 hover:bg-gray-100 font-bold transition-colors shadow-sm">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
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
                            <h2 class="font-serif text-3xl font-bold text-gray-900 mb-2">Ketentuan Sekolah</h2>
                            <p class="text-gray-500">Daftar ketentuan prestasi dan pelanggaran tata tertib sekolah.</p>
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
                                            <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 text-xs font-bold ring-1 ring-inset ring-blue-600/20">+<?= $prestasi["poin_prestasi"]; ?> Poin</span>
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
                                            <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-md bg-red-50 text-red-700 text-xs font-bold ring-1 ring-inset ring-red-600/10">-<?= $plgr["poin_pelanggaran"]; ?> Poin</span>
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
                        <li><a href="./ketentuan_siswa.php" class="text-gray-500 hover:text-primary transition-colors font-medium">Ketentuan Pelanggaran</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="pt-8 border-t border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-gray-400 text-sm font-medium">&copy; Copyright 2022, RPL A0204. All rights reserved.</p>
                <p class="text-gray-400 text-sm font-medium">updated 2026, RPL R2809.</p>
            </div>
        </div>
    </footer>

    <script>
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
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
    </script>
</body>
</html>
