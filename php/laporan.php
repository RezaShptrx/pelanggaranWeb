<?php
session_start();

if (!isset($_SESSION["login"])) {
    header('Location: ./login.php');
    exit;
}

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
} else {
    $guru = "";
}

if (isset($_SESSION["osis"])) {
    $osis = "hidden";
    $pelapor = $_SESSION["nis"];
    $role_label = "Pengurus OSIS";
} else {
    $osis = "";
}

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
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Laporan Pelanggaran | Skorkita SMKN 12 Jakarta</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" type="image/png" href="../img/logosmk12.png">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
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
                                        $clean_ids = preg_replace('/[^0-9,]/', '', (string)$plgr["id_pelanggaran"]);
                                        $pelanggaran_items = !empty($clean_ids) ? query("SELECT det_pelanggaran FROM ket_pelanggaran WHERE id_pelanggaran IN ($clean_ids)") : [];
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
                            $clean_ids = preg_replace('/[^0-9,]/', '', (string)$plgr["id_pelanggaran"]);
                            $pelanggaran_items = !empty($clean_ids) ? query("SELECT det_pelanggaran FROM ket_pelanggaran WHERE id_pelanggaran IN ($clean_ids)") : [];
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
