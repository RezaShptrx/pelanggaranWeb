<?php
session_start();

if (!isset($_SESSION["login"])) {
    header('Location: ./login.php');
    exit;
}

<<<<<<< HEAD
if (isset($_SESSION["admsis"])) {
    $admin = "hidden";
    $pelapor = $_SESSION["nis"];
    $role_label = "Administrator Siswa";
} else {
    $admin = "";
}

if (isset($_SESSION["admgr"])) {
    $admin = "hidden";
    $pelapor = $_SESSION["nip"];
    $role_label = "Administrator Guru";
}

if (isset($_SESSION["guru"])) {
    $guru = "hidden";
    $pelapor = $_SESSION["nip"];
    $role_label = "Guru / Pembina";
=======
if (isset($_SESSION["guru"])) {
    $guru = "hidden";
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
} else {
    $guru = "";
}

if (isset($_SESSION["osis"])) {
    $osis = "hidden";
<<<<<<< HEAD
    $pelapor = $_SESSION["nis"];
    $role_label = "Pengurus OSIS";
=======
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
} else {
    $osis = "";
}

<<<<<<< HEAD
if (isset($_SESSION["k3"])) {
    $k3 = "hidden";
    $pelapor = $_SESSION["nis"];
    $role_label = "Petugas K3";
} else {
    $k3 = "";
}

if (isset($_SESSION["siswa"])) {
    header("Location: ./data_siswa.php?id=" . $_SESSION["id_siswa"]);
    exit;
}

if (!isset($role_label)) {
    $role_label = "Petugas";
}

require 'functions.php';

// Ambil nama lengkap pengguna untuk navbar
$user_name = get_logged_in_user_name();
$role_label = get_logged_in_role_label();

$pelanggaran_siswa_all = query("SELECT * FROM pelanggaran_siswa");
$kosong = empty($pelanggaran_siswa_all);

if (isset($_POST["tgl_plgr"]) && !empty($_POST["tanggal"])) {
    $raw_tgl = trim($_POST["tanggal"]);
    $tgl_plgr = preg_match('/^\d{4}-\d{2}-\d{2}$/', $raw_tgl) ? $raw_tgl : date("Y-m-d");
} else {
    $tgl_plgr = date("Y-m-d");
}

$clean_tgl = mysqli_real_escape_string($conn, $tgl_plgr);
$plgr_siswa = query("SELECT * FROM pelanggaran_siswa WHERE DATE(waktu_pelanggaran) = '$clean_tgl' OR waktu_pelanggaran LIKE '$clean_tgl%' ORDER BY id_pelanggaran_siswa DESC");
?>
<!DOCTYPE html>
<html lang="id" class="h-full">
=======
if (isset($_SESSION["siswa"])) {
    header("Location: ./php/data_siswa.php?id=" . $_SESSION["id_siswa"]);
}

include('./functions.php');

$pelanggaran_siswa = query("SELECT * FROM pelanggaran_siswa");
if (empty($pelanggaran_siswa)) {
    $kosong = true;
}

if (isset($_POST["tgl_plgr"])) {
    $tgl_plgr = $_POST["tanggal"];
    $plgr_siswa = query("SELECT * FROM pelanggaran_siswa WHERE waktu_pelanggaran = '$tgl_plgr'");
} else {
    $tgl_plgr = date("Y-m-d");
    $plgr_siswa = query("SELECT * FROM pelanggaran_siswa WHERE waktu_pelanggaran = '$tgl_plgr'");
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
    <title>Rekap Laporan Pelanggaran | Skorkita SMKN 12 Jakarta</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" type="image/png" href="../img/logosmk12.png">

    <!-- Tailwind CSS CDN -->
=======
    <title>Laporan Pelanggaran | OSIS SMKN 12 JAKARTA</title>
    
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
                <a href="./guru.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors <?= can_view_guru() ? '' : 'hidden'; ?>">
                    Data Guru
                </a>
                <a href="./ktnpelanggaran.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
                    Ketentuan
                </a>
                <a href="./laporan.php" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-900 text-white transition-colors">
                    Rekap Laporan
                </a>

                <!-- User Dropdown -->
                <div class="relative ml-2" id="userMenuContainer">
                    <button type="button" onclick="toggleDropdown()" class="inline-flex items-center gap-2 pl-2.5 pr-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-800 transition-all focus:outline-none focus:ring-2 focus:ring-blue-600/20 cursor-pointer">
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
            <a href="../index.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Beranda</a>
            <a href="./siswa.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Data Siswa</a>
            <a href="./guru.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50 <?= can_view_guru() ? '' : 'hidden'; ?>">Data Guru</a>
            <a href="./ktnpelanggaran.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Ketentuan</a>
            <a href="./laporan.php" class="block px-3 py-2 rounded-lg text-xs font-bold bg-slate-900 text-white">Rekap Laporan</a>
            <a href="./logout.php" class="block px-3 py-2 text-xs font-bold text-red-600 hover:bg-red-50 rounded-lg">
                <i class="bi bi-box-arrow-right mr-1"></i> Keluar
            </a>
        </div>
    </header>

    <!-- Konten Utama (Lega & Terbuka) -->
    <main class="flex-grow w-full max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-8 sm:py-10 space-y-6">

        <!-- Header Halaman & Filter Tanggal -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200/50 mb-2">
                        <i class="bi bi-file-earmark-bar-graph"></i> Monitoring Harian
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Rekap Laporan Pelanggaran
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Pilih tanggal untuk meninjau rekapan laporan masuk dan ekspor surat pemanggilan resmi (PDF).
                    </p>
                </div>

                <!-- Form Filter Tanggal & Export PDF -->
                <div class="flex flex-wrap items-center gap-3">
                    <form action="" method="post" class="flex items-center gap-2 bg-slate-50 border border-slate-200/80 p-1.5 rounded-xl">
                        <input type="date" id="tanggal" name="tanggal" value="<?= htmlspecialchars($tgl_plgr); ?>" 
                               class="px-3 py-1.5 text-xs bg-white border border-slate-200 rounded-lg text-slate-800 font-semibold focus:outline-none focus:ring-2 focus:ring-blue-600/20 cursor-pointer" required>
                        <button type="submit" name="tgl_plgr" 
                                class="px-3.5 py-1.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-lg transition-colors cursor-pointer flex items-center gap-1.5">
                            <i class="bi bi-search text-[10px]"></i>
                            <span>Filter</span>
                        </button>
                    </form>

                    <?php if (!$kosong && !empty($plgr_siswa)) : ?>
                        <button type="button" onclick="openModal('modal_preview_pdf')" 
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition-all shadow-sm cursor-pointer">
                            <i class="bi bi-file-earmark-pdf-fill"></i>
                            <span>Export PDF</span>
                        </button>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Ringkasan Info Filter -->
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <span>Tanggal yang ditampilkan: <strong class="text-slate-800 font-semibold"><?= date("d F Y", strtotime($tgl_plgr)); ?></strong></span>
                <span class="text-slate-600 font-bold"><?= count($plgr_siswa); ?> Pelanggaran Ditemukan</span>
            </div>
        </div>

        <!-- Tabel Rekap Pelanggaran -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
            <?php if (empty($plgr_siswa)) : ?>
                <div class="text-center py-16 px-4">
                    <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-slate-50 border border-slate-200/70 text-slate-400 mb-3">
                        <i class="bi bi-inbox text-2xl"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-800">Tidak Ada Laporan Pelanggaran</h3>
                    <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">
                        Tidak ada laporan pelanggaran yang tercatat pada tanggal <?= date("d M Y", strtotime($tgl_plgr)); ?>.
                    </p>
                </div>
            <?php else : ?>
                <!-- Tabel Desktop -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold text-slate-600 uppercase tracking-wider">
                                <th class="py-3.5 px-6 text-center w-16">No</th>
                                <th class="py-3.5 px-6 w-36">Waktu</th>
                                <th class="py-3.5 px-6 w-52">Nama Siswa</th>
                                <th class="py-3.5 px-6">Pelanggaran</th>
                                <th class="py-3.5 px-6 text-center w-28">Poin</th>
                                <th class="py-3.5 px-6 w-44">Petugas Pelapor</th>
                                <?php if (can_delete_pelanggaran()) : ?>
                                    <th class="py-3.5 px-6 text-center w-24">Aksi</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            <?php $nomor = 1; ?>
                            <?php foreach ($plgr_siswa as $plgr) : ?>
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="py-3.5 px-6 text-center font-mono text-slate-400"><?= $nomor++; ?></td>
                                    <td class="py-3.5 px-6 font-mono text-slate-600 font-medium">
                                        <?= date("d M Y", strtotime($plgr["waktu_pelanggaran"])); ?>
                                    </td>
                                    <td class="py-3.5 px-6">
                                        <?php 
                                        $nama_q = mysqli_query($conn, "SELECT nama_siswa, nis FROM siswa WHERE id_siswa = " . intval($plgr["id_pelanggar"])); 
                                        $nama_data = $nama_q ? $nama_q->fetch_assoc() : null;
                                        ?>
                                        <a href="data_siswa.php?id=<?= $plgr["id_pelanggar"]; ?>" class="font-bold text-slate-900 hover:text-blue-600 transition-colors block">
                                            <?= htmlspecialchars($nama_data["nama_siswa"] ?? 'Siswa'); ?>
                                        </a>
                                        <span class="text-[10px] text-slate-400 font-mono">NIS: <?= htmlspecialchars($nama_data["nis"] ?? '-'); ?></span>
                                    </td>
                                    <td class="py-3.5 px-6">
                                        <?php 
                                        $id_pelanggaran = $plgr["id_pelanggaran"];
                                        $pelanggaran_items = query("SELECT det_pelanggaran FROM ket_pelanggaran WHERE id_pelanggaran in ($id_pelanggaran)");
                                        ?>
                                        <ul class="space-y-1">
                                            <?php foreach ($pelanggaran_items as $data) : ?>
                                                <li class="flex items-start gap-1.5 text-slate-800 font-medium">
                                                    <i class="bi bi-dash-circle text-red-500 text-[10px] mt-0.5 shrink-0"></i>
                                                    <span><?= htmlspecialchars($data["det_pelanggaran"]); ?></span>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </td>
                                    <td class="py-3.5 px-6 text-center">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-mono font-extrabold bg-red-50 text-red-700 border border-red-200/60">
                                            -<?= intval($plgr["poin_berkurang"]); ?> Poin
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-6 text-slate-600">
                                        <?php 
                                        $id_pelapor = $plgr["id_pelapor"];
                                        if (strlen($id_pelapor) === 5) {
                                             $pelapor_q = mysqli_query($conn, "SELECT nama_siswa FROM siswa WHERE nis = '" . mysqli_real_escape_string($conn, $id_pelapor) . "'");
                                             $pelapor_nama = $pelapor_q && ($r = $pelapor_q->fetch_assoc()) ? $r["nama_siswa"] : $id_pelapor;
                                        } else {
                                             $pelapor_q = mysqli_query($conn, "SELECT nama_guru FROM guru_pembina WHERE nip = '" . mysqli_real_escape_string($conn, $id_pelapor) . "'");
                                             $pelapor_nama = $pelapor_q && ($r = $pelapor_q->fetch_assoc()) ? $r["nama_guru"] : $id_pelapor;
                                        }
                                        ?>
                                        <span class="font-semibold text-slate-800 text-xs"><?= htmlspecialchars($pelapor_nama); ?></span>
                                        <span class="text-[10px] text-slate-400 block font-mono"><?= htmlspecialchars($id_pelapor); ?></span>
                                    </td>
                                    <?php if (can_delete_pelanggaran()) : ?>
                                        <td class="py-3.5 px-6 text-center">
                                            <a href="hapus/hapus_plgrSiswa.php?id_plgr=<?= $plgr["id_pelanggaran_siswa"]; ?>&id_siswa=<?= $plgr["id_pelanggar"]; ?>&redirect=laporan" onclick="return confirm('Batalkan kasus pelanggaran ini dan pulihkan poin siswa?')" class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition-all border border-rose-200/60" title="Hapus Pelanggaran">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Kartu Mobile -->
                <div class="md:hidden divide-y divide-slate-100">
                    <?php $nomor = 1; ?>
                    <?php foreach ($plgr_siswa as $plgr) : ?>
                        <?php 
                        $nama_q = mysqli_query($conn, "SELECT nama_siswa, nis FROM siswa WHERE id_siswa = " . intval($plgr["id_pelanggar"])); 
                        $nama_data = $nama_q ? $nama_q->fetch_assoc() : null;
                        ?>
                        <div class="p-4 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-[11px] font-mono text-slate-400">#<?= $nomor++; ?> · <?= date("d M Y", strtotime($plgr["waktu_pelanggaran"])); ?></span>
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-mono font-extrabold bg-red-50 text-red-700 border border-red-200/60">
                                    -<?= intval($plgr["poin_berkurang"]); ?> Poin
                                </span>
                            </div>
                            <a href="data_siswa.php?id=<?= $plgr["id_pelanggar"]; ?>" class="font-bold text-slate-900 text-sm block">
                                <?= htmlspecialchars($nama_data["nama_siswa"] ?? 'Siswa'); ?>
                            </a>
                            <?php 
                            $id_pelanggaran = $plgr["id_pelanggaran"];
                            $pelanggaran_items = query("SELECT det_pelanggaran FROM ket_pelanggaran WHERE id_pelanggaran in ($id_pelanggaran)");
                            ?>
                            <ul class="space-y-1 text-xs">
                                <?php foreach ($pelanggaran_items as $data) : ?>
                                    <li class="flex items-start gap-1 text-slate-700">
                                        <i class="bi bi-dash text-red-500"></i>
                                        <span><?= htmlspecialchars($data["det_pelanggaran"]); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <?php if (can_delete_pelanggaran()) : ?>
                                <div class="pt-2 border-t border-slate-100 flex justify-end">
                                    <a href="hapus/hapus_plgrSiswa.php?id_plgr=<?= $plgr["id_pelanggaran_siswa"]; ?>&id_siswa=<?= $plgr["id_pelanggar"]; ?>&redirect=laporan" onclick="return confirm('Batalkan kasus pelanggaran ini dan pulihkan poin siswa?')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold border border-rose-200/60">
                                        <i class="bi bi-trash"></i> Hapus Kasus
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </main>

    <!-- Modal Preview PDF -->
    <?php if (!$kosong && !empty($plgr_siswa)) : ?>
    <div id="modal_preview_pdf" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-preview-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" onclick="closeModal('modal_preview_pdf')"></div>
        <div class="flex min-h-full items-center justify-center p-3 sm:p-6 text-center">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all w-full max-w-5xl border border-slate-200 flex flex-col max-h-[92vh]">
                
                <!-- Modal Header -->
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/80">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-red-50 text-red-600 flex items-center justify-center font-bold">
                            <i class="bi bi-file-earmark-pdf-fill text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900" id="modal-preview-title">
                                Pratinjau Laporan Pelanggaran (PDF)
                            </h3>
                            <p class="text-xs text-slate-500 font-mono mt-0.5">
                                Tanggal: <?= date('d F Y', strtotime($tgl_plgr)); ?> • <?= count($plgr_siswa); ?> Pelanggaran
                            </p>
                        </div>
                    </div>
                    <button type="button" onclick="closeModal('modal_preview_pdf')" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer">
                        <i class="bi bi-x-lg text-sm"></i>
                    </button>
                </div>

                <!-- Modal Body (Embedded PDF Viewer) -->
                <div class="p-3 sm:p-6 flex-grow overflow-hidden bg-slate-100/50 flex flex-col">
                    <iframe id="pdfPreviewFrame" 
                            src="export_pdf.php?tanggal=<?= urlencode($tgl_plgr); ?>" 
                            class="w-full h-[62vh] rounded-xl border border-slate-200/80 bg-white shadow-inner" 
                            title="Pratinjau PDF"></iframe>
                </div>

                <!-- Modal Footer -->
                <div class="bg-white px-6 py-4 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 border-t border-slate-100">
                    <span class="text-xs text-slate-500 hidden sm:inline">
                        <i class="bi bi-info-circle mr-1 text-slate-400"></i>Periksa isi dokumen sebelum mengunduh.
                    </span>
                    <div class="flex items-center justify-end gap-2.5">
                        <button type="button" onclick="closeModal('modal_preview_pdf')" class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-700 text-xs font-semibold hover:bg-slate-50 transition-colors cursor-pointer">
                            Tutup
                        </button>
                        <a href="export_pdf.php?tanggal=<?= urlencode($tgl_plgr); ?>" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all border border-slate-200 cursor-pointer">
                            <i class="bi bi-box-arrow-up-right"></i>
                            <span>Buka di Tab Baru</span>
                        </a>
                        <a href="export_pdf.php?tanggal=<?= urlencode($tgl_plgr); ?>&download=1" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition-all shadow-sm shadow-red-500/20 cursor-pointer">
                            <i class="bi bi-download"></i>
                            <span>Unduh PDF</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Footer Selaras -->
    <footer class="w-full bg-white border-t border-slate-200/80 py-4 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500 text-center sm:text-left">
            <span class="font-medium text-slate-700">&copy; Copyright 2022, RPL A0204. All rights reserved.</span>
            <span class="text-slate-400">updated 2026, RPL R2809.</span>
        </div>
    </footer>

    <!-- Script Navbar & Modal -->
    <script>
        function toggleDropdown() {
            document.getElementById('userMenu')?.classList.toggle('hidden');
        }
        function toggleMobileMenu() {
            document.getElementById('mobileMenu')?.classList.toggle('hidden');
        }
        window.addEventListener('click', function(e) {
            if (!document.getElementById('userMenuContainer')?.contains(e.target)) {
                document.getElementById('userMenu')?.classList.add('hidden');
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
=======
    <style>
        .custom-scrollbar::-webkit-scrollbar {
            height: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f5f9; 
            border-radius: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1; 
            border-radius: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8; 
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8; 
        }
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
                        <img src="./../img/logosmk12.png" alt="Logo" class="w-full h-full object-contain">
                    </div>
                    <span class="font-serif font-bold text-2xl tracking-wide text-gray-900 group-hover:text-primary transition-colors">OSIS SMKN 12</span>
                </a>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="../index.php" class="text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors py-2 px-1">Beranda</a>
                    <a href="./siswa.php" class="text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors py-2 px-1">Siswa</a>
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
            <a href="./siswa.php" class="block px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-50 font-medium">Siswa</a>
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
                                <i class="bi bi-journal-text text-xl"></i>
                            </div>
                            <h2 class="font-serif text-3xl font-bold text-gray-900 mb-2">Laporan Pelanggaran</h2>
                            <p class="text-gray-500">Daftar riwayat pelanggaran tata tertib siswa.</p>
                        </div>
                        
                        <!-- Actions -->
                        <div class="flex flex-col sm:flex-row gap-3">
                            <!-- Search Form -->
                            <form action="" method="post" class="flex flex-col sm:flex-row items-end sm:items-center gap-3 bg-white p-2 rounded-2xl border border-gray-200 shadow-sm">
                                <div class="flex items-center w-full">
                                    <label for="tanggal" class="text-sm font-semibold text-gray-600 pl-3 pr-2 hidden sm:block whitespace-nowrap">Tanggal:</label>
                                    <input type="date" id="tanggal" name="tanggal" value="<?= $tgl_plgr; ?>" class="w-full sm:w-auto px-3 py-2 text-sm border-none bg-transparent focus:ring-0 text-gray-700 font-medium cursor-pointer" required>
                                </div>
                                <button type="submit" name="tgl_plgr" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-primary text-gray-900 font-bold hover:bg-secondary transition-colors focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
                                    <i class="bi bi-search"></i> Cari
                                </button>
                            </form>
                            
                            <?php if (!isset($kosong) && !empty($plgr_siswa)) : ?>
                            <form action="export_pdf.php" method="post" target="_blank" class="flex">
                                <input type="hidden" name="tanggal" value="<?= $tgl_plgr; ?>">
                                <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-red-600 text-white font-bold hover:bg-red-700 transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-red-600 focus:ring-offset-2 whitespace-nowrap">
                                    <i class="bi bi-file-earmark-pdf-fill"></i> Export PDF
                                </button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Table Body -->
                <div class="p-8">
                    <div id="laporan">
                        <?php if (isset($kosong) || empty($plgr_siswa)) : ?>
                            <div class="text-center py-16 px-4 border border-dashed border-gray-200 rounded-2xl bg-gray-50/50">
                                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-white shadow-sm border border-gray-100 text-gray-300 mb-4">
                                    <i class="bi bi-inbox text-4xl"></i>
                                </div>
                                <h4 class="text-xl font-bold text-gray-900 mb-2">Tidak Ada Data</h4>
                                <p class="text-gray-500">Tidak ada pelanggaran yang tercatat pada tanggal tersebut.</p>
                            </div>
                        <?php else : ?>
                            <div class="overflow-x-auto custom-scrollbar border border-gray-100 rounded-2xl">
                                <table class="w-full text-left border-collapse whitespace-nowrap">
                                    <thead>
                                        <tr class="bg-gray-50/80 text-gray-600 text-sm border-b border-gray-100">
                                            <th class="py-4 px-5 font-bold tracking-wider uppercase text-center w-16">No</th>
                                            <th class="py-4 px-5 font-bold tracking-wider uppercase">Tanggal</th>
                                            <th class="py-4 px-5 font-bold tracking-wider uppercase">Nama Pelanggar</th>
                                            <th class="py-4 px-5 font-bold tracking-wider uppercase min-w-[300px]">Pelanggaran</th>
                                            <th class="py-4 px-5 font-bold tracking-wider uppercase text-center">Poin</th>
                                            <th class="py-4 px-5 font-bold tracking-wider uppercase">Petugas</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100 bg-white">
                                        <?php $nomor = 1; ?>
                                        <?php foreach ($plgr_siswa as $plgr) : ?>
                                            <tr class="hover:bg-gray-50/50 transition-colors group">
                                                <td class="py-4 px-5 text-sm text-gray-500 text-center font-medium"><?= $nomor++; ?></td>
                                                <td class="py-4 px-5 text-sm text-gray-600 font-medium"><?= date("d M Y", strtotime($plgr["waktu_pelanggaran"])); ?></td>
                                                <td class="py-4 px-5">
                                                    <?php $nama = mysqli_query($conn, "SELECT nama_siswa FROM siswa WHERE id_siswa = " . $plgr["id_pelanggar"])->fetch_assoc(); ?>
                                                    <span class="text-sm font-bold text-gray-900 group-hover:text-primary transition-colors"><?= $nama["nama_siswa"]; ?></span>
                                                </td>
                                                <td class="py-4 px-5 whitespace-normal">
                                                    <?php $id_pelanggaran = $plgr["id_pelanggaran"]; ?>
                                                    <?php $pelanggaran = query("SELECT det_pelanggaran FROM ket_pelanggaran WHERE id_pelanggaran in ($id_pelanggaran)"); ?>
                                                    <ul class="list-disc list-inside space-y-1">
                                                        <?php foreach ($pelanggaran as $data) : ?>
                                                            <li class="text-sm text-gray-600 leading-relaxed"><?= $data["det_pelanggaran"]; ?></li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                </td>
                                                <td class="py-4 px-5 text-center">
                                                    <span class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-red-50 text-red-700 text-xs font-bold ring-1 ring-inset ring-red-600/10">
                                                        -<?= $plgr["poin_berkurang"]; ?>
                                                    </span>
                                                </td>
                                                <td class="py-4 px-5 text-sm text-gray-500">
                                                    <?php $id_pelapor = $plgr["id_pelapor"]; ?>
                                                    <?php if (strlen($id_pelapor) === 5) : ?>
                                                        <?php $pelapor = mysqli_query($conn, "SELECT nama_siswa FROM siswa WHERE nis = $id_pelapor")->fetch_assoc(); ?>
                                                        <?= $pelapor["nama_siswa"]; ?>
                                                    <?php else : ?>
                                                        <?php $pelapor = mysqli_query($conn, "SELECT nama_guru FROM guru_pembina WHERE nip = $id_pelapor")->fetch_assoc(); ?>
                                                        <?= $pelapor["nama_guru"]; ?>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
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
                        <img src="./../img/logosmk12.png" alt="Logo" class="w-12 h-12 object-contain">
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
    </script>
</body>
</html>
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
