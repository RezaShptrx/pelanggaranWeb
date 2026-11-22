<?php
session_start();

if (!isset($_SESSION["login"])) {
    header('Location: ./login.php');
    exit;
}

if (isset($_SESSION["guru"])) {
    $guru = "hidden";
} else {
    $guru = "";
}

if (isset($_SESSION["osis"])) {
    header("Location: ./siswa.php");
<<<<<<< HEAD
    exit;
=======
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
}

if (isset($_SESSION["siswa"])) {
    $hide_siswa = "hidden";
    $link = "./data_siswa.php?id=" . $_SESSION["id_siswa"];
    $username = $_SESSION["nis"];
} else {
    $hide_siswa = "";
    $link = "./../index.php";
}

if (isset($_SESSION["admin"])) {
    $admin = "hidden";
} else {
    $admin = "";
}

include('./functions.php');
<<<<<<< HEAD

$id = isset($_SESSION["id_siswa"]) ? intval($_SESSION["id_siswa"]) : 0;
if ($id <= 0) {
=======
$id = $_SESSION["id_siswa"];

if (!$id) {
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
    header("Location: ./../index.php");
    exit;
}

<<<<<<< HEAD
$siswa_q = query("SELECT `id_kelas`, `id_jurusan`, `nis`, `nama_siswa`, `email`, `jmlh_poin`, `role`,`foto` FROM siswa WHERE id_siswa = $id");
if (empty($siswa_q)) {
    header("Location: ./../index.php");
    exit;
}
$siswa = $siswa_q[0];

// Pagination
$jumlahDataPerHalaman = 8;
$jumlahData = count(query("SELECT id_pelanggaran_siswa FROM pelanggaran_siswa WHERE id_pelanggar = $id"));
$jumlahHalaman = ceil($jumlahData / $jumlahDataPerHalaman);
if ($jumlahHalaman < 1) $jumlahHalaman = 1;
$halamanAktif = (isset($_GET["halaman"])) ? (int)$_GET["halaman"] : 1;
if ($halamanAktif < 1) $halamanAktif = 1;
=======
$siswa = query("SELECT `id_kelas`, `id_jurusan`, `nis`, `nama_siswa`, `email`, `jmlh_poin`, `role`,`foto` FROM siswa WHERE id_siswa = $id")[0];

// Pagination
$jumlahDataPerHalaman = 6;
$jumlahData = count(query("SELECT * FROM pelanggaran_siswa WHERE id_pelanggar = $id"));
$jumlahHalaman = ceil($jumlahData / $jumlahDataPerHalaman);
$halamanAktif = (isset($_GET["halaman"])) ? (int)$_GET["halaman"] : 1;
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
$awalData = ($jumlahDataPerHalaman * $halamanAktif) - $jumlahDataPerHalaman;

$semua_pelanggaran_siswa = query("SELECT * FROM pelanggaran_siswa WHERE id_pelanggar = $id ORDER BY waktu_pelanggaran DESC LIMIT $awalData, $jumlahDataPerHalaman");
?>
<<<<<<< HEAD
<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
=======

<!DOCTYPE html>
<html lang="id">
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<<<<<<< HEAD
    <title>Riwayat Pelanggaran — <?= htmlspecialchars($siswa["nama_siswa"]); ?></title>
=======
    <title>Riwayat Pelanggaran | <?= $siswa["nama_siswa"]; ?></title>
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
<body class="min-h-full flex flex-col font-sans text-slate-800 bg-slate-50 antialiased selection:bg-blue-600 selection:text-white">

    <!-- Header Navigasi -->
    <header class="w-full bg-white/95 backdrop-blur border-b border-slate-200/80 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="./halaman_siswa.php" class="flex items-center gap-3 group">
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
                <a href="./riwayat_pelanggaran.php" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-900 text-white transition-colors">
                    Riwayat Pelanggaran
                </a>
                <a href="./ketentuan_siswa.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
                    Ketentuan Tata Tertib
                </a>

                <!-- User Dropdown -->
                <div class="relative ml-2" id="userMenuContainer">
                    <button type="button" onclick="toggleDropdown('userMenu')" class="inline-flex items-center gap-2 pl-2.5 pr-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-800 transition-all focus:outline-none focus:ring-2 focus:ring-blue-600/20 cursor-pointer">
                        <div class="w-5 h-5 rounded-md bg-blue-50 text-blue-700 flex items-center justify-center font-bold text-[11px]">
                            <?= strtoupper(substr($siswa["nama_siswa"], 0, 1)); ?>
                        </div>
                        <span class="max-w-[140px] truncate"><?= htmlspecialchars($siswa["nama_siswa"]); ?></span>
                        <i class="bi bi-chevron-down text-[10px] text-slate-400"></i>
                    </button>

                    <div id="userMenu" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-lg border border-slate-200 py-1.5 z-50">
                        <div class="px-4 py-2 border-b border-slate-100 text-xs">
                            <p class="font-bold text-slate-900 truncate"><?= htmlspecialchars($siswa["nama_siswa"]); ?></p>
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
                <span class="font-bold text-slate-900 text-sm"><?= htmlspecialchars($siswa["nama_siswa"]); ?></span>
                <span class="text-slate-500 text-[11px] font-mono mt-0.5">Siswa</span>
            </div>
            <a href="./halaman_siswa.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Portal Siswa</a>
            <a href="./riwayat_pelanggaran.php" class="block px-3 py-2 rounded-lg text-xs font-bold bg-slate-900 text-white">Riwayat Pelanggaran</a>
            <a href="./ketentuan_siswa.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Ketentuan Tata Tertib</a>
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
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-slate-200/70">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-rose-50 text-rose-700 text-xs font-bold border border-rose-200/60 mb-2">
                        <i class="bi bi-clock-history text-rose-600"></i>
                        <span>Log Disiplin Siswa</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">Riwayat Pelanggaran</h1>
                    <p class="text-sm text-slate-500 mt-1">
                        Daftar lengkap catatan pelanggaran tata tertib untuk siswa: <strong class="text-slate-800"><?= htmlspecialchars($siswa["nama_siswa"]); ?></strong> (NIS: <?= htmlspecialchars($siswa["nis"]); ?>).
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <div class="px-4 py-2 rounded-2xl bg-white border border-slate-200/90 shadow-sm text-right">
                        <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Total Kasus</span>
                        <span class="text-lg font-black text-rose-600"><?= $jumlahData; ?> Kasus</span>
                    </div>
                </div>
            </div>

            <!-- Violation Cards Grid -->
            <?php if (!empty($semua_pelanggaran_siswa)) : ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <?php foreach ($semua_pelanggaran_siswa as $plgr) : ?>
                        <?php
                        if (strlen($plgr["id_pelapor"]) === 5) {
                            $p_res = mysqli_query($conn, "SELECT nama_siswa FROM siswa WHERE nis = '" . mysqli_real_escape_string($conn, $plgr["id_pelapor"]) . "'");
                            $pelapor = ($p_res && $row = mysqli_fetch_assoc($p_res)) ? $row["nama_siswa"] : "OSIS (" . $plgr["id_pelapor"] . ")";
                        } else {
                            $p_res = mysqli_query($conn, "SELECT nama_guru FROM guru_pembina WHERE nip = '" . mysqli_real_escape_string($conn, $plgr["id_pelapor"]) . "'");
                            $pelapor = ($p_res && $row = mysqli_fetch_assoc($p_res)) ? $row["nama_guru"] : "Guru (" . $plgr["id_pelapor"] . ")";
                        }
                        ?>
                        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 hover:border-rose-300 transition-all flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-3 mb-3 pb-2.5 border-b border-slate-100">
                                    <span class="text-xs font-semibold text-slate-500 flex items-center gap-1.5">
                                        <i class="bi bi-calendar3"></i>
                                        <?= date('d M Y, H:i', strtotime($plgr["waktu_pelanggaran"])); ?> WIB
                                    </span>
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200/70">
                                        -<?= $plgr["poin_berkurang"]; ?> Poin
                                    </span>
                                </div>

                                <div class="space-y-1.5 mb-4">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Pelanggaran yang Dicatat:</span>
                                    <ul class="space-y-1 text-xs text-slate-800">
                                        <?php
                                        $id_plgr = $plgr["id_pelanggaran"];
                                        $clean_ids = preg_replace('/[^0-9,]/', '', $id_plgr);
                                        if (!empty($clean_ids)) {
                                            $pelanggaran_items = query("SELECT det_pelanggaran FROM ket_pelanggaran WHERE id_pelanggaran IN ($clean_ids)");
                                            foreach ($pelanggaran_items as $item) :
                                        ?>
                                            <li class="flex items-start gap-2 font-medium">
                                                <i class="bi bi-dash text-rose-500 font-bold"></i>
                                                <span><?= htmlspecialchars($item["det_pelanggaran"]); ?></span>
                                            </li>
                                        <?php 
                                            endforeach;
                                        }
                                        ?>
                                    </ul>
                                </div>
                            </div>

                            <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                                <span>Dicatat oleh: <strong class="text-slate-700 font-semibold"><?= htmlspecialchars($pelapor); ?></strong></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ($jumlahHalaman > 1) : ?>
                    <div class="pt-6 flex justify-center">
                        <nav class="inline-flex items-center gap-1" aria-label="Pagination">
                            <a <?php if ($halamanAktif > 1) { echo "href='?halaman=" . ($halamanAktif - 1) . "'"; } ?> class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200 bg-white text-xs font-bold <?= ($halamanAktif <= 1) ? 'text-slate-300 pointer-events-none' : 'text-slate-600 hover:bg-slate-100'; ?> transition-colors">
                                <i class="bi bi-chevron-left"></i>
                            </a>
                            
                            <?php for ($i = 1; $i <= $jumlahHalaman; $i++) : ?>
                                <?php if ($i == $halamanAktif) : ?>
                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-600 text-white text-xs font-bold shadow-sm shadow-blue-500/30">
                                        <?= $i; ?>
                                    </span>
                                <?php else : ?>
                                    <a href="?halaman=<?= $i; ?>" class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 text-xs font-semibold transition-colors">
                                        <?= $i; ?>
                                    </a>
                                <?php endif; ?>
                            <?php endfor; ?>
                            
                            <a <?php if ($halamanAktif < $jumlahHalaman) { echo "href='?halaman=" . ($halamanAktif + 1) . "'"; } ?> class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200 bg-white text-xs font-bold <?= ($halamanAktif >= $jumlahHalaman) ? 'text-slate-300 pointer-events-none' : 'text-slate-600 hover:bg-slate-100'; ?> transition-colors">
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        </nav>
                    </div>
                <?php endif; ?>

            <?php else : ?>
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-12 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-4 border border-emerald-200/60 shadow-sm">
                        <i class="bi bi-shield-check text-3xl"></i>
                    </div>
                    <h2 class="text-xl font-bold text-slate-900">Siswa Berperilaku Baik</h2>
                    <p class="text-sm text-slate-500 mt-1 max-w-md mx-auto">
                        Anda tidak memiliki catatan pelanggaran tata tertib sekolah. Pertahankan prestasi dan kedisiplinan Anda!
                    </p>
                    <div class="mt-6">
                        <a href="./halaman_siswa.php" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm shadow-blue-500/20 transition-all">
                            <span>Kembali ke Beranda Siswa</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            <?php endif; ?>
=======
<body class="bg-[#fcfcfd] text-gray-800 font-sans antialiased selection:bg-primary selection:text-white flex flex-col min-h-screen">

    <!-- Top Action Bar -->
    <div class="w-full flex justify-end gap-3 p-6">
        <a href="./halaman_siswa.php" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gray-50 text-gray-700 hover:bg-gray-100 font-bold transition-colors shadow-sm border border-gray-200">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- Main Content -->
    <main class="flex-grow pt-12 pb-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <!-- Pelanggaran Section -->
            <div class="bg-white rounded-[2rem] shadow-[0_8px_30px_rgba(0,0,0,0.04)] border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-red-600 to-rose-600 px-8 py-5 relative overflow-hidden flex items-center justify-between">
                    <h2 class="font-serif text-xl font-bold text-white relative z-10 flex items-center gap-3"><i class="bi bi-clock-history"></i> Riwayat Pelanggaran</h2>
                </div>
                
                <div class="p-8">
                    <?php if ($semua_pelanggaran_siswa) : ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <?php foreach ($semua_pelanggaran_siswa as $plgr) : ?>
                                <div class="bg-white border border-gray-200 rounded-2xl p-5 hover:shadow-md transition-shadow relative">
                                    <div class="absolute top-4 right-4" <?= $hide_siswa; ?>>
                                        <a href="hapus/hapus_plgrSiswa.php?id_plgr=<?= $plgr["id_pelanggaran_siswa"]; ?>&id_siswa=<?= $id; ?>&poin=<?= $plgr["poin_berkurang"]; ?>" onclick="return confirm('Hapus Pelanggaran?')" class="w-8 h-8 flex items-center justify-center rounded-full bg-red-50 text-red-500 hover:bg-red-100 transition-colors">
                                            <i class="bi bi-x-lg text-sm"></i>
                                        </a>
                                    </div>
                                    
                                    <div class="flex items-center justify-between mb-4 pe-10">
                                        <span class="text-xs font-bold text-gray-600 bg-gray-100 px-2.5 py-1 rounded-full">
                                            <?= date('d M Y H:i', strtotime($plgr["waktu_pelanggaran"])); ?>
                                        </span>
                                        <span class="text-xs font-bold text-red-700 bg-red-50 px-2.5 py-1 rounded-full border border-red-100">
                                            -<?= $plgr["poin_berkurang"]; ?> Poin
                                        </span>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <h4 class="text-sm font-bold text-gray-500 mb-2 uppercase tracking-wider">Detail Pelanggaran</h4>
                                        <ul class="space-y-1">
                                            <?php
                                            $id_plgr = $plgr["id_pelanggaran"];
                                            $pelanggaran = query("SELECT det_pelanggaran FROM ket_pelanggaran WHERE id_pelanggaran in ($id_plgr)");
                                            foreach ($pelanggaran as $det_plgr) :
                                            ?>
                                                <li class="text-gray-900 font-medium flex items-start gap-2">
                                                    <i class="bi bi-dash text-red-500"></i>
                                                    <?= $det_plgr["det_pelanggaran"]; ?>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                    
                                    <?php
                                    if (strlen($plgr["id_pelapor"]) === 5) {
                                        $pelapor = mysqli_query($conn, "SELECT nama_siswa FROM siswa WHERE nis =" . $plgr["id_pelapor"])->fetch_assoc()["nama_siswa"];
                                    } else {
                                        $pelapor = mysqli_query($conn, "SELECT nama_guru FROM guru_pembina WHERE nip =" . $plgr["id_pelapor"])->fetch_assoc()["nama_guru"];
                                    }
                                    ?>
                                    <div class="pt-4 border-t border-gray-100 flex items-center gap-2 text-sm text-gray-500" <?= $hide_siswa; ?>>
                                        <i class="bi bi-person-badge"></i>
                                        Dilaporkan oleh: <span class="font-semibold text-gray-700"><?= $pelapor; ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Pagination -->
                        <?php if ($jumlahHalaman > 1) : ?>
                        <div class="mt-8 flex justify-center gap-2">
                            <?php if ($halamanAktif > 1) : ?>
                                <a href="?halaman=<?= $halamanAktif - 1; ?>" class="px-4 py-2 bg-white border border-gray-200 rounded-lg text-gray-600 hover:bg-gray-50 transition-colors">&laquo;</a>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $jumlahHalaman; $i++) : ?>
                                <?php if ($i == $halamanAktif) : ?>
                                    <a href="?halaman=<?= $i; ?>" class="px-4 py-2 bg-primary border border-primary rounded-lg text-white font-bold"><?= $i; ?></a>
                                <?php else : ?>
                                    <a href="?halaman=<?= $i; ?>" class="px-4 py-2 bg-white border border-gray-200 rounded-lg text-gray-600 hover:bg-gray-50 transition-colors"><?= $i; ?></a>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <?php if ($halamanAktif < $jumlahHalaman) : ?>
                                <a href="?halaman=<?= $halamanAktif + 1; ?>" class="px-4 py-2 bg-white border border-gray-200 rounded-lg text-gray-600 hover:bg-gray-50 transition-colors">&raquo;</a>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    <?php else : ?>
                        <div class="text-center py-12">
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-emerald-50 text-emerald-400 mb-4">
                                <i class="bi bi-shield-check text-3xl"></i>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900">Siswa Teladan</h3>
                            <p class="text-gray-500 mt-1">Siswa ini tidak memiliki catatan pelanggaran tata tertib.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa

        </div>
    </main>

    <!-- Footer -->
<<<<<<< HEAD
    <footer class="mt-auto border-t border-slate-200/90 bg-white py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-semibold text-slate-600">
            <p>&copy; Copyright 2022, RPL A0204. All rights reserved.</p>
            <p>updated 2026, RPL R2809.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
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
    </script>
</body>
</html>
=======
    <footer class="bg-white border-t border-gray-100 mt-auto pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-12 mb-16 text-center md:text-left">
                <div class="md:col-span-5">
                    <div class="flex items-center justify-center md:justify-start gap-3 mb-6">
                        <img src="../img/logosmk12.png" alt="Logo" class="w-12 h-12 object-contain">
                        <h5 class="font-serif font-bold text-xl text-gray-900">OSIS SMKN 12 JAKARTA</h5>
                    </div>
                    <p class="text-gray-500 leading-relaxed max-w-sm mx-auto md:mx-0">
                        Menjaga ketertiban dan kedisiplinan demi mewujudkan lingkungan belajar yang nyaman dan kondusif bagi seluruh siswa.
                    </p>
                </div>
                
                <div class="col-span-1 md:col-span-7 flex flex-row gap-4 justify-between text-left md:grid md:grid-cols-7 md:gap-12">
                    <div class="md:col-span-3 w-1/2 md:w-auto">
                        <h6 class="font-bold text-gray-900 mb-6 font-serif tracking-wide">Sosial Media</h6>
                        <ul class="space-y-4">
                            <li>
                                <a href="#" class="flex items-center justify-start gap-3 text-gray-500 hover:text-blue-600 transition-colors font-medium">
                                    <i class="bi bi-meta text-xl"></i> Meta
                                </a>
                            </li>
                            <li>
                                <a href="#" class="flex items-center justify-start gap-3 text-gray-500 hover:text-pink-600 transition-colors font-medium">
                                    <i class="bi bi-instagram text-xl"></i> Instagram
                                </a>
                            </li>
                            <li>
                                <a href="#" class="flex items-center justify-start gap-3 text-gray-500 hover:text-red-600 transition-colors font-medium">
                                    <i class="bi bi-youtube text-xl"></i> Youtube
                                </a>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="md:col-span-4 w-1/2 md:w-auto">
                        <h6 class="font-bold text-gray-900 mb-6 font-serif tracking-wide">Tautan Cepat</h6>
                        <ul class="space-y-4">
                            <li><a href="#" class="text-gray-500 hover:text-primary transition-colors font-medium">Tentang Kami</a></li>
                            <li><a href="#" class="text-gray-500 hover:text-primary transition-colors font-medium">Pertanyaan Umum (FAQs)</a></li>
                            <li><a href="./ketentuan_siswa.php" class="text-gray-500 hover:text-primary transition-colors font-medium">Ketentuan Pelanggaran</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="pt-8 border-t border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-gray-400 text-sm font-medium">&copy; Copyright 2022, RPL A0204. All rights reserved.</p>
                <p class="text-gray-400 text-sm font-medium">updated 2026, RPL R2809.</p>
            </div>
        </div>
    </footer>
</body>
</html>
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
