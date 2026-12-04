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
    $role_label = "Pengurus OSIS";
}

if (isset($_SESSION["k3"])) {
    $role_label = "Petugas K3";
}

if (isset($_SESSION["siswa"])) {
    $hide_siswa = "hidden";
    $link = "./data_siswa.php?id=" . $_SESSION["id_siswa"];
    $username = $_SESSION["nis"];
    $role_label = "Siswa";
} else {
    $hide_siswa = "";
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

// Hak akses terpusat:
$can_manage_roles = can_manage_siswa();
$can_add_prestasi = can_add_prestasi();
$can_delete_records = can_delete_pelanggaran();

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
if (isset($_SESSION["siswa"])) {
    $own_id = intval($_SESSION["id_siswa"] ?? 0);
    if ($id !== $own_id) {
        header("Location: ./data_siswa.php?id=" . $own_id);
        exit;
    }
}
if ($id <= 0) {
    header("Location: ./siswa.php");
    exit;
}

$siswa_query = query("SELECT `id_kelas`, `id_jurusan`, `nis`, `nama_siswa`, `email`, `jmlh_poin`, `role`, `foto` FROM siswa WHERE id_siswa = $id");
if (empty($siswa_query)) {
    header("Location: ./siswa.php");
    exit;
}
$siswa = $siswa_query[0];

$kelas_q = query("SELECT nama_kelas FROM kelas WHERE id_kelas =" . intval($siswa["id_kelas"]));
$kelas = !empty($kelas_q) ? $kelas_q[0]["nama_kelas"] : "-";

$jurusan_q = query("SELECT nama_jurusan, kode_jurusan FROM jurusan WHERE id_jurusan = " . intval($siswa["id_jurusan"]));
$jurusan = !empty($jurusan_q) ? $jurusan_q[0]["nama_jurusan"] : "-";
$kode_jurusan = !empty($jurusan_q) ? $jurusan_q[0]["kode_jurusan"] : "";

$pelanggaran_siswa = query("SELECT * FROM pelanggaran_siswa WHERE id_pelanggar = $id ORDER BY waktu_pelanggaran DESC");
$prestasi_siswa = query("SELECT * FROM prestasi_siswa WHERE id_siswa = $id ORDER BY tgl_prestasi DESC");
$ket_prestasi = query("SELECT * FROM ket_prestasi ORDER BY poin_prestasi DESC");

// User display name for navbar
$user_name = get_logged_in_user_name();
$role_label = get_logged_in_role_label();

// Data orang tua
$query_ortu = query("SELECT * FROM orang_tua WHERE id_siswa = $id");
$ortu = !empty($query_ortu) ? $query_ortu[0] : [
    "nama_orang_tua" => "-",
    "nomor_whatsapp" => "-"
];

if (isset($_POST["tambah_prestasi"])) {
    if (!$can_add_prestasi) {
        echo "<script>
        alert('Akses ditolak! Role OSIS tidak memiliki hak akses untuk menambahkan prestasi.');
        document.location.href = 'data_siswa.php?id=" . $id . "';
        </script>";
        exit;
    }
    if (tambah_prestasi($_POST, $id) > 0) {
        echo "<script>
        alert('Prestasi berhasil ditambahkan!');
        document.location.href = 'data_siswa.php?id=" . $id . "';
        </script>";
        exit;
    } else {
        echo "<script>
        alert('Gagal menambahkan prestasi! Periksa kembali dokumen yang diunggah.');
        document.location.href = 'data_siswa.php?id=" . $id . "';
        </script>";
        exit;
    }
}

$jmlh_poin = intval($siswa["jmlh_poin"]);
if ($jmlh_poin >= 10) {
    $poin_status = "Sangat Baik (Teladan)";
    $poin_color = "text-emerald-700 bg-emerald-50 border-emerald-200/80";
} elseif ($jmlh_poin >= 7) {
    $poin_status = "Baik (Terpantau)";
    $poin_color = "text-blue-700 bg-blue-50 border-blue-200/80";
} elseif ($jmlh_poin >= 3) {
    $poin_status = "Peringatan Kedisiplinan";
    $poin_color = "text-amber-700 bg-amber-50 border-amber-200/80";
} elseif ($jmlh_poin >= 0) {
    $poin_status = "Rawan Pemanggilan Orang Tua";
    $poin_color = "text-rose-700 bg-rose-50 border-rose-200/80";
} else {
    $poin_status = "Status: Drop Out";
    $poin_color = "text-white bg-rose-600 border-rose-700";
}
?>
<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Siswa: <?= htmlspecialchars($siswa["nama_siswa"]); ?> — SMKN 12</title>
    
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
                            <span class="inline-block mt-0.5 px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 text-[10px] font-bold border border-blue-200/60"><?= $role_label; ?></span>
                        </div>
                        <a href="#" onclick="openModal('ganti_pw')" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 transition-colors" <?= $guru; ?><?= $admin; ?>>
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
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <!-- Breadcrumbs & Quick Back -->
            <div class="flex items-center justify-between">
                <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                    <a href="../index.php" class="hover:text-blue-600 transition-colors">Beranda</a>
                    <i class="bi bi-chevron-right text-[10px] text-slate-400"></i>
                    <a href="./siswa.php" class="hover:text-blue-600 transition-colors">Data Siswa</a>
                    <i class="bi bi-chevron-right text-[10px] text-slate-400"></i>
                    <span class="text-slate-900 font-bold truncate max-w-[200px]"><?= htmlspecialchars($siswa["nama_siswa"]); ?></span>
                </nav>
                <a href="./siswa.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-slate-200/90 text-slate-700 hover:bg-slate-100 text-xs font-bold transition-all shadow-sm">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali ke Daftar</span>
                </a>
            </div>

            <!-- Student Profile Hero Card (Spacious Swiss layout) -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8">
                <div class="flex flex-col lg:flex-row gap-8 items-start">
                    
                    <!-- Student Avatar Initial -->
                    <div class="w-full sm:w-auto flex flex-col items-center shrink-0">
                        <div class="w-40 h-40 sm:w-48 sm:h-48 rounded-2xl bg-blue-50 border border-blue-200/90 flex items-center justify-center shadow-inner">
                            <span class="text-4xl sm:text-5xl font-black text-blue-600 tracking-wider">
                                <?= strtoupper(substr($siswa["nama_siswa"], 0, 2)); ?>
                            </span>
                        </div>
                        <div class="mt-3 flex items-center gap-2">
                            <?php if (strtolower($siswa["role"]) === "osis") : ?>
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-indigo-50 text-indigo-700 border border-indigo-200">
                                    Pengurus OSIS
                                </span>
                            <?php elseif (strtolower($siswa["role"]) === "k3") : ?>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-amber-50 text-amber-800 border border-amber-200">
                                    <i class="bi bi-shield-fill-check text-amber-600"></i> Petugas K3
                                </span>
                            <?php else : ?>
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-slate-100 text-slate-700 border border-slate-200">
                                    Siswa Reguler
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Student Information & Point Card -->
                    <div class="flex-grow space-y-6 w-full">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                            <div>
                                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                                    <?= htmlspecialchars($siswa["nama_siswa"]); ?>
                                </h1>
                                <p class="text-xs sm:text-sm text-slate-500 font-mono mt-1">
                                    NIS: <span class="font-bold text-slate-800"><?= htmlspecialchars($siswa["nis"]); ?></span> • Kelas <?= htmlspecialchars($kelas); ?> (<?= htmlspecialchars($kode_jurusan); ?>)
                                </p>
                            </div>

                            <!-- Poin Score Box -->
                            <div class="flex items-center gap-3 px-5 py-3 rounded-2xl border <?= $poin_color; ?> shrink-0">
                                <div>
                                    <p class="text-[10px] uppercase font-bold tracking-wider opacity-80">Akumulasi Poin</p>
                                    <p class="text-2xl sm:text-3xl font-black leading-none mt-0.5">
                                        <?= ($jmlh_poin < 0) ? 'D.O' : $jmlh_poin; ?>
                                    </p>
                                </div>
                                <div class="text-right pl-3 border-l border-current/20">
                                    <span class="text-xs font-bold block"><?= $poin_status; ?></span>
                                    <span class="text-[10px] opacity-75">Batas DO: &lt; 0 Poin</span>
                                </div>
                            </div>
                        </div>

                        <!-- Detail Information Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 text-xs">
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/60">
                                <span class="text-slate-600 font-bold uppercase tracking-wider block mb-1">Jurusan</span>
                                <span class="font-bold text-slate-900 text-sm"><?= htmlspecialchars($jurusan); ?></span>
                            </div>
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/60">
                                <span class="text-slate-600 font-bold uppercase tracking-wider block mb-1">Email Siswa</span>
                                <span class="font-bold text-slate-900 text-sm truncate block"><?= htmlspecialchars($siswa["email"] ?: '-'); ?></span>
                            </div>
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/60">
                                <span class="text-slate-600 font-bold uppercase tracking-wider block mb-1">Orang Tua / Wali</span>
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-slate-900 text-sm truncate"><?= htmlspecialchars($ortu["nama_orang_tua"]); ?></span>
                                    <?php if ($ortu["nomor_whatsapp"] !== '-' && !empty($ortu["nomor_whatsapp"])) : ?>
                                        <?php
                                        $wa_num = preg_replace('/[^0-9]/', '', $ortu["nomor_whatsapp"]);
                                        $wa_num = preg_replace('/^0/', '62', $wa_num);
                                        ?>
                                        <a href="https://wa.me/<?= htmlspecialchars($wa_num); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 hover:bg-emerald-100 font-bold transition-colors">
                                            <i class="bi bi-whatsapp"></i> Chat
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Action Toolbar -->
                        <div class="flex flex-wrap items-center gap-2.5 pt-2" <?= $hide_siswa; ?>>
                            <?php if ($can_add_prestasi) : ?>
                                <button onclick="openModal('tambah_prestasi')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm shadow-blue-500/20 active:scale-[0.99] transition-all">
                                    <i class="bi bi-award-fill"></i> Tambah Prestasi
                                </button>
                            <?php endif; ?>

                            <?php if ($can_manage_roles) : ?>
                                <a href="./ubah/ubah_siswa.php?id=<?= $id; ?>" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all border border-slate-200/80">
                                    <i class="bi bi-pencil-fill"></i> Ubah Data
                                </a>
                                <?php if (strtolower($siswa["role"]) === "siswa") : ?>
                                    <a href="./ubah/ubah_role.php?role=siswa&sk=<?= $id; ?>" onclick="return confirm('Promosikan siswa ini menjadi pengurus OSIS?')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold border border-emerald-200/80 transition-all">
                                        <i class="bi bi-shield-check"></i> Jadikan OSIS
                                    </a>
                                <?php elseif (strtolower($siswa["role"]) === "osis") : ?>
                                    <a href="./ubah/ubah_role.php?role=osis&sk=<?= $id; ?>" onclick="return confirm('Kembalikan role menjadi siswa reguler?')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold border border-slate-200/80 transition-all">
                                        <i class="bi bi-person"></i> Jadikan Siswa Reguler
                                    </a>
                                <?php elseif (strtolower($siswa["role"]) === "k3") : ?>
                                    <a href="./ubah/ubah_role.php?role=k3&sk=<?= $id; ?>" onclick="return confirm('Kembalikan role K3 menjadi siswa reguler?')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold border border-slate-200/80 transition-all">
                                        <i class="bi bi-person"></i> Kembalikan ke Siswa Reguler
                                    </a>
                                <?php endif; ?>
                                <a href="./hapus/hapus_siswa.php?id=<?= $id; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data siswa ini secara permanen?')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold border border-rose-200/80 transition-all">
                                    <i class="bi bi-trash-fill"></i> Hapus Siswa
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Two-Column Stack: Prestasi & Pelanggaran -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                
                <!-- Section 1: Catatan Prestasi Siswa -->
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden flex flex-col">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/60 flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-sm border border-blue-200/60">
                                <i class="bi bi-trophy-fill"></i>
                            </div>
                            <h2 class="font-bold text-slate-900 text-base">Prestasi & Penghargaan</h2>
                        </div>
                        <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200/60">
                            <?= count($prestasi_siswa); ?> Catatan
                        </span>
                    </div>

                    <div class="p-6 flex-grow space-y-4">
                        <?php if (!empty($prestasi_siswa)) : ?>
                            <?php foreach ($prestasi_siswa as $prestasi) : ?>
                                <?php 
                                $det_res = mysqli_query($conn, "SELECT det_prestasi, poin_prestasi FROM ket_prestasi WHERE id_prestasi = " . intval($prestasi["id_prestasi"]));
                                $det_q = $det_res ? $det_res->fetch_assoc() : null;
                                $det_text = $det_q ? $det_q["det_prestasi"] : "Prestasi Siswa";
                                $poin_bonus = $det_q ? $det_q["poin_prestasi"] : "0";
                                ?>
                                <div class="p-4 rounded-xl border border-slate-200/90 bg-white hover:border-blue-300 transition-all relative">
                                    <div class="flex items-start justify-between gap-3 mb-2">
                                        <div class="flex items-center gap-2">
                                            <span class="px-2.5 py-0.5 rounded-md bg-blue-50 text-blue-700 font-bold text-xs border border-blue-200/60">
                                                +<?= $poin_bonus; ?> Poin
                                            </span>
                                            <span class="text-xs font-semibold text-slate-600">
                                                <?= date('d M Y', strtotime($prestasi["tgl_prestasi"])); ?>
                                            </span>
                                        </div>
                                        <?php if ($can_delete_records) : ?>
                                            <div>
                                                <a href="hapus/hapus_prestasiSiswa.php?id_prestasi=<?= $prestasi["id_prestasi_siswa"]; ?>&id_siswa=<?= $id; ?>" onclick="return confirm('Hapus catatan prestasi ini?')" class="w-7 h-7 rounded-lg flex items-center justify-center text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="Hapus Prestasi">
                                                    <i class="bi bi-trash text-xs"></i>
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <h3 class="font-bold text-slate-900 text-sm mb-3">
                                        <?= htmlspecialchars($det_text); ?>
                                    </h3>
                                    <?php if (!empty($prestasi["bukti"])) : ?>
                                        <a href="../dokumen/<?= $prestasi["bukti"]; ?>" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-600 hover:text-blue-800 transition-colors">
                                            <i class="bi bi-file-earmark-check"></i>
                                            <span>Lihat Bukti Sertifikat</span>
                                            <i class="bi bi-box-arrow-up-right text-[10px]"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <div class="py-12 text-center text-slate-400">
                                <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                    <i class="bi bi-award text-2xl"></i>
                                </div>
                                <p class="font-bold text-slate-700 text-sm">Belum ada riwayat prestasi</p>
                                <p class="text-xs text-slate-400 mt-1">Siswa ini belum memiliki catatan penghargaan atau prestasi.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Section 2: Catatan Pelanggaran Siswa -->
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden flex flex-col">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/60 flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center font-bold text-sm border border-rose-200/60">
                                <i class="bi bi-exclamation-triangle-fill"></i>
                            </div>
                            <h2 class="font-bold text-slate-900 text-base">Riwayat Pelanggaran</h2>
                        </div>
                        <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-rose-50 text-rose-700 border border-rose-200/60">
                            <?= count($pelanggaran_siswa); ?> Kasus
                        </span>
                    </div>

                    <div class="p-6 flex-grow space-y-4">
                        <?php if (!empty($pelanggaran_siswa)) : ?>
                            <?php foreach ($pelanggaran_siswa as $plgr) : ?>
                                <?php
                                if (strlen($plgr["id_pelapor"]) === 5) {
                                    $p_res = mysqli_query($conn, "SELECT nama_siswa FROM siswa WHERE nis = '" . mysqli_real_escape_string($conn, $plgr["id_pelapor"]) . "'");
                                    $pelapor = ($p_res && $row = mysqli_fetch_assoc($p_res)) ? $row["nama_siswa"] : "OSIS (" . $plgr["id_pelapor"] . ")";
                                } else {
                                    $p_res = mysqli_query($conn, "SELECT nama_guru FROM guru_pembina WHERE nip = '" . mysqli_real_escape_string($conn, $plgr["id_pelapor"]) . "'");
                                    $pelapor = ($p_res && $row = mysqli_fetch_assoc($p_res)) ? $row["nama_guru"] : "Guru (" . $plgr["id_pelapor"] . ")";
                                }
                                ?>
                                <div class="p-4 rounded-xl border border-slate-200/90 bg-white hover:border-rose-300 transition-all relative">
                                    <div class="flex items-start justify-between gap-3 mb-2">
                                        <div class="flex items-center gap-2">
                                            <span class="px-2.5 py-0.5 rounded-md bg-rose-50 text-rose-700 font-bold text-xs border border-rose-200/60">
                                                -<?= $plgr["poin_berkurang"]; ?> Poin
                                            </span>
                                            <span class="text-xs font-semibold text-slate-600">
                                                <?= date('d M Y, H:i', strtotime($plgr["waktu_pelanggaran"])); ?> WIB
                                            </span>
                                        </div>
                                        <?php if ($can_delete_records) : ?>
                                            <div>
                                                <a href="hapus/hapus_plgrSiswa.php?id_plgr=<?= $plgr["id_pelanggaran_siswa"]; ?>&id_siswa=<?= $id; ?>&poin=<?= $plgr["poin_berkurang"]; ?>" onclick="return confirm('Hapus riwayat pelanggaran ini dan pulihkan poin siswa?')" class="w-7 h-7 rounded-lg flex items-center justify-center text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="Hapus Kasus Pelanggaran">
                                                    <i class="bi bi-trash text-xs"></i>
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <ul class="space-y-1 mb-3 text-xs text-slate-800">
                                        <?php
                                        $id_plgr = $plgr["id_pelanggaran"];
                                        $clean_ids = preg_replace('/[^0-9,]/', '', $id_plgr);
                                        if (!empty($clean_ids)) {
                                            $pelanggaran_items = query("SELECT det_pelanggaran FROM ket_pelanggaran WHERE id_pelanggaran IN ($clean_ids)");
                                            foreach ($pelanggaran_items as $item) :
                                        ?>
                                            <li class="flex items-start gap-1.5 font-medium">
                                                <i class="bi bi-dash text-rose-500 font-bold"></i>
                                                <span><?= htmlspecialchars($item["det_pelanggaran"]); ?></span>
                                            </li>
                                        <?php 
                                            endforeach;
                                        }
                                        ?>
                                    </ul>
                                    <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-600 font-medium">
                                        <span>Dilaporkan oleh: <strong class="text-slate-800 font-bold"><?= htmlspecialchars($pelapor); ?></strong></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <div class="py-12 text-center text-slate-400">
                                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-3">
                                    <i class="bi bi-shield-check text-2xl"></i>
                                </div>
                                <p class="font-bold text-slate-700 text-sm">Siswa Berperilaku Baik</p>
                                <p class="text-xs text-slate-400 mt-1">Belum ada catatan pelanggaran tata tertib sekolah.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>

        </div>
    </main>

    <!-- Modal Tambah Prestasi -->
    <div id="tambah_prestasi" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-pres-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" onclick="closeModal('tambah_prestasi')"></div>
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-200">
                <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-lg border border-blue-200/60">
                            <i class="bi bi-award-fill"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900" id="modal-pres-title">Tambah Prestasi Siswa</h3>
                            <p class="text-xs text-slate-500">Catat sertifikat atau piagam lomba siswa</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeModal('tambah_prestasi')" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors">
                        <i class="bi bi-x-lg text-sm"></i>
                    </button>
                </div>

                <div class="p-6">
                    <form action="" method="post" enctype="multipart/form-data" id="form_tambah_prestasi" class="space-y-4">
                        <div>
                            <label for="prestasi" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Kategori / Nama Prestasi</label>
                            <select name="prestasi" id="prestasi" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all cursor-pointer font-medium" required>
                                <option value="">-- Pilih Kategori Prestasi --</option>
                                <?php foreach ($ket_prestasi as $prestasi) : ?>
                                    <option value="<?= $prestasi["id_prestasi"]; ?>">
                                        <?= htmlspecialchars($prestasi["det_prestasi"]); ?> (+<?= $prestasi["poin_prestasi"]; ?> Poin)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label for="tgl_lomba" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Tanggal Perolehan</label>
                            <input type="date" id="tgl_lomba" name="tgl_prestasi" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all font-medium" required value="<?= date('Y-m-d'); ?>">
                        </div>

                        <div>
                            <label for="bukti" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Unggah Berkas Bukti (PDF / JPG / PNG)</label>
                            <input type="file" id="bukti" name="dok" class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer border border-slate-200 rounded-xl" required>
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

    <!-- Modal Ganti Password -->
    <div id="ganti_pw" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-pw-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" onclick="closeModal('ganti_pw')"></div>
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-200">
                <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <h3 class="text-base font-bold text-slate-900" id="modal-pw-title">Ganti Password Siswa</h3>
                    <button type="button" onclick="closeModal('ganti_pw')" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors">
                        <i class="bi bi-x-lg text-sm"></i>
                    </button>
                </div>
                <div class="p-6">
                    <form action="./ubah/ubah_password.php?id=<?= $id; ?>" method="post" id="form_ganti_pw" class="space-y-4">
                        <input type="hidden" name="username" value="<?= htmlspecialchars($siswa["nis"]); ?>">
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

    <!-- Modal Ganti Foto -->
    <div id="ganti_foto" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-foto-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" onclick="closeModal('ganti_foto')"></div>
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-200">
                <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <h3 class="text-base font-bold text-slate-900" id="modal-foto-title">Perbarui Foto Profil</h3>
                    <button type="button" onclick="closeModal('ganti_foto')" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors">
                        <i class="bi bi-x-lg text-sm"></i>
                    </button>
                </div>
                <div class="p-6">
                    <form action="./ubah/ubah_foto.php?id=<?= $id; ?>" method="post" enctype="multipart/form-data" id="form_ganti_foto" class="space-y-4">
                        <div>
                            <label for="foto_baru" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Pilih Foto Baru</label>
                            <input type="file" class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer border border-slate-200 rounded-xl" id="foto_baru" name="foto" required>
                        </div>
                    </form>
                </div>
                <div class="bg-slate-50 px-6 py-4 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5 border-t border-slate-100">
                    <button type="button" onclick="closeModal('ganti_foto')" class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-100 transition-colors">Batal</button>
                    <button type="submit" form="form_ganti_foto" name="ganti" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-sm shadow-blue-500/20 transition-all">Unggah Foto</button>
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
            }
        }
    </script>
</body>
</html>
