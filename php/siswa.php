<?php
session_start();

if (!isset($_SESSION["login"])) {
    header('Location: ./login.php');
<<<<<<< HEAD
    exit;
=======
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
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

if (isset($_SESSION["admin"])) {
    $role_label = "Administrator";
}

if (!isset($role_label)) {
    $role_label = "Petugas";
}

if (isset($_SESSION["siswa"])) {
    header("Location: ./data_siswa.php?id=" . $_SESSION["id_siswa"]);
    exit;
=======
if (isset($_SESSION["siswa"])) {
    header("Location: ./data_siswa.php?id=" . $_SESSION["id_siswa"]);
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
}

require 'functions.php';

<<<<<<< HEAD
// Get current user display name
$user_name = get_logged_in_user_name();
$role_label = get_logged_in_role_label();

$keyword = isset($_GET["keyword"]) ? trim($_GET["keyword"]) : "";
$filter_kelas = isset($_GET["kelas"]) ? trim($_GET["kelas"]) : "";
$filter_jurusan = isset($_GET["jurusan"]) ? trim($_GET["jurusan"]) : "";

$where_clauses = [];
if ($keyword != "") {
    $clean_kw = mysqli_real_escape_string($conn, $keyword);
    $where_clauses[] = "(siswa.nis LIKE '%$clean_kw%' OR siswa.nama_siswa LIKE '%$clean_kw%')";
}
if ($filter_kelas != "") {
    $clean_k = intval($filter_kelas);
    if ($clean_k > 0) {
        $where_clauses[] = "siswa.id_kelas = $clean_k";
    }
}
if ($filter_jurusan != "") {
    $clean_j = preg_replace('/[^a-zA-Z0-9_-]/', '', $filter_jurusan);
    if (!empty($clean_j)) {
        $where_clauses[] = "jurusan.kode_jurusan = '$clean_j'";
    }
=======
$keyword = isset($_GET["keyword"]) ? $_GET["keyword"] : "";
$filter_kelas = isset($_GET["kelas"]) ? $_GET["kelas"] : "";
$filter_jurusan = isset($_GET["jurusan"]) ? $_GET["jurusan"] : "";

$where_clauses = [];
if ($keyword != "") {
    $where_clauses[] = "(siswa.nis LIKE '%$keyword%' OR siswa.nama_siswa LIKE '%$keyword%')";
}
if ($filter_kelas != "") {
    $where_clauses[] = "siswa.id_kelas = '$filter_kelas'";
}
if ($filter_jurusan != "") {
    $where_clauses[] = "jurusan.kode_jurusan = '$filter_jurusan'";
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
}

$where_sql = "";
if (count($where_clauses) > 0) {
    $where_sql = " WHERE " . implode(" AND ", $where_clauses);
}

<<<<<<< HEAD
$query_base = "SELECT siswa.id_siswa, siswa.id_kelas, siswa.id_jurusan, siswa.nis, siswa.nama_siswa, siswa.role, siswa.jmlh_poin, siswa.foto, kelas.nama_kelas, jurusan.kode_jurusan FROM siswa INNER JOIN kelas ON siswa.id_kelas=kelas.id_kelas INNER JOIN jurusan ON siswa.id_jurusan=jurusan.id_jurusan" . $where_sql . " ORDER BY jmlh_poin, nama_kelas";

$siswa_sekolah = query($query_base);
$kelas_sekolah = query("SELECT * FROM kelas ORDER BY id_kelas ASC");
$jurusan_sekolah = query("SELECT DISTINCT kode_jurusan FROM jurusan ORDER BY kode_jurusan ASC");

$total_semua_siswa = count(query("SELECT id_siswa FROM siswa"));
=======
$query_base = "SELECT siswa.id_siswa, siswa.id_kelas, siswa.id_jurusan, siswa.nis, siswa.nama_siswa, siswa.jmlh_poin, kelas.nama_kelas, jurusan.kode_jurusan FROM siswa INNER JOIN kelas ON siswa.id_kelas=kelas.id_kelas INNER JOIN jurusan ON siswa.id_jurusan=jurusan.id_jurusan" . $where_sql . " ORDER BY jmlh_poin, nama_kelas";

$siswa_sekolah = query($query_base);
$kelas_sekolah = query("SELECT * FROM kelas");
$jurusan_sekolah = query("SELECT DISTINCT kode_jurusan FROM jurusan ORDER BY kode_jurusan");
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa

if (isset($_POST["tambah"])) {
    if (tambah_siswa($_POST) > 0) {
        echo "<script>
              alert('Data berhasil ditambahkan!');
              document.location.href = './siswa.php';
              </script>";
<<<<<<< HEAD
        exit;
=======
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
    } else {
        echo "<script>
              alert('Data gagal ditambahkan!');
              document.location.href = './siswa.php';
              </script>";
<<<<<<< HEAD
        exit;
    }
}

// Pagination setup
$batas = 50;
$halaman = isset($_GET["halaman"]) ? (int)$_GET["halaman"] : 1;
if ($halaman < 1) $halaman = 1;
$halaman_awal = ($halaman > 1) ? ($halaman * $batas) - $batas : 0;
$previous = $halaman - 1;
$next = $halaman + 1;

$jumlah_data = count($siswa_sekolah);
$total_halaman = ceil($jumlah_data / $batas);
if ($total_halaman < 1) $total_halaman = 1;

$data_siswa = query($query_base . " LIMIT $halaman_awal, $batas");
$nomor = $halaman_awal + 1;
?>
<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
=======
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
    <title>Daftar Siswa — SMKN 12 Jakarta</title>
=======
    <title>Siswa | SMKN 12 JAKARTA</title>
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

    <!-- jQuery for AJAX -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="../js/siswa.js"></script>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
<<<<<<< HEAD
                        sans: ['"Plus Jakarta Sans"', '-apple-system', 'BlinkMacSystemFont', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            900: '#1e3a8a',
                        }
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
                <a href="./siswa.php" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-900 text-white transition-colors">
                    Data Siswa
                </a>
                <a href="./guru.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors <?= can_view_guru() ? '' : 'hidden'; ?>">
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
                            <p class="text-[11px] text-slate-500 font-mono mt-0.5"><?= $role_label; ?></p>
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
            <a href="../index.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Beranda</a>
            <a href="./siswa.php" class="block px-3 py-2 rounded-lg text-xs font-bold bg-slate-900 text-white">Data Siswa</a>
            <a href="./guru.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50 <?= can_view_guru() ? '' : 'hidden'; ?>">Data Guru</a>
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
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <!-- Page Header (Unboxed, spacious Swiss layout) -->
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 pb-2 border-b border-slate-200/70">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-bold border border-blue-200/60 mb-2">
                        <i class="bi bi-people-fill text-blue-600"></i>
                        <span>Direktori Kesiswaan</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">Data Siswa</h1>
                    <p class="text-sm sm:text-base text-slate-500 mt-1 max-w-2xl">
                        Kelola data seluruh siswa, pantau akumulasi skor kedisiplinan dan riwayat poin penghargaan.
                    </p>
                </div>

                <!-- Top Quick Actions -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <?php if (can_manage_siswa()) : ?>
                        <button onclick="openModal('upload_excel')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-sm shadow-emerald-600/20 active:scale-[0.99] transition-all">
                            <i class="bi bi-file-earmark-excel-fill text-base"></i>
                            <span>Upload Excel</span>
                        </button>
                    <?php endif; ?>
                    <?php if (can_add_siswa()) : ?>
                        <button onclick="openModal('tambah_siswa')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-sm shadow-blue-600/20 active:scale-[0.99] transition-all">
                            <i class="bi bi-person-plus-fill text-base"></i>
                            <span>Tambah Siswa</span>
                        </button>
                    <?php endif; ?>
                    <?php if (can_reset_poin()) : ?>
                        <button type="button" onclick="openModal('modal_reset_poin')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-rose-50 text-rose-600 border border-rose-200 text-sm font-bold shadow-sm active:scale-[0.99] transition-all cursor-pointer">
                            <i class="bi bi-arrow-counterclockwise text-base"></i>
                            <span>Reset Poin</span>
                        </button>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Filter & Search Bar Card -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-4 sm:p-5">
                <form action="" method="get" class="grid grid-cols-1 md:grid-cols-12 gap-3 sm:gap-4 items-center">
                    
                    <!-- Search Input -->
                    <div class="md:col-span-5 relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="bi bi-search text-sm"></i>
                        </div>
                        <input type="text" name="keyword" value="<?= htmlspecialchars($keyword); ?>" placeholder="Cari berdasarkan NIS atau Nama Siswa..." autocomplete="off" class="keyword w-full pl-10 pr-4 py-2.5 text-sm bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all placeholder:text-slate-400">
                    </div>

                    <!-- Kelas Select Filter -->
                    <div class="md:col-span-3">
                        <select name="kelas" class="filter-kelas w-full px-3.5 py-2.5 text-sm bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all cursor-pointer font-medium text-slate-700" onchange="this.form.submit()">
                            <option value="">Semua Tingkat Kelas</option>
                            <?php foreach ($kelas_sekolah as $k) : ?>
                                <option value="<?= $k['id_kelas']; ?>" <?= ($filter_kelas == $k['id_kelas']) ? 'selected' : ''; ?>>
                                    Kelas <?= $k['nama_kelas']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Jurusan Select Filter -->
                    <div class="md:col-span-3">
                        <select name="jurusan" class="filter-jurusan w-full px-3.5 py-2.5 text-sm bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all cursor-pointer font-medium text-slate-700" onchange="this.form.submit()">
                            <option value="">Semua Jurusan</option>
                            <?php foreach ($jurusan_sekolah as $j) : ?>
                                <option value="<?= $j['kode_jurusan']; ?>" <?= ($filter_jurusan == $j['kode_jurusan']) ? 'selected' : ''; ?>>
                                    Jurusan <?= $j['kode_jurusan']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Reset Filter / Submit trigger -->
                    <div class="md:col-span-1 flex items-center justify-end">
                        <?php if ($keyword !== "" || $filter_kelas !== "" || $filter_jurusan !== "") : ?>
                            <a href="./siswa.php" title="Hapus Filter" class="w-full inline-flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-semibold transition-colors">
                                <i class="bi bi-x-circle"></i>
                                <span class="md:hidden">Reset</span>
                            </a>
                        <?php else: ?>
                            <div class="text-xs text-slate-500 font-semibold text-center w-full">
                                <?= $jumlah_data; ?> siswa
                            </div>
                        <?php endif; ?>
                        <button type="submit" class="hidden">Cari</button>
                    </div>
                </form>
            </div>

            <!-- Table Container (AJAX target: #container_siswa) -->
            <div id="container_siswa">
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/90 text-slate-600 text-xs font-bold uppercase tracking-wider border-b border-slate-200/90">
                                    <th class="py-3.5 px-4 text-center w-14">No</th>
                                    <th class="py-3.5 px-4" <?= $osis; ?>>NIS</th>
                                    <th class="py-3.5 px-5">Nama Siswa</th>
                                    <th class="py-3.5 px-4">Kelas & Jurusan</th>
                                    <th class="py-3.5 px-4 text-center">Poin Kedisiplinan</th>
                                    <th class="py-3.5 px-4 text-center w-28">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                                <?php if (empty($data_siswa)) : ?>
                                    <tr>
                                        <td colspan="6" class="py-12 text-center text-slate-400">
                                            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 mb-3">
                                                <i class="bi bi-inbox text-2xl"></i>
                                            </div>
                                            <p class="font-bold text-slate-700">Tidak ada data siswa</p>
                                            <p class="text-xs text-slate-400 mt-1">Gunakan kata kunci atau filter lain untuk menemukan data.</p>
                                        </td>
                                    </tr>
                                <?php else : ?>
                                    <?php foreach ($data_siswa as $siswa) : ?>
                                        <?php 
                                        $jmlh_poin = intval($siswa["jmlh_poin"]);
                                        // Dynamic status badge styling
                                        if ($jmlh_poin >= 10) {
                                            $badge_class = "bg-emerald-50 text-emerald-700 border-emerald-200/70";
                                            $badge_label = $jmlh_poin . " Poin";
                                        } elseif ($jmlh_poin >= 7) {
                                            $badge_class = "bg-blue-50 text-blue-700 border-blue-200/70";
                                            $badge_label = $jmlh_poin . " Poin";
                                        } elseif ($jmlh_poin >= 3) {
                                            $badge_class = "bg-amber-50 text-amber-700 border-amber-200/70";
                                            $badge_label = $jmlh_poin . " Poin";
                                        } elseif ($jmlh_poin >= 0) {
                                            $badge_class = "bg-rose-50 text-rose-700 border-rose-200/70";
                                            $badge_label = $jmlh_poin . " Poin";
                                        } else {
                                            $badge_class = "bg-rose-600 text-white font-bold";
                                            $badge_label = "Drop Out";
                                        }
                                        ?>
                                        <tr class="hover:bg-slate-50/70 transition-colors group">
                                            <td class="py-3.5 px-4 text-center font-semibold text-slate-400 text-xs">
                                                <?= $nomor++; ?>
                                            </td>
                                            <td class="py-3.5 px-4 font-mono text-xs font-semibold text-slate-500" <?= $osis; ?>>
                                                <?= htmlspecialchars($siswa["nis"]); ?>
                                            </td>
                                            <td class="py-3.5 px-5">
                                                <div class="flex items-center gap-3">
                                                    <a href="./data_siswa.php?id=<?= $siswa["id_siswa"]; ?>" class="w-9 h-9 rounded-xl bg-blue-50 border border-blue-200/80 hover:bg-blue-100 hover:border-blue-300 transition-all flex items-center justify-center shrink-0 cursor-pointer" title="Lihat profil <?= htmlspecialchars($siswa["nama_siswa"]); ?>">
                                                        <span class="text-xs font-bold text-blue-700">
                                                            <?= strtoupper(substr($siswa["nama_siswa"], 0, 1)); ?>
                                                        </span>
                                                    </a>
                                                    <div class="flex items-center gap-2 flex-wrap">
                                                        <a href="./data_siswa.php?id=<?= $siswa["id_siswa"]; ?>" class="font-bold text-slate-900 group-hover:text-blue-600 transition-colors">
                                                            <?= htmlspecialchars($siswa["nama_siswa"]); ?>
                                                        </a>
                                                        <?php if (isset($siswa["role"]) && strtolower($siswa["role"]) === 'k3') : ?>
                                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-amber-50 text-amber-700 border border-amber-200/80 uppercase tracking-wide shrink-0">
                                                                <i class="bi bi-shield-fill-check text-amber-500"></i> K3
                                                            </span>
                                                        <?php elseif (isset($siswa["role"]) && strtolower($siswa["role"]) === 'osis') : ?>
                                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-indigo-50 text-indigo-700 border border-indigo-200/80 uppercase tracking-wide shrink-0">
                                                                OSIS
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-3.5 px-4">
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold border border-slate-200/60">
                                                    Kelas <?= htmlspecialchars($siswa["nama_kelas"]); ?> • <?= htmlspecialchars($siswa["kode_jurusan"]); ?>
                                                </span>
                                            </td>
                                            <td class="py-3.5 px-4 text-center">
                                                <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-xs font-bold border <?= $badge_class; ?>">
                                                    <?= $badge_label; ?>
                                                </span>
                                            </td>
                                            <td class="py-3.5 px-4 text-center">
                                                <a href="./data_siswa.php?id=<?= $siswa["id_siswa"]; ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-blue-50 text-slate-700 hover:text-blue-600 text-xs font-bold transition-all border border-slate-200/70 hover:border-blue-200">
                                                    <span>Detail</span>
                                                    <i class="bi bi-chevron-right text-[10px]"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <?php if ($total_halaman > 1) : ?>
                        <?php 
                            $qs = $_GET;
                            unset($qs['halaman']);
                            $query_string = http_build_query($qs);
                            $query_string = $query_string ? '&' . $query_string : '';
                        ?>
                        <div class="px-6 py-4 bg-slate-50/60 border-t border-slate-200/80 flex flex-col sm:flex-row items-center justify-between gap-4">
                            <p class="text-xs text-slate-500 font-semibold">
                                Menampilkan halaman <span class="font-bold text-slate-800"><?= $halaman; ?></span> dari <span class="font-bold text-slate-800"><?= $total_halaman; ?></span> (Total <?= $jumlah_data; ?> siswa)
                            </p>
                            
                            <nav class="inline-flex items-center gap-1" aria-label="Pagination">
                                <a <?php if ($halaman > 1) { echo "href='?halaman=$previous$query_string'"; } ?> class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200 bg-white text-xs font-bold <?= ($halaman <= 1) ? 'text-slate-300 pointer-events-none' : 'text-slate-600 hover:bg-slate-100'; ?> transition-colors">
                                    <i class="bi bi-chevron-left"></i>
                                </a>
                                
                                <?php 
                                $start_page = max(1, $halaman - 2);
                                $end_page = min($total_halaman, $halaman + 2);
                                for ($i = $start_page; $i <= $end_page; $i++) : ?>
                                    <?php if ($i == $halaman) : ?>
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-600 text-white text-xs font-bold shadow-sm shadow-blue-500/30">
                                            <?= $i; ?>
                                        </span>
                                    <?php else : ?>
                                        <a href="?halaman=<?= $i; ?><?= $query_string ?>" class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 text-xs font-semibold transition-colors">
                                            <?= $i; ?>
                                        </a>
                                    <?php endif; ?>
                                <?php endfor; ?>
                                
                                <a <?php if ($halaman < $total_halaman) { echo "href='?halaman=$next$query_string'"; } ?> class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200 bg-white text-xs font-bold <?= ($halaman >= $total_halaman) ? 'text-slate-300 pointer-events-none' : 'text-slate-600 hover:bg-slate-100'; ?> transition-colors">
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                            </nav>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </main>

    <!-- Modal Tambah Siswa Baru -->
    <div id="tambah_siswa" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" onclick="closeModal('tambah_siswa')"></div>
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-slate-200">
                <!-- Modal Header -->
                <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-lg border border-blue-200/60">
                            <i class="bi bi-person-plus-fill"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900" id="modal-title">Tambah Siswa Baru</h3>
                            <p class="text-xs text-slate-500">Isi data lengkap identitas siswa baru</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeModal('tambah_siswa')" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors">
                        <i class="bi bi-x-lg text-sm"></i>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="p-6">
                    <form action="" method="post" enctype="multipart/form-data" id="form_tambah_siswa" class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="kelas" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Tingkat Kelas</label>
                                <select name="kelas" id="kelas" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all cursor-pointer font-medium" required>
                                    <option value="">Pilih Tingkat</option>
                                    <?php foreach ($kelas_sekolah as $kelas) : ?>
                                        <option value="<?= $kelas["id_kelas"]; ?>"><?= $kelas["nama_kelas"]; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label for="jurusan" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Jurusan</label>
                                <select name="jurusan" id="jurusan" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all cursor-pointer font-medium disabled:opacity-60 disabled:cursor-not-allowed" disabled required>
                                    <option value="">Pilih Tingkat Dulu</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="nis" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nomor Induk Siswa (NIS)</label>
                            <input type="number" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all placeholder:text-slate-400 font-mono" id="nis" placeholder="Contoh: 18290" name="nis" required autocomplete="off">
                        </div>

                        <div>
                            <label for="nama" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nama Lengkap Siswa</label>
                            <input type="text" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all placeholder:text-slate-400 font-medium" id="nama" name="nama" required placeholder="Nama lengkap sesuai absensi..." autocomplete="off">
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Email Siswa</label>
                            <input type="email" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all placeholder:text-slate-400" id="email" name="email" required placeholder="nama@smkn12jakarta.sch.id" autocomplete="off">
                        </div>

                        <div>
                            <label for="role" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Hak Akses (Role)</label>
                            <select name="role" id="role" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all cursor-pointer font-medium">
                                <option value="siswa">Siswa Reguler</option>
                                <option value="osis">Pengurus OSIS</option>
                                <option value="k3">Petugas K3</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="nama_orang_tua" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nama Orang Tua / Wali</label>
                                <input type="text" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all placeholder:text-slate-400" id="nama_orang_tua" name="nama_orang_tua" placeholder="Nama wali..." required autocomplete="off">
                            </div>
                            <div>
                                <label for="nomor_whatsapp" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">No. WhatsApp Wali</label>
                                <input type="text" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all placeholder:text-slate-400 font-mono" id="nomor_whatsapp" name="nomor_whatsapp" placeholder="081234567890" required autocomplete="off">
                            </div>
                        </div>

                        <div>
                            <label for="foto" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Foto Profil (Opsional)</label>
                            <input type="file" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer border border-slate-200 rounded-xl" id="foto" name="foto">
                        </div>
                    </form>
                </div>

                <!-- Modal Footer -->
                <div class="bg-slate-50 px-6 py-4 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5 border-t border-slate-100">
                    <button type="button" onclick="closeModal('tambah_siswa')" class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-100 transition-colors">
                        Batal
                    </button>
                    <button type="submit" form="form_tambah_siswa" name="tambah" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-sm shadow-blue-500/20 transition-all">
                        Simpan Data
                    </button>
=======
    <style>
        .custom-scrollbar::-webkit-scrollbar { height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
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
                    <span class="font-serif font-bold text-2xl tracking-wide text-gray-900 group-hover:text-primary transition-colors">OSIS SMKN 12</span>
                </a>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="../index.php" class="text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors py-2 px-1">Beranda</a>
                    <a href="./siswa.php" class="text-sm font-semibold text-primary border-b-2 border-primary py-2 px-1">Siswa</a>
                    <a href="./guru.php" class="text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors py-2 px-1" <?= $guru; ?> <?= $osis; ?>>Guru</a>
                    <a href="./ktnpelanggaran.php" class="text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors py-2 px-1">Ketentuan</a>
                    
                    <!-- Dropdown -->
                    <div class="relative ml-4" id="userMenuContainer">
                        <button onclick="toggleDropdown()" class="flex items-center justify-center w-10 h-10 rounded-full hover:bg-gray-100 transition-colors focus:ring-2 focus:ring-primary focus:outline-none">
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
                    <button onclick="toggleMobileMenu()" class="text-gray-500 hover:text-gray-900 p-2 focus:outline-none focus:ring-2 focus:ring-primary rounded-lg">
                        <i class="bi bi-list text-3xl"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile Menu Panel -->
        <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-gray-100 px-4 pt-4 pb-6 space-y-2 shadow-xl">
            <a href="../index.php" class="block px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-50 font-medium">Beranda</a>
            <a href="./siswa.php" class="block px-4 py-3 rounded-xl bg-primary/10 text-primary font-semibold">Siswa</a>
            <a href="./guru.php" class="block px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-50 font-medium" <?= $guru; ?> <?= $osis; ?>>Guru</a>
            <a href="./ktnpelanggaran.php" class="block px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-50 font-medium">Ketentuan</a>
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
                                <i class="bi bi-people-fill text-xl"></i>
                            </div>
                            <h2 class="font-serif text-3xl font-bold text-gray-900 mb-2">Daftar Siswa</h2>
                            <p class="text-gray-500">Kelola dan lihat data seluruh siswa.</p>
                        </div>
                        
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                            <!-- Search & Filter Form -->
                            <form action="" method="get" class="flex flex-col sm:flex-row items-center gap-3 bg-white p-2 rounded-2xl border border-gray-200 shadow-sm flex-grow">
                                <div class="flex items-center w-full px-2">
                                    <i class="bi bi-search text-gray-400"></i>
                                    <input type="text" name="keyword" value="<?= isset($_GET['keyword']) ? $_GET['keyword'] : '' ?>" placeholder="Cari siswa..." autocomplete="off" class="keyword w-full px-3 py-2 text-sm border-none bg-transparent focus:ring-0 text-gray-700 outline-none">
                                </div>
                                <div class="h-6 w-px bg-gray-200 hidden sm:block"></div>
                                <select name="kelas" class="filter-kelas w-full sm:w-auto px-3 py-2 text-sm border-none bg-transparent focus:ring-0 text-gray-700 outline-none cursor-pointer" onchange="this.form.submit()">
                                    <option value="">Semua Kelas</option>
                                    <?php foreach ($kelas_sekolah as $k) : ?>
                                        <option value="<?= $k['id_kelas']; ?>" <?= (isset($_GET['kelas']) && $_GET['kelas'] == $k['id_kelas']) ? 'selected' : ''; ?>><?= $k['nama_kelas']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="h-6 w-px bg-gray-200 hidden sm:block"></div>
                                <select name="jurusan" class="filter-jurusan w-full sm:w-auto px-3 py-2 text-sm border-none bg-transparent focus:ring-0 text-gray-700 outline-none cursor-pointer" onchange="this.form.submit()">
                                    <option value="">Semua Jurusan</option>
                                    <?php foreach ($jurusan_sekolah as $j) : ?>
                                        <option value="<?= $j['kode_jurusan']; ?>" <?= (isset($_GET['jurusan']) && $_GET['jurusan'] == $j['kode_jurusan']) ? 'selected' : ''; ?>><?= $j['kode_jurusan']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="hidden">Cari</button>
                            </form>
                            
                            <!-- Action Buttons -->
                            <div class="flex flex-col sm:flex-row gap-3">
                                <button onclick="openModal('upload_excel')" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-blue-600 text-white font-bold transition-all hover:bg-blue-700 focus:ring-2 focus:ring-blue-600 focus:ring-offset-2" <?= $osis; ?>>
                                    <i class="bi bi-file-earmark-excel-fill"></i> Upload Excel
                                </button>
                                <button onclick="openModal('tambah_siswa')" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-primary text-gray-900 font-bold transition-all hover:bg-secondary hover:text-white focus:ring-2 focus:ring-primary focus:ring-offset-2" <?= $osis; ?>>
                                    <i class="bi bi-person-plus-fill"></i> Tambah Siswa
                                </button>
                                <a href="ubah/reset_poin.php" onclick="return confirm('Yakin mau reset poin? Reset poin hanya dilakukan 1 tahun sekali !!')" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-emerald-600 text-white font-bold transition-all hover:bg-emerald-700 focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2" <?= $osis; ?><?= $guru; ?>>
                                    <i class="bi bi-arrow-counterclockwise"></i> Reset Poin
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Table Body -->
                <div class="p-8">
                    <div class="overflow-x-auto custom-scrollbar border border-gray-100 rounded-2xl" id="container_siswa">
                        <table class="w-full text-left border-collapse whitespace-nowrap">
                            <thead>
                                <tr class="bg-gray-50/80 text-gray-600 text-sm border-b border-gray-100">
                                    <th class="py-4 px-5 font-bold tracking-wider uppercase text-center w-16">No</th>
                                    <th class="py-4 px-5 font-bold tracking-wider uppercase" <?= $osis; ?>>NIS</th>
                                    <th class="py-4 px-5 font-bold tracking-wider uppercase">Nama</th>
                                    <th class="py-4 px-5 font-bold tracking-wider uppercase text-center">Poin</th>
                                    <th class="py-4 px-5 font-bold tracking-wider uppercase">Kelas</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                <?php
                                $batas = 50;
                                $halaman = isset($_GET["halaman"]) ? (int)$_GET["halaman"] : 1;
                                $halaman_awal = ($halaman > 1) ? ($halaman * $batas) - $batas : 0;
                                $previous = $halaman - 1;
                                $next = $halaman + 1;

                                $jumlah_data = count($siswa_sekolah);
                                $total_halaman = ceil($jumlah_data / $batas);

                                $data_siswa = query($query_base . " LIMIT $halaman_awal, $batas");
                                $nomor = $halaman_awal + 1;
                                ?>
                                <?php foreach ($data_siswa as $siswa) : ?>
                                    <?php 
                                    $jmlh_poin = intval($siswa["jmlh_poin"]);
                                    ?>
                                    <tr class="hover:bg-gray-50/50 transition-colors group">
                                        <td class="py-4 px-5 text-sm text-gray-500 text-center font-medium"><?= $nomor++; ?></td>
                                        <td class="py-4 px-5 text-sm text-gray-600 font-medium" <?= $osis; ?>><?= $siswa["nis"]; ?></td>
                                        <td class="py-4 px-5">
                                            <a href="./data_siswa.php?id=<?= $siswa["id_siswa"]; ?>" class="text-sm font-bold text-gray-900 group-hover:text-primary transition-colors"><?= $siswa["nama_siswa"]; ?></a>
                                        </td>
                                        <td class="py-4 px-5 text-center">
                                            <?php if ($jmlh_poin >= 0) : ?>
                                                <span class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-bold ring-1 ring-inset ring-blue-600/10">
                                                    <?= $siswa["jmlh_poin"]; ?>
                                                </span>
                                            <?php else : ?>
                                                <span class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-red-50 text-red-700 text-xs font-bold ring-1 ring-inset ring-red-600/10">
                                                    Drop Out
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="py-4 px-5 text-sm text-gray-600 font-medium">
                                            <?= $siswa["nama_kelas"]; ?> <?= $siswa["kode_jurusan"]; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <?php if($total_halaman > 1): ?>
                    <?php 
                        $qs = $_GET;
                        unset($qs['halaman']);
                        $query_string = http_build_query($qs);
                        $query_string = $query_string ? '&' . $query_string : '';
                    ?>
                    <div class="mt-8 flex justify-center">
                        <nav class="inline-flex rounded-xl shadow-sm -space-x-px" aria-label="Pagination">
                            <a <?php if ($halaman > 1) { echo "href='?halaman=$previous$query_string'"; } ?> class="relative inline-flex items-center px-4 py-2 rounded-l-xl border border-gray-200 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 cursor-pointer">
                                <span class="sr-only">Previous</span>
                                <i class="bi bi-chevron-left"></i>
                            </a>
                            
                            <?php for ($i = 1; $i <= $total_halaman; $i++) : ?>
                                <?php if($i == $halaman): ?>
                                    <a href="?halaman=<?= $i; ?><?= $query_string ?>" class="relative inline-flex items-center px-4 py-2 border border-primary bg-primary text-sm font-bold text-white z-10"><?= $i; ?></a>
                                <?php else: ?>
                                    <a href="?halaman=<?= $i; ?><?= $query_string ?>" class="relative inline-flex items-center px-4 py-2 border border-gray-200 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50"><?= $i; ?></a>
                                <?php endif; ?>
                            <?php endfor; ?>
                            
                            <a <?php if ($halaman < $total_halaman) { echo "href='?halaman=$next$query_string'"; } ?> class="relative inline-flex items-center px-4 py-2 rounded-r-xl border border-gray-200 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 cursor-pointer">
                                <span class="sr-only">Next</span>
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        </nav>
                    </div>
                    <?php endif; ?>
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

    <!-- Modal Tambah Siswa -->
    <div id="tambah_siswa" class="hidden fixed inset-0 z-[100]" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity" onclick="closeModal('tambah_siswa')"></div>
        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-gray-100">
                    <div class="bg-white px-6 pb-6 pt-8">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-4">
                            <h3 class="text-xl font-serif font-bold text-gray-900" id="modal-title">Tambah Siswa Baru</h3>
                            <button type="button" onclick="closeModal('tambah_siswa')" class="text-gray-400 hover:text-gray-500 focus:outline-none">
                                <i class="bi bi-x-lg text-xl"></i>
                            </button>
                        </div>
                        <div class="mt-4">
                            <form action="" method="post" enctype="multipart/form-data" id="form_tambah_siswa" class="space-y-4">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="kelas" class="block text-sm font-semibold text-gray-700 mb-1.5">Kelas</label>
                                        <select name="kelas" id="kelas" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-2.5 border outline-none transition-all cursor-pointer bg-white" required>
                                            <option value="">Pilih kelas</option>
                                            <?php foreach ($kelas_sekolah as $kelas) : ?>
                                                <option value="<?= $kelas["id_kelas"]; ?>"><?= $kelas["nama_kelas"]; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="jurusan" class="block text-sm font-semibold text-gray-700 mb-1.5">Jurusan</label>
                                        <select name="jurusan" id="jurusan" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-2.5 border outline-none transition-all cursor-pointer bg-gray-50 disabled:opacity-60 disabled:cursor-not-allowed" disabled required>
                                            <option value="">Pilih jurusan</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div>
                                    <label for="nis" class="block text-sm font-semibold text-gray-700 mb-1.5">NIS</label>
                                    <input type="number" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-2.5 border outline-none transition-all" id="nis" placeholder="5 digit..." name="nis" required autocomplete="off">
                                </div>
                                
                                <div>
                                    <label for="nama" class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Lengkap</label>
                                    <input type="text" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-2.5 border outline-none transition-all" id="nama" name="nama" required placeholder="Nama lengkap..." autocomplete="off">
                                </div>
                                
                                <div>
                                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
                                    <input type="email" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-2.5 border outline-none transition-all" id="email" name="email" required placeholder="email@contoh.com" autocomplete="off">
                                </div>
                                
                                <div>
                                    <label for="role" class="block text-sm font-semibold text-gray-700 mb-1.5">Role</label>
                                    <select name="role" id="role" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-2.5 border outline-none transition-all cursor-pointer bg-white">
                                        <option value="siswa">Siswa</option>
                                        <option value="osis">OSIS</option>
                                    </select>
                                </div>
                                
                                <div>
                                    <label for="nama_orang_tua" class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Orang Tua</label>
                                    <input type="text" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-2.5 border outline-none transition-all" id="nama_orang_tua" name="nama_orang_tua" placeholder="Nama lengkap orang tua..." required autocomplete="off">
                                </div>
                                
                                <div>
                                    <label for="nomor_whatsapp" class="block text-sm font-semibold text-gray-700 mb-1.5">Nomor WA Orang Tua</label>
                                    <input type="text" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-2.5 border outline-none transition-all" id="nomor_whatsapp" name="nomor_whatsapp" placeholder="Contoh: 081234567890" required autocomplete="off">
                                </div>
                                
                                <div>
                                    <label for="foto" class="block text-sm font-semibold text-gray-700 mb-1.5">Foto (Opsional)</label>
                                    <input type="file" class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 cursor-pointer border border-gray-200 rounded-xl transition-colors" id="foto" name="foto">
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="bg-gray-50/80 px-6 py-4 sm:flex sm:flex-row-reverse">
                        <button type="submit" form="form_tambah_siswa" name="tambah" class="inline-flex w-full justify-center rounded-xl bg-primary px-6 py-3 text-sm font-bold text-gray-900 shadow-sm hover:bg-secondary hover:text-white sm:ml-3 sm:w-auto transition-colors">Tambah</button>
                        <button type="button" onclick="closeModal('tambah_siswa')" class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-6 py-3 text-sm font-bold text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">Batal</button>
                    </div>
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Upload Excel Siswa -->
<<<<<<< HEAD
    <div id="upload_excel" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-excel-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" onclick="closeModal('upload_excel')"></div>
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-slate-200">
                <!-- Modal Header -->
                <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-lg border border-emerald-200/60">
                            <i class="bi bi-file-earmark-excel-fill"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900" id="modal-excel-title">Import Data Siswa (Excel)</h3>
                            <p class="text-xs text-slate-500">Unggah berkas spreadsheet format .xlsx</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeModal('upload_excel')" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors">
                        <i class="bi bi-x-lg text-sm"></i>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="p-6 space-y-4">
                    <div class="p-4 rounded-xl bg-blue-50/70 border border-blue-200/60 text-xs text-slate-700 leading-relaxed">
                        <div class="flex items-center justify-between mb-3 pb-2 border-b border-blue-200/40">
                            <span class="font-bold text-slate-900">Format Kolom Spreadsheet (.xlsx):</span>
                            <a href="download_template.php?type=siswa" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg shadow-sm transition-colors text-[11px]">
                                <i class="bi bi-download"></i> Unduh Format
                            </a>
                        </div>
                        <ul class="space-y-1 list-disc list-inside text-slate-600">
                            <li><strong class="text-slate-800">Kolom 1:</strong> ID Kelas (Angka: 1, 2, dst)</li>
                            <li><strong class="text-slate-800">Kolom 2:</strong> Kode Jurusan (Misal: RPL-1, AKL-2)</li>
                            <li><strong class="text-slate-800">Kolom 3:</strong> NIS (Nomor Induk Siswa)</li>
                            <li><strong class="text-slate-800">Kolom 4:</strong> Nama Lengkap Siswa</li>
                            <li><strong class="text-slate-800">Kolom 5:</strong> Alamat Email Siswa</li>
                            <li><strong class="text-slate-800">Kolom 6:</strong> Role (siswa / osis)</li>
                        </ul>
                        <p class="mt-2 text-[11px] text-blue-700 font-medium italic">
                            *Setiap siswa baru akan otomatis memperoleh 10 poin kedisiplinan dan password default berupa NIS.
                        </p>
                    </div>

                    <form action="./import_siswa.php" method="post" enctype="multipart/form-data" id="form_upload_excel" class="space-y-3">
                        <label for="file_excel" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Pilih Berkas (.xlsx)</label>
                        <input type="file" class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer border border-slate-200 rounded-xl" id="file_excel" name="file_excel" accept=".xlsx" required>
                    </form>
                </div>

                <!-- Modal Footer -->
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

    <!-- Modal Konfirmasi Keamanan Tingkat Tinggi: Reset Poin Global -->
    <?php if (can_reset_poin()) : ?>
    <div id="modal_reset_poin" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-reset-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="closeModal('modal_reset_poin')"></div>
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-rose-200">
                
                <!-- Modal Header: Danger Zone -->
                <div class="px-6 py-5 border-b border-rose-100 flex items-start justify-between bg-rose-50/70">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl bg-rose-600 text-white flex items-center justify-center font-bold text-lg shrink-0 shadow-md shadow-rose-600/20">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-extrabold text-slate-900 leading-snug" id="modal-reset-title">
                                Konfirmasi Reset Poin & Pembersihan Data
                            </h3>
                            <p class="text-xs text-rose-600 font-bold uppercase tracking-wider mt-0.5">
                                Zona Tindakan Kritis (Admin Only)
                            </p>
                        </div>
                    </div>
                    <button type="button" onclick="closeModal('modal_reset_poin')" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-white/80 transition-colors cursor-pointer">
                        <i class="bi bi-x-lg text-sm"></i>
                    </button>
                </div>

                <div class="p-6 space-y-4">
                    <!-- Warning Banner -->
                    <div class="p-4 rounded-xl bg-rose-50 border border-rose-200/90 text-rose-900 text-xs space-y-2 leading-relaxed">
                        <p class="font-extrabold flex items-center gap-1.5 text-rose-700">
                            <i class="bi bi-shield-slash-fill text-sm"></i>
                            PERHATIAN: Tindakan ini bersifat PERMANEN!
                        </p>
                        <ul class="list-disc pl-4 space-y-1 text-slate-700 font-medium">
                            <li>Seluruh poin kedisiplinan siswa akan di-reset menjadi <strong>10 Poin</strong>.</li>
                            <li>Seluruh riwayat kasus di <strong class="text-rose-700">pelanggaran siswa akan DIHAPUS BERSIH</strong>.</li>
                            <li>Seluruh riwayat <strong class="text-rose-700">prestasi dan berkas bukti dokumen akan DIHAPUS BERSIH</strong>.</li>
                            <li>Tindakan ini <strong>TIDAK DAPAT DIBATALKAN</strong> setelah dieksekusi.</li>
                        </ul>
                    </div>

                    <!-- Safety Form -->
                    <form action="ubah/reset_poin.php" method="post" id="form_reset_poin" class="space-y-4 pt-1">
                        <input type="hidden" name="csrf_token" value="<?= get_csrf_token(); ?>">

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                                1. Ketik frasa konfirmasi di bawah:
                            </label>
                            <div class="p-2 rounded-xl bg-slate-100 border border-slate-200 text-center font-mono font-black text-rose-600 tracking-wider text-xs select-all">
                                RESET-POIN-TAHUNAN
                            </div>
                            <input type="text" id="input_konfirmasi_reset" name="konfirmasi" 
                                   placeholder="Ketik persis: RESET-POIN-TAHUNAN" 
                                   class="w-full mt-2 rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs text-slate-900 font-mono focus:border-rose-600 focus:ring-4 focus:ring-rose-100 outline-none uppercase font-bold" 
                                   required autocomplete="off" oninput="checkResetSafety()">
                        </div>

                        <div>
                            <label for="input_pw_reset" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                                2. Masukkan Kata Sandi Administrator Anda:
                            </label>
                            <input type="password" id="input_pw_reset" name="password_admin" 
                                   placeholder="Konfirmasi password akun login Anda..." 
                                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs text-slate-900 focus:border-rose-600 focus:ring-4 focus:ring-rose-100 outline-none font-medium" 
                                   required autocomplete="off" oninput="checkResetSafety()">
                            <p class="text-[11px] text-slate-600 mt-1">Verifikasi identitas mencegah reset yang tidak disengaja.</p>
                        </div>
                    </form>
                </div>

                <div class="bg-slate-50 px-6 py-4 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5 border-t border-slate-100">
                    <button type="button" onclick="closeModal('modal_reset_poin')" class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-700 text-xs font-semibold hover:bg-slate-100 transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" form="form_reset_poin" id="btn_submit_reset" disabled class="px-5 py-2.5 rounded-xl bg-slate-200 text-slate-400 text-xs font-bold cursor-not-allowed transition-all">
                        <i class="bi bi-trash-fill mr-1"></i> Konfirmasi & Eksekusi Reset
                    </button>
                </div>

            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Footer -->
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
                if (id === 'modal_reset_poin') {
                    document.getElementById('form_reset_poin')?.reset();
                    checkResetSafety();
                }
            }
        }

        // Live check konfirmasi reset poin berbahaya
        function checkResetSafety() {
            const konfirmasi = document.getElementById('input_konfirmasi_reset')?.value.trim();
            const pw = document.getElementById('input_pw_reset')?.value.trim();
            const btn = document.getElementById('btn_submit_reset');
            if (!btn) return;
            
            if (konfirmasi === 'RESET-POIN-TAHUNAN' && pw && pw.length > 0) {
                btn.removeAttribute('disabled');
                btn.className = 'px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-md shadow-rose-600/20 active:scale-[0.99] transition-all cursor-pointer';
            } else {
                btn.setAttribute('disabled', 'disabled');
                btn.className = 'px-5 py-2.5 rounded-xl bg-slate-200 text-slate-400 text-xs font-bold cursor-not-allowed transition-all';
            }
        }

        // AJAX Dynamic Jurusan Selection
=======
    <div id="upload_excel" class="hidden fixed inset-0 z-[100]" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity" onclick="closeModal('upload_excel')"></div>
        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-gray-100">
                    <div class="bg-white px-6 pb-6 pt-8">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-4">
                            <h3 class="text-xl font-serif font-bold text-gray-900">Upload Data Siswa (Excel)</h3>
                            <button type="button" onclick="closeModal('upload_excel')" class="text-gray-400 hover:text-gray-500 focus:outline-none">
                                <i class="bi bi-x-lg text-xl"></i>
                            </button>
                        </div>
                        <div class="mt-4">
                            <div class="mb-4 p-4 rounded-xl bg-blue-50 border border-blue-100 text-sm text-blue-800 leading-relaxed">
                                <div class="flex justify-between items-start mb-2">
                                    <strong>Format Kolom Excel (.xlsx):</strong>
                                    <a href="download_template.php?type=siswa" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 text-white text-xs font-bold rounded-lg hover:bg-blue-700 transition-colors shadow-sm">
                                        <i class="bi bi-download"></i> Download Template
                                    </a>
                                </div>
                                Baris pertama adalah header/judul kolom (akan otomatis diabaikan sistem).<br><br>
                                <ul class="list-disc list-inside">
                                    <li><strong>Kolom 1:</strong> ID Kelas (Angka)</li>
                                    <li><strong>Kolom 2:</strong> Kode Jurusan (Misal : RPL-1)</li>
                                    <li><strong>Kolom 3:</strong> NIS (Angka, misal 12345)</li>
                                    <li><strong>Kolom 4:</strong> Nama Siswa</li>
                                    <li><strong>Kolom 5:</strong> Email</li>
                                    <li><strong>Kolom 6:</strong> Role (siswa / osis)</li>
                                </ul>
                                <p class="mt-2 text-xs italic">*Poin otomatis 100 dan password default sama dengan NIS.</p>
                            </div>
                            <form action="./import_siswa.php" method="post" enctype="multipart/form-data" id="form_upload_excel" class="space-y-4">
                                <div>
                                    <label for="file_excel" class="block text-sm font-semibold text-gray-700 mb-1.5">Pilih File (.xlsx)</label>
                                    <input type="file" class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-blue-100 file:text-blue-700 hover:file:bg-blue-200 cursor-pointer border border-gray-200 rounded-xl transition-colors" id="file_excel" name="file_excel" accept=".xlsx" required>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="bg-gray-50/80 px-6 py-4 sm:flex sm:flex-row-reverse">
                        <button type="submit" form="form_upload_excel" name="upload" class="inline-flex w-full justify-center rounded-xl bg-blue-600 px-6 py-3 text-sm font-bold text-white shadow-sm hover:bg-blue-700 sm:ml-3 sm:w-auto transition-colors">Upload & Import</button>
                        <button type="button" onclick="closeModal('upload_excel')" class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-6 py-3 text-sm font-bold text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">Batal</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Navbar functions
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

        // Modal functions
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            const userMenu = document.getElementById('userMenu');
            if(userMenu) userMenu.classList.add('hidden');
            const mobileMenu = document.getElementById('mobileMenu');
            if(mobileMenu) mobileMenu.classList.add('hidden');
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
            document.body.style.overflow = '';
        }

        // AJAX for Kelas -> Jurusan
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
        $("#kelas").change(function() {
            const id_kelas = $("#kelas").val();
            if(id_kelas !== "") {
                $("#jurusan").removeAttr("disabled");
<<<<<<< HEAD
                $("#jurusan").removeClass("bg-slate-50 disabled:opacity-60 disabled:cursor-not-allowed").addClass("bg-white");
=======
                $("#jurusan").removeClass("bg-gray-50 disabled:opacity-60 disabled:cursor-not-allowed").addClass("bg-white");
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
                
                $.ajax({
                    type: "POST",
                    dataType: "html",
                    url: "./data_lapor.php",
                    data: "kelas=" + id_kelas,
                    success: function(data) {
                        $("#jurusan").html(data);
                    }
                });
            } else {
                $("#jurusan").attr("disabled", "disabled");
<<<<<<< HEAD
                $("#jurusan").addClass("bg-slate-50 disabled:opacity-60 disabled:cursor-not-allowed").removeClass("bg-white");
                $("#jurusan").html('<option value="">Pilih Tingkat Dulu</option>');
=======
                $("#jurusan").addClass("bg-gray-50 disabled:opacity-60 disabled:cursor-not-allowed").removeClass("bg-white");
                $("#jurusan").html('<option value="">Pilih jurusan</option>');
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
            }
        });
    </script>
</body>
<<<<<<< HEAD
</html>
=======
</html>
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
