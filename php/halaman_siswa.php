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
    exit;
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
$id = $_SESSION["id_siswa"] ?? null;

if (!$id) {
    header("Location: ./../index.php");
    exit;
}

$siswa_query = query("SELECT `id_kelas`, `id_jurusan`, `nis`, `nama_siswa`, `email`, `jmlh_poin`, `role`,`foto` FROM siswa WHERE id_siswa = $id");
if (empty($siswa_query)) {
    header("Location: ./logout.php");
    exit;
}

$siswa = $siswa_query[0];
$kelas_query = query("SELECT nama_kelas FROM kelas WHERE id_kelas =" . $siswa["id_kelas"]);
$kelas = !empty($kelas_query) ? $kelas_query[0] : ["nama_kelas" => "-"];

$jurusan_query = query("SELECT nama_jurusan FROM jurusan WHERE id_jurusan = " . $siswa["id_jurusan"]);
$jurusan = !empty($jurusan_query) ? $jurusan_query[0] : ["nama_jurusan" => "-"];

$semua_pelanggaran_siswa = query("SELECT * FROM pelanggaran_siswa WHERE id_pelanggar = $id ORDER BY waktu_pelanggaran DESC");
$pelanggaran_siswa = array_slice($semua_pelanggaran_siswa, 0, 2);
$total_pelanggaran = count($semua_pelanggaran_siswa);
$prestasi_siswa = query("SELECT * FROM prestasi_siswa WHERE id_siswa = $id ORDER BY tgl_prestasi DESC");
$ket_prestasi = query("SELECT * FROM ket_prestasi");

// Handler form tambah prestasi (khusus petugas yang berhak)
if (isset($_POST["tambah_prestasi"])) {
    if (!can_add_prestasi()) {
        echo "<script>
        alert('Akses ditolak! Siswa tidak memiliki izin menambahkan prestasi secara mandiri.');
        document.location.href = 'halaman_siswa.php';
        </script>";
        exit;
    }
    if (tambah_prestasi($_POST, $id) > 0) {
        echo "<script>
        alert('Data prestasi berhasil ditambahkan!');
        document.location.href = 'halaman_siswa.php';
        </script>";
    } else {
        echo "<script>
        alert('Data prestasi gagal ditambahkan!');
        document.location.href = 'halaman_siswa.php';
        </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Siswa | <?= htmlspecialchars($siswa["nama_siswa"]); ?></title>
    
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
            <a href="halaman_siswa.php" class="flex items-center gap-3 group">
                <img src="../img/logosmk12.png" alt="Logo SMKN 12 Jakarta" class="w-9 h-9 object-contain transition-transform group-hover:scale-105">
                <div class="flex flex-col">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">SMK Negeri 12 Jakarta</span>
                    <span class="text-sm font-extrabold tracking-tight text-slate-900 group-hover:text-blue-600 transition-colors">SKORKITA</span>
                </div>
            </a>

            <!-- Menu Desktop -->
            <div class="hidden md:flex items-center gap-1">
                <a href="./halaman_siswa.php" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-900 text-white transition-colors">
                    Portal Siswa
                </a>
                <a href="./riwayat_pelanggaran.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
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
                        <button type="button" onclick="openModal('ganti_email')" class="w-full text-left flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 transition-colors cursor-pointer">
                            <i class="bi bi-envelope text-slate-400"></i> Ganti Email
                        </button>
                        <div class="border-t border-slate-100 my-1"></div>
                        <a href="./logout.php" class="w-full text-left flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-red-600 hover:bg-red-50 transition-colors">
                            <i class="bi bi-box-arrow-right"></i> Keluar
                        </a>
                    </div>
                </div>
            </div>

            <!-- Hamburger Mobile -->
            <div class="md:hidden flex items-center">
                <button type="button" onclick="toggleDropdown('mobileMenu')" class="p-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-lg focus:outline-none">
                    <i class="bi bi-list text-2xl"></i>
                </button>
            </div>
        </div>

        <!-- Panel Mobile -->
        <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-slate-200 px-4 py-3 space-y-1.5">
            <div class="pb-2 border-b border-slate-100 flex flex-col text-xs">
                <span class="font-bold text-slate-900 text-sm"><?= htmlspecialchars($siswa["nama_siswa"]); ?></span>
                <span class="text-slate-500 text-[11px] font-mono mt-0.5">Siswa · <?= htmlspecialchars($kelas["nama_kelas"]); ?></span>
            </div>
            <a href="./halaman_siswa.php" class="block px-3 py-2 rounded-lg text-xs font-bold bg-slate-900 text-white">Portal Siswa</a>
            <a href="./riwayat_pelanggaran.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Riwayat Pelanggaran</a>
            <a href="./ketentuan_siswa.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Ketentuan Tata Tertib</a>
            <button type="button" onclick="openModal('ganti_email')" class="w-full text-left block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Ganti Email</button>
            <div class="border-t border-slate-100 pt-2">
                <a href="./logout.php" class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-bold text-red-600 hover:bg-red-50">
                    <i class="bi bi-box-arrow-right"></i> Keluar
                </a>
            </div>
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="flex-grow max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        <!-- 1. Kartu Profil & Ringkasan Poin -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                
                <!-- Avatar Inisial Siswa -->
                <div class="md:col-span-3 flex justify-center md:justify-start">
                    <div class="relative w-36 h-36 sm:w-40 sm:h-40 rounded-2xl border-2 border-blue-100 bg-blue-50 shadow-inner flex items-center justify-center">
                        <span class="text-4xl sm:text-5xl font-black text-blue-600 tracking-wider">
                            <?= strtoupper(substr($siswa["nama_siswa"], 0, 2)); ?>
                        </span>
                    </div>
                </div>

                <!-- Detail Identitas Siswa -->
                <div class="md:col-span-5 space-y-3 text-center md:text-left">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200/50 mb-1.5">
                            <i class="bi bi-mortarboard-fill"></i> Siswa Aktif
                        </span>
                        <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                            <?= htmlspecialchars($siswa["nama_siswa"]); ?>
                        </h1>
                    </div>

                    <div class="grid grid-cols-2 gap-2 text-xs text-left bg-slate-50/80 p-3 rounded-xl border border-slate-100">
                        <div>
                            <span class="text-slate-400 block font-medium">Nomor Induk (NIS)</span>
                            <span class="font-bold text-slate-800 font-mono text-sm"><?= htmlspecialchars($siswa["nis"]); ?></span>
                        </div>
                        <div>
                            <span class="text-slate-400 block font-medium">Kelas</span>
                            <span class="font-bold text-slate-800 text-sm"><?= htmlspecialchars($kelas["nama_kelas"]); ?></span>
                        </div>
                        <div class="col-span-2 pt-1 border-t border-slate-200/50">
                            <span class="text-slate-400 block font-medium">Jurusan / Kompetensi Keahlian</span>
                            <span class="font-semibold text-slate-800"><?= htmlspecialchars($jurusan["nama_jurusan"]); ?></span>
                        </div>
                        <div class="col-span-2 pt-1 border-t border-slate-200/50 flex items-center justify-between">
                            <span class="text-slate-400 font-medium truncate">Email: <span class="font-semibold text-slate-800"><?= htmlspecialchars($siswa["email"]); ?></span></span>
                            <button type="button" onclick="openModal('ganti_email')" class="text-blue-600 hover:text-blue-800 font-bold text-[11px] shrink-0 cursor-pointer">
                                Ubah
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Widget Poin Siswa (Hanya Poin Anda & Nilai Poin) -->
                <div class="md:col-span-4 bg-slate-900 text-white rounded-2xl p-6 text-center shadow-sm flex flex-col justify-center items-center min-h-[140px]">
                    <span class="text-xs uppercase tracking-wider font-semibold text-slate-400 block mb-1">
                        Poin Anda
                    </span>
                    <span class="text-5xl sm:text-6xl font-extrabold tracking-tight font-mono text-white">
                        <?= $siswa["jmlh_poin"]; ?>
                    </span>
                </div>

            </div>
        </div>

        <!-- 2. Grid Dua Kolom: Prestasi & Pelanggaran -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- Kolom Prestasi -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                                <i class="bi bi-trophy-fill text-sm"></i>
                            </div>
                            <div>
                                <h2 class="text-base font-extrabold text-slate-900 tracking-tight">Prestasi & Penghargaan</h2>
                                <p class="text-[11px] text-slate-500">Catatan pencapaian akademik & non-akademik</p>
                            </div>
                        </div>
                        <span class="text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200/60 px-2.5 py-0.5 rounded-full">
                            <?= count($prestasi_siswa); ?> Data
                        </span>
                    </div>

                    <?php if (!empty($prestasi_siswa)) : ?>
                        <div class="space-y-3">
                            <?php foreach ($prestasi_siswa as $prestasi) : ?>
                                <div class="p-4 rounded-xl border border-slate-100 bg-slate-50/60 hover:bg-white hover:border-slate-200 hover:shadow-sm transition-all">
                                    <div class="flex items-center justify-between gap-2 mb-2">
                                        <span class="text-[11px] font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-md border border-blue-200/50">
                                            <?= date('d M Y', strtotime($prestasi["tgl_prestasi"])); ?>
                                        </span>
                                    </div>
                                    
                                    <?php 
                                    $ket_res = mysqli_query($conn, "SELECT det_prestasi FROM ket_prestasi WHERE id_prestasi = " . intval($prestasi["id_prestasi"]));
                                    $ket = $ket_res ? $ket_res->fetch_assoc() : null;
                                    ?>
                                    <h3 class="text-sm font-bold text-slate-900 mb-2">
                                        <?= htmlspecialchars($ket["det_prestasi"] ?? 'Prestasi Siswa'); ?>
                                    </h3>
                                    
                                    <?php if (!empty($prestasi["bukti"])) : ?>
                                        <a href="../dokumen/<?= htmlspecialchars($prestasi["bukti"]); ?>" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-600 hover:text-blue-800 transition-colors">
                                            <i class="bi bi-file-earmark-check"></i>
                                            <span>Lihat Dokumen Bukti</span>
                                            <i class="bi bi-box-arrow-up-right text-[10px]"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else : ?>
                        <div class="text-center py-10 px-4">
                            <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-slate-100 text-slate-400 mb-3">
                                <i class="bi bi-award text-2xl"></i>
                            </div>
                            <h3 class="text-sm font-bold text-slate-800">Belum Ada Rekam Prestasi</h3>
                            <p class="text-xs text-slate-500 mt-1 max-w-xs mx-auto">
                                Prestasi yang diraih di bidang akademik dan non-akademik akan ditampilkan di sini.
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Kolom Pelanggaran -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-red-50 text-red-600 flex items-center justify-center">
                                <i class="bi bi-exclamation-triangle-fill text-sm"></i>
                            </div>
                            <div>
                                <h2 class="text-base font-extrabold text-slate-900 tracking-tight">Catatan Pelanggaran</h2>
                                <p class="text-[11px] text-slate-500">Monitoring kedisiplinan tata tertib</p>
                            </div>
                        </div>
                        <span class="text-xs font-bold bg-red-50 text-red-700 border border-red-200/60 px-2.5 py-0.5 rounded-full">
                            <?= $total_pelanggaran; ?> Tercatat
                        </span>
                    </div>

                    <?php if (!empty($pelanggaran_siswa)) : ?>
                        <div class="space-y-3">
                            <?php foreach ($pelanggaran_siswa as $plgr) : ?>
                                <div class="p-4 rounded-xl border border-red-100/70 bg-red-50/20 hover:bg-white hover:border-red-200 transition-all">
                                    <div class="flex items-center justify-between gap-2 mb-2">
                                        <span class="text-[11px] font-semibold text-slate-600 bg-slate-100 px-2 py-0.5 rounded-md">
                                            <?= date('d M Y, H:i', strtotime($plgr["waktu_pelanggaran"])); ?> WIB
                                        </span>
                                        <span class="text-xs font-extrabold text-red-700 bg-red-100/80 px-2.5 py-0.5 rounded-full border border-red-200/50">
                                            -<?= intval($plgr["poin_berkurang"]); ?> Poin
                                        </span>
                                    </div>

                                    <div class="mb-2">
                                        <ul class="space-y-1">
                                            <?php
                                            $clean_ids = preg_replace('/[^0-9,]/', '', (string)$plgr["id_pelanggaran"]);
                                            $pelanggaran = !empty($clean_ids) ? query("SELECT det_pelanggaran FROM ket_pelanggaran WHERE id_pelanggaran IN ($clean_ids)") : [];
                                            foreach ($pelanggaran as $det_plgr) :
                                            ?>
                                                <li class="text-xs font-medium text-slate-800 flex items-start gap-1.5">
                                                    <i class="bi bi-dash-circle text-red-500 mt-0.5 shrink-0 text-[11px]"></i>
                                                    <span><?= htmlspecialchars($det_plgr["det_pelanggaran"]); ?></span>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>

                                    <?php
                                    $id_pelapor_esc = mysqli_real_escape_string($conn, (string)$plgr["id_pelapor"]);
                                    if (strlen((string)$plgr["id_pelapor"]) === 5) {
                                        $pelapor_q = mysqli_query($conn, "SELECT nama_siswa FROM siswa WHERE nis = '$id_pelapor_esc'");
                                        $pelapor = ($pelapor_q && $row = $pelapor_q->fetch_assoc()) ? $row["nama_siswa"] : "-";
                                    } else {
                                        $pelapor_q = mysqli_query($conn, "SELECT nama_guru FROM guru_pembina WHERE nip = '$id_pelapor_esc'");
                                        $pelapor = ($pelapor_q && $row = $pelapor_q->fetch_assoc()) ? $row["nama_guru"] : "-";
                                    }
                                    ?>
                                    <div class="pt-2 border-t border-slate-100 flex items-center gap-1.5 text-[11px] text-slate-400" <?= $hide_siswa; ?>>
                                        <i class="bi bi-person-check text-slate-500"></i>
                                        <span>Petugas Pelapor: <strong class="text-slate-700 font-semibold"><?= htmlspecialchars($pelapor); ?></strong></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <?php if ($total_pelanggaran > 2) : ?>
                            <div class="mt-4 pt-3 border-t border-slate-100 text-center">
                                <a href="riwayat_pelanggaran.php" class="inline-flex items-center gap-1.5 text-xs font-bold text-red-600 hover:text-red-800 transition-colors">
                                    <span>Lihat Semua Riwayat (<?= $total_pelanggaran; ?> Pelanggaran)</span>
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        <?php endif; ?>
                    <?php else : ?>
                        <div class="text-center py-10 px-4">
                            <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 mb-3">
                                <i class="bi bi-shield-check text-2xl"></i>
                            </div>
                            <h3 class="text-sm font-bold text-slate-800">Siswa Tertib & Teladan</h3>
                            <p class="text-xs text-slate-500 mt-1 max-w-xs mx-auto">
                                Tidak ada catatan pelanggaran tata tertib. Pertahankan kedisiplinan dan integritas Anda!
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>

    </main>

    <!-- Footer Selaras dengan Halaman Login -->
    <footer class="w-full bg-white border-t border-slate-200/80 py-4 mt-auto">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500 text-center sm:text-left">
            <span class="font-medium text-slate-700">&copy; Copyright 2022, RPL A0204. All rights reserved.</span>
            <span class="text-slate-400">updated 2026, RPL R2809.</span>
        </div>
    </footer>

    <!-- Modal Ganti Email (Satu-satunya modal edit profil yang dipertahankan) -->
    <div id="ganti_email" class="hidden fixed inset-0 z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" onclick="closeModal('ganti_email')"></div>
        <div class="fixed inset-0 z-10 overflow-y-auto flex items-center justify-center p-4">
            <div class="relative w-full max-w-md bg-white rounded-2xl shadow-xl border border-slate-200 p-6 text-left transform transition-all">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                            <i class="bi bi-envelope-fill text-sm"></i>
                        </div>
                        <h3 class="text-base font-extrabold text-slate-900 tracking-tight" id="modal-title">Perbarui Alamat Email</h3>
                    </div>
                    <button type="button" onclick="closeModal('ganti_email')" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                        <i class="bi bi-x-lg text-sm"></i>
                    </button>
                </div>

                <form action="./ubah/ubah_email.php?id=<?= $id; ?>" method="post" id="form_ganti_email" class="mt-4 space-y-4">
                    <div>
                        <label for="email_baru" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Alamat Email Baru <span class="text-red-500">*</span>
                        </label>
                        <input type="email" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all font-medium" 
                               id="email_baru" name="email_baru" required placeholder="nama@email.com" value="<?= htmlspecialchars($siswa['email']); ?>" autocomplete="email">
                        <p class="text-[11px] text-slate-400 mt-1">Pastikan email aktif untuk menerima notifikasi kesiswaan.</p>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                        <button type="button" onclick="closeModal('ganti_email')" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" form="form_ganti_email" name="ganti_email" class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 transition-all shadow-sm cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script Kontrol Interaktif -->
    <script>
        // Dropdown menu toggle
        function toggleDropdown(id) {
            const dropdown = document.getElementById(id);
            document.querySelectorAll('#userMenu, #mobileMenu').forEach(el => {
                if(el.id !== id && !el.classList.contains('hidden')) {
                    el.classList.add('hidden');
                }
            });
            dropdown.classList.toggle('hidden');
        }

        // Tutup dropdown saat klik di luar
        window.addEventListener('click', function(e) {
            if (!e.target.closest('#userMenuContainer') && !e.target.closest('#mobileMenu') && !e.target.closest('button[onclick*="toggleDropdown"]')) {
                document.querySelectorAll('#userMenu, #mobileMenu').forEach(el => {
                    if(!el.classList.contains('hidden')) el.classList.add('hidden');
                });
            }
        });

        // Kontrol Modal
        function openModal(id) {
            const modal = document.getElementById(id);
            if(modal) {
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
            document.querySelectorAll('#userMenu, #mobileMenu').forEach(el => el.classList.add('hidden'));
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            if(modal) {
                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }
    </script>
</body>
</html>
