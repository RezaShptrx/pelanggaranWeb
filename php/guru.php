<?php
session_start();
require 'functions.php';

if (!isset($_SESSION["login"])) {
    header('Location: ./login.php');
    exit;
}

if (!can_view_guru()) {
    header("Location: ./../index.php");
    exit;
}

$user_name = get_logged_in_user_name();
$role_label = get_logged_in_role_label();

$keyword = isset($_GET["keyword"]) ? trim($_GET["keyword"]) : "";
$filter_tipe = isset($_GET["tipe"]) ? trim($_GET["tipe"]) : "semua";

$where_guru = "";
$where_k3 = " WHERE role = 'k3'";
if ($keyword != "") {
    $clean_kw = mysqli_real_escape_string($conn, $keyword);
    $where_guru = " WHERE (nip LIKE '%$clean_kw%' OR nama_guru LIKE '%$clean_kw%')";
    $where_k3 = " WHERE role = 'k3' AND (nis LIKE '%$clean_kw%' OR nama_siswa LIKE '%$clean_kw%')";
}

$guru_list = [];
$k3_list = [];

if ($filter_tipe !== "k3") {
    $guru_list = query("SELECT id_guru AS id, nip AS nip_nis, nama_guru AS nama, email, role, 'guru' AS tipe FROM guru_pembina" . $where_guru . " ORDER BY nama_guru ASC");
}

if ($filter_tipe !== "guru") {
    $k3_list = query("SELECT id_siswa AS id, nis AS nip_nis, nama_siswa AS nama, email, 'k3' AS role, 'siswa_k3' AS tipe FROM siswa" . $where_k3 . " ORDER BY nama_siswa ASC");
}

// Total count data
$total_guru_count = count(query("SELECT id_guru FROM guru_pembina"));
$total_k3_count = count(query("SELECT id_siswa FROM siswa WHERE role = 'k3'"));

// Gabung daftar personil: Guru & Siswa K3
$semua_personel = array_merge($guru_list, $k3_list);
$jumlah_data = count($semua_personel);

if (isset($_POST["tambah"])) {
    if (tambah_guru($_POST) > 0) {
        echo "<script>
              alert('Data guru berhasil ditambahkan!');
              document.location.href = './guru.php';
              </script>";
        exit;
    } else {
        echo "<script>
             alert('Data guru gagal ditambahkan!');
             document.location.href = './guru.php';
             </script>";
        exit;
    }
}

// Pagination setup
$batas = 15;
$halaman = isset($_GET["halaman"]) ? (int)$_GET["halaman"] : 1;
if ($halaman < 1) $halaman = 1;
$halaman_awal = ($halaman > 1) ? ($halaman * $batas) - $batas : 0;
$previous = $halaman - 1;
$next = $halaman + 1;

$total_halaman = ceil($jumlah_data / $batas);
if ($total_halaman < 1) $total_halaman = 1;

$data_guru = array_slice($semua_personel, $halaman_awal, $batas);
$nomor = $halaman_awal + 1;
?>
<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Guru & Pembina — SMKN 12 Jakarta</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" href="../img/logosmk12.png">

    <!-- jQuery for AJAX -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="../js/guru.js"></script>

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
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <!-- Page Header (Unboxed, spacious Swiss layout) -->
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 pb-2 border-b border-slate-200/70">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-bold border border-blue-200/60 mb-2">
                        <i class="bi bi-person-badge-fill text-blue-600"></i>
                        <span>Direktori Pengajar & Pembina</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">Data Guru & Pembina</h1>
                    <p class="text-sm sm:text-base text-slate-500 mt-1 max-w-2xl">
                        Kelola data guru pembina kedisiplinan dan staf administrator SMKN 12 Jakarta.
                    </p>
                </div>

                <!-- Top Quick Actions -->
                <?php if (can_manage_guru()) : ?>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <button onclick="openModal('upload_excel')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-sm shadow-emerald-600/20 active:scale-[0.99] transition-all">
                            <i class="bi bi-file-earmark-excel-fill text-base"></i>
                            <span>Upload Excel</span>
                        </button>
                        <button onclick="openModal('tambah_guru')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-sm shadow-blue-600/20 active:scale-[0.99] transition-all">
                            <i class="bi bi-person-plus-fill text-base"></i>
                            <span>Tambah Guru</span>
                        </button>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Filter & Search Bar Card -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-4 sm:p-5 space-y-3">
                <!-- Filter Tabs: Semua, Guru, Siswa K3 -->
                <div class="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0">
                    <a href="?tipe=semua<?= $keyword !== '' ? '&keyword='.urlencode($keyword) : ''; ?>" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all <?= ($filter_tipe === 'semua') ? 'bg-slate-900 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/80'; ?>">
                        Semua (<?= $total_guru_count + $total_k3_count; ?>)
                    </a>
                    <a href="?tipe=guru<?= $keyword !== '' ? '&keyword='.urlencode($keyword) : ''; ?>" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all <?= ($filter_tipe === 'guru') ? 'bg-slate-900 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/80'; ?>">
                        Guru & Pembina (<?= $total_guru_count; ?>)
                    </a>
                    <a href="?tipe=k3<?= $keyword !== '' ? '&keyword='.urlencode($keyword) : ''; ?>" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all <?= ($filter_tipe === 'k3') ? 'bg-amber-600 text-white shadow-sm' : 'bg-amber-50 text-amber-800 hover:bg-amber-100/80 border border-amber-200/60'; ?>">
                        <i class="bi bi-shield-fill-check"></i>
                        <span>Petugas K3 (<?= $total_k3_count; ?>)</span>
                    </a>
                </div>

                <form action="" method="get" class="flex flex-col sm:flex-row items-center gap-3">
                    <input type="hidden" name="tipe" value="<?= htmlspecialchars($filter_tipe); ?>">
                    <div class="relative flex-grow w-full">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="bi bi-search text-sm"></i>
                        </div>
                        <input type="text" name="keyword" value="<?= htmlspecialchars($keyword); ?>" placeholder="Cari NIP/NIS atau Nama Guru/Petugas K3..." autocomplete="off" class="keyword w-full pl-10 pr-4 py-2.5 text-sm bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all placeholder:text-slate-400">
                    </div>
                    <?php if ($keyword !== "" || $filter_tipe !== "semua") : ?>
                        <a href="./guru.php" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                            Reset Filter
                        </a>
                    <?php endif; ?>
                    <button type="submit" class="hidden">Cari</button>
                </form>
            </div>

            <!-- Table Container (AJAX target: #container_guru) -->
            <div id="container_guru">
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/90 text-slate-600 text-xs font-bold uppercase tracking-wider border-b border-slate-200/90">
                                    <th class="py-3.5 px-4 text-center w-14">No</th>
                                    <th class="py-3.5 px-5">Nama Guru / Petugas K3</th>
                                    <th class="py-3.5 px-4">NIP / NIS</th>
                                    <th class="py-3.5 px-4">Email</th>
                                    <th class="py-3.5 px-4 text-center">Hak Akses / Peran</th>
                                    <th class="py-3.5 px-4 text-center w-36">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                                <?php if (empty($data_guru)) : ?>
                                    <tr>
                                        <td colspan="6" class="py-12 text-center text-slate-400">
                                            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 mb-3">
                                                <i class="bi bi-person-x text-2xl"></i>
                                            </div>
                                            <p class="font-bold text-slate-700">Tidak ada data personil</p>
                                            <p class="text-xs text-slate-400 mt-1">Gunakan kata kunci lain atau ubah filter tab.</p>
                                        </td>
                                    </tr>
                                <?php else : ?>
                                    <?php foreach ($data_guru as $guru_item) : ?>
                                        <?php $is_k3 = (isset($guru_item["tipe"]) && $guru_item["tipe"] === 'siswa_k3'); ?>
                                        <tr class="hover:bg-slate-50/70 transition-colors group">
                                            <td class="py-3.5 px-4 text-center font-semibold text-slate-400 text-xs">
                                                <?= $nomor++; ?>
                                            </td>
                                            <td class="py-3.5 px-5">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-9 h-9 rounded-xl <?= $is_k3 ? 'bg-amber-50 border border-amber-200/80 text-amber-700' : 'bg-blue-50 border border-blue-200/70 text-blue-700'; ?> flex items-center justify-center font-bold text-xs shrink-0">
                                                        <?= strtoupper(substr($guru_item["nama"], 0, 1)); ?>
                                                    </div>
                                                    <div>
                                                        <a href="<?= $is_k3 ? './data_siswa.php?id=' . $guru_item['id'] : './data_guru.php?id=' . $guru_item['id']; ?>" class="font-bold text-slate-900 group-hover:text-blue-600 transition-colors">
                                                            <?= htmlspecialchars($guru_item["nama"]); ?>
                                                        </a>
                                                        <?php if ($is_k3) : ?>
                                                            <span class="text-[11px] font-semibold text-amber-600 block">Siswa Petugas K3</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-3.5 px-4 font-mono text-xs font-semibold text-slate-600">
                                                <?= htmlspecialchars($guru_item["nip_nis"]); ?>
                                                <?php if ($is_k3) : ?>
                                                    <span class="text-[10px] text-slate-400 block font-sans">NIS Siswa</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="py-3.5 px-4 text-xs text-slate-500">
                                                <?= htmlspecialchars($guru_item["email"] ?: '-'); ?>
                                            </td>
                                            <td class="py-3.5 px-4 text-center">
                                                <?php if ($is_k3) : ?>
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200/80">
                                                        <i class="bi bi-shield-fill-check text-amber-500"></i> Siswa K3
                                                    </span>
                                                <?php elseif (strtolower($guru_item["role"]) === 'admin') : ?>
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200/60">
                                                        Admin
                                                    </span>
                                                <?php else : ?>
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200/60">
                                                        <?= htmlspecialchars($guru_item["role"] ?: 'Guru'); ?>
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="py-3.5 px-4 text-center">
                                                <div class="flex items-center justify-center gap-1.5">
                                                    <a href="<?= $is_k3 ? './data_siswa.php?id=' . $guru_item['id'] : './data_guru.php?id=' . $guru_item['id']; ?>" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100 hover:bg-blue-50 text-slate-600 hover:text-blue-600 text-xs font-bold transition-all border border-slate-200/60 hover:border-blue-200" title="Detail">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <?php if (can_manage_guru()) : ?>
                                                        <a href="<?= $is_k3 ? './ubah/ubah_siswa.php?id=' . $guru_item['id'] : './ubah/ubah_guru.php?id=' . $guru_item['id']; ?>" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100 hover:bg-blue-50 text-slate-600 hover:text-blue-600 text-xs font-bold transition-all border border-slate-200/60 hover:border-blue-200" title="Ubah">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        <a href="<?= $is_k3 ? './hapus/hapus_siswa.php?id=' . $guru_item['id'] : './hapus/hapus_guru.php?id=' . $guru_item['id']; ?>" onclick="return confirm('Hapus data <?= $is_k3 ? 'siswa K3' : 'guru'; ?> <?= htmlspecialchars(addslashes($guru_item['nama'])); ?>?')" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 text-xs font-bold transition-all border border-slate-200/60 hover:border-rose-200" title="Hapus">
                                                            <i class="bi bi-trash"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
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
                                Menampilkan halaman <span class="font-bold text-slate-800"><?= $halaman; ?></span> dari <span class="font-bold text-slate-800"><?= $total_halaman; ?></span> (Total <?= $jumlah_data; ?> personil)
                            </p>
                            
                            <nav class="inline-flex items-center gap-1" aria-label="Pagination">
                                <a <?php if ($halaman > 1) { echo "href='?halaman=$previous$query_string'"; } ?> class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200 bg-white text-xs font-bold <?= ($halaman <= 1) ? 'text-slate-300 pointer-events-none' : 'text-slate-600 hover:bg-slate-100'; ?> transition-colors">
                                    <i class="bi bi-chevron-left"></i>
                                </a>
                                
                                <?php for ($i = 1; $i <= $total_halaman; $i++) : ?>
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

    <!-- Modal Tambah Guru -->
    <div id="tambah_guru" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-guru-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" onclick="closeModal('tambah_guru')"></div>
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-200">
                <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-lg border border-blue-200/60">
                            <i class="bi bi-person-plus-fill"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900" id="modal-guru-title">Tambah Guru / Pembina</h3>
                            <p class="text-xs text-slate-500">Daftarkan akun pendidik baru</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeModal('tambah_guru')" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors">
                        <i class="bi bi-x-lg text-sm"></i>
                    </button>
                </div>

                <div class="p-6">
                    <form action="" method="post" id="form_tambah_guru" class="space-y-4">
                        <div>
                            <label for="nip" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">NIP / NUPTK</label>
                            <input type="number" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all placeholder:text-slate-400 font-mono" id="nip" placeholder="18 digit NIP / 16 digit NUPTK" name="nip" required autocomplete="off">
                        </div>

                        <div>
                            <label for="nama" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nama Lengkap & Gelar</label>
                            <input type="text" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all placeholder:text-slate-400 font-medium" id="nama" name="nama" required placeholder="Contoh: Drs. H. Ahmad Fauzi, M.Pd" autocomplete="off">
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Alamat Email</label>
                            <input type="email" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all placeholder:text-slate-400" id="email" name="email" required placeholder="guru@smkn12jakarta.sch.id" autocomplete="off">
                        </div>

                        <div>
                            <label for="role" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Hak Akses (Role)</label>
                            <select name="role" id="role" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all cursor-pointer font-medium">
                                <option value="Guru">Guru / Pembina Kedisiplinan</option>
                                <option value="admin">Administrator Sistem</option>
                            </select>
                        </div>
                    </form>
                </div>

                <div class="bg-slate-50 px-6 py-4 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5 border-t border-slate-100">
                    <button type="button" onclick="closeModal('tambah_guru')" class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-100 transition-colors">
                        Batal
                    </button>
                    <button type="submit" form="form_tambah_guru" name="tambah" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-sm shadow-blue-500/20 transition-all">
                        Simpan Guru
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Upload Excel Guru -->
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
                            <h3 class="text-base font-bold text-slate-900" id="modal-excel-title">Import Data Guru (Excel)</h3>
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
                            <a href="download_template.php?type=guru" class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg shadow-sm transition-colors text-[11px]">
                                <i class="bi bi-download"></i> Unduh Format
                            </a>
                        </div>
                        <ul class="space-y-1 list-disc list-inside text-slate-600">
                            <li><strong class="text-slate-800">Kolom 1:</strong> NIP / NUPTK</li>
                            <li><strong class="text-slate-800">Kolom 2:</strong> Nama Guru & Gelar</li>
                            <li><strong class="text-slate-800">Kolom 3:</strong> Email Guru</li>
                            <li><strong class="text-slate-800">Kolom 4:</strong> Role (Guru / admin)</li>
                        </ul>
                        <p class="mt-2 text-[11px] text-blue-700 italic font-medium">
                            *Password awal otomatis sama dengan NIP.
                        </p>
                    </div>

                    <form action="./import_guru.php" method="post" enctype="multipart/form-data" id="form_upload_excel" class="space-y-3">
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
    </script>
</body>
</html>
