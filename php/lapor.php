<?php
session_start();

if (!isset($_SESSION["login"])) {
    header('Location: ./login.php');
    exit;
}

if (isset($_SESSION["admsis"])) {
    $admin = "hidden";
<<<<<<< HEAD
    $pelapor = $_SESSION["nis"];
    $role_label = "Administrator Siswa";
=======
    $pelapor =  $_SESSION["nis"];
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
} else {
    $admin = "";
}

if (isset($_SESSION["admgr"])) {
    $admin = "hidden";
<<<<<<< HEAD
    $pelapor = $_SESSION["nip"];
    $role_label = "Administrator Guru";
=======
    $pelapor =  $_SESSION["nip"];
} else {
    $admin = "";
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
}

if (isset($_SESSION["guru"])) {
    $guru = "hidden";
    $pelapor = $_SESSION["nip"];
<<<<<<< HEAD
    $role_label = "Guru / Pembina";
=======
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
} else {
    $guru = "";
}

if (isset($_SESSION["osis"])) {
    $osis = "hidden";
    $pelapor = $_SESSION["nis"];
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

// Hak akses: OSIS dilarang menambahkan prestasi (khusus Guru, Admin, Petugas K3)
$can_add_prestasi = !isset($_SESSION["osis"]) && !isset($_SESSION["siswa"]);

require 'functions.php';

// Ambil nama lengkap pengguna untuk navbar
$user_name = get_logged_in_user_name();
$role_label = get_logged_in_role_label();

$kelas_sekolah = query("SELECT * FROM kelas");

// Ambil ketentuan pelanggaran & kelompokkan berdasarkan jenis
$pelanggaran_list = query("SELECT * FROM ket_pelanggaran ORDER BY jenis_pelanggaran, poin_pelanggaran ASC");
$grouped_pelanggaran = [];
foreach ($pelanggaran_list as $plgr) {
    $jenis = ucwords($plgr["jenis_pelanggaran"]);
    $grouped_pelanggaran[$jenis][] = $plgr;
}

// Ambil ketentuan prestasi
$ket_prestasi_list = query("SELECT * FROM ket_prestasi ORDER BY poin_prestasi DESC");

// Default mode aktif
$active_mode = (isset($_GET["mode"]) && $_GET["mode"] === 'prestasi' && $can_add_prestasi) ? 'prestasi' : 'pelanggaran';

// ==========================================
// 1. PROSES SUBMIT PELANGGARAN
// ==========================================
if (isset($_POST["submit_pelanggaran"])) {
    if (!empty($_POST["kelas"]) && !empty($_POST["jurusan"]) && !empty($_POST["nama"]) && $_POST["nama"] !== "0" && !empty($_POST["pelanggaran"]) && !in_array("0", $_POST["pelanggaran"])) {
        if (lapor($_POST, $pelapor) > 0) {
            echo "<script>
                    alert('Laporan pelanggaran berhasil disimpan!');
                    document.location.href = '../index.php';
                  </script>";
            exit;
        } else {
            echo "<script>
                    alert('Gagal menyimpan laporan pelanggaran!');
                    document.location.href = './lapor.php';
                  </script>";
            exit;
        }
    } else {
        echo "<script>
                alert('Semua data siswa dan rincian pelanggaran wajib diisi!');
                document.location.href = './lapor.php';
              </script>";
        exit;
    }
}

// ==========================================
// 2. PROSES SUBMIT PRESTASI (DENGAN BUKTI)
// ==========================================
if (isset($_POST["submit_prestasi"])) {
    if (!$can_add_prestasi) {
        echo "<script>
                alert('Akses ditolak! Role OSIS tidak memiliki hak akses untuk menambahkan prestasi.');
                document.location.href = './lapor.php';
              </script>";
        exit;
    }
    if (!empty($_POST["kelas"]) && !empty($_POST["jurusan"]) && !empty($_POST["nama"]) && $_POST["nama"] !== "0" && !empty($_POST["prestasi"]) && !empty($_POST["tgl_prestasi"])) {
        if (empty($_FILES["dok"]["name"])) {
            echo "<script>
                    alert('Gagal! Bukti prestasi (dokumen/sertifikat) wajib diunggah.');
                    document.location.href = './lapor.php?mode=prestasi';
                  </script>";
            exit;
        } else {
            $id_siswa = intval($_POST["nama"]);
            if (tambah_prestasi($_POST, $id_siswa) > 0) {
                echo "<script>
                        alert('Prestasi siswa berhasil dicatat dan poin berhasil ditambahkan!');
                        document.location.href = '../index.php';
                      </script>";
                exit;
            } else {
                echo "<script>
                        alert('Gagal mencatat prestasi! Pastikan format file bukti valid (PDF, DOCX, DOC, JPG, PNG).');
                        document.location.href = './lapor.php?mode=prestasi';
                      </script>";
                exit;
            }
        }
    } else {
        echo "<script>
                alert('Semua data siswa, rincian prestasi, tanggal, dan file bukti wajib diisi!');
                document.location.href = './lapor.php?mode=prestasi';
              </script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id" class="h-full">
=======
if (isset($_SESSION["siswa"])) {
    header("Location: ./data_siswa.php?id=" . $_SESSION["id_siswa"]);
}


require 'functions.php';

$kelas_sekolah = query("SELECT * FROM kelas");
$ket_pelanggaran_keterlambatan = query("SELECT * FROM ket_pelanggaran WHERE jenis_pelanggaran='keterlambatan'");
$ket_pelanggaran_pakaian = query("SELECT * FROM ket_pelanggaran WHERE jenis_pelanggaran='pakaian'");
$ket_pelanggaran_upacara = query("SELECT * FROM ket_pelanggaran WHERE jenis_pelanggaran='upacara'");
$ket_pelanggaran_media_elektronik = query("SELECT * FROM ket_pelanggaran WHERE jenis_pelanggaran='media elektronik'");
$ket_pelanggaran_aksesoris = query("SELECT * FROM ket_pelanggaran WHERE jenis_pelanggaran='aksesoris'");
$ket_pelanggaran_kehadiran = query("SELECT * FROM ket_pelanggaran WHERE jenis_pelanggaran='kehadiran'");
$ket_pelanggaran_lingkungan_sekolah = query("SELECT * FROM ket_pelanggaran WHERE jenis_pelanggaran='lingkungan sekolah'");
$ket_pelanggaran_mencuri = query("SELECT * FROM ket_pelanggaran WHERE jenis_pelanggaran='mencuri'");
$ket_pelanggaran_merokok = query("SELECT * FROM ket_pelanggaran WHERE jenis_pelanggaran='merokok'");
$ket_pelanggaran_pornografi = query("SELECT * FROM ket_pelanggaran WHERE jenis_pelanggaran='pornografi'");
$ket_pelanggaran_senjata_tajam = query("SELECT * FROM ket_pelanggaran WHERE jenis_pelanggaran='senjata tajam'");
$ket_pelanggaran_perkelahian = query("SELECT * FROM ket_pelanggaran WHERE jenis_pelanggaran='perkelahian / tawuran'");
$ket_pelanggaran_narkoba = query("SELECT * FROM ket_pelanggaran WHERE jenis_pelanggaran='narkoba / miras'");
$ket_pelanggaran_kepribadian = query("SELECT * FROM ket_pelanggaran WHERE jenis_pelanggaran='kepribadian'");

if (isset($_POST["submit"])) {
    if (!empty($_POST["kelas"]) && !empty($_POST["jurusan"]) && !in_array("0", $_POST["pelanggaran"]) && $_POST["nama"] !== "0") {
        if (lapor($_POST, $pelapor) > 0) {
            echo "<script>
                        alert('Berhasil membuat laporan!');
                        document.location.href = '../index.php';
                        </script>";
        } else {
            echo "<script>
                        alert('Gagal membuat laporan!');
                        document.location.href = '../index.php';
                        </script>";
            // echo mysqli_error($conn);
        }
    } else {
        echo "<script>
              alert('Semua input wajib diisi!');
              document.location.href = './lapor.php';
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
    <title>Input Laporan Siswa | Skorkita SMKN 12 Jakarta</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" type="image/png" href="../img/logosmk12.png">

    <!-- Tailwind CSS CDN -->
=======
    <title>Lapor | OSIS SMKN 12 JAKARTA</title>
    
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
    <!-- jQuery untuk AJAX dropdown kelas & jurusan -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>
<body class="bg-slate-50 text-slate-900 font-sans antialiased min-h-full flex flex-col justify-between selection:bg-blue-600 selection:text-white">

    <!-- Header Navigasi Selaras dengan Index -->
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
                <a href="./laporan.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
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
            <a href="./laporan.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Rekap Laporan</a>
            <a href="./logout.php" class="block px-3 py-2 text-xs font-bold text-red-600 hover:bg-red-50 rounded-lg">
                <i class="bi bi-box-arrow-right mr-1"></i> Keluar
            </a>
        </div>
    </header>

    <!-- Konten Utama (Spacious & Clean Layout) -->
    <main class="flex-grow w-full max-w-5xl mx-auto px-4 sm:px-8 py-8 sm:py-12 space-y-8">

        <!-- Header Halaman -->
        <div class="space-y-3 text-center sm:text-left">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200/60 text-xs font-bold w-fit">
                <i class="bi bi-pencil-square"></i>
                Layanan Pencatatan Terpadu
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                Input Laporan Siswa
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 max-w-2xl leading-relaxed">
                Pilih mode pelaporan untuk mencatat pengurangan poin akibat pelanggaran tata tertib, atau apresiasi penambahan poin dengan melampirkan bukti prestasi.
            </p>
        </div>

        <!-- Mode Switcher (Pelanggaran vs Prestasi) -->
        <div class="bg-slate-200/70 p-1.5 rounded-2xl flex items-center gap-1.5 max-w-md" role="tablist">
            <button type="button" id="tab-btn-pelanggaran" onclick="switchMode('pelanggaran')" role="tab"
                    class="flex-1 py-2 px-4 rounded-xl text-xs font-bold transition-all cursor-pointer flex items-center justify-center gap-2 <?= $active_mode === 'pelanggaran' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'; ?>">
                <i class="bi bi-exclamation-triangle-fill <?= $active_mode === 'pelanggaran' ? 'text-amber-500' : 'text-slate-400'; ?>"></i>
                <span>Pelanggaran Siswa</span>
            </button>

            <?php if ($can_add_prestasi) : ?>
                <button type="button" id="tab-btn-prestasi" onclick="switchMode('prestasi')" role="tab"
                        class="flex-1 py-2 px-4 rounded-xl text-xs font-bold transition-all cursor-pointer flex items-center justify-center gap-2 <?= $active_mode === 'prestasi' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'; ?>">
                    <i class="bi bi-trophy-fill <?= $active_mode === 'prestasi' ? 'text-blue-600' : 'text-slate-400'; ?>"></i>
                    <span>Prestasi Siswa</span>
                </button>
            <?php else : ?>
                <div class="flex-1 py-2 px-4 rounded-xl text-xs font-semibold text-slate-400 flex items-center justify-center gap-1.5 cursor-not-allowed select-none bg-slate-100/60" title="Role OSIS tidak memiliki hak akses mencatat prestasi siswa">
                    <i class="bi bi-lock-fill text-slate-400 text-xs"></i>
                    <span>Prestasi (Guru / K3)</span>
                </div>
            <?php endif; ?>
        </div>

        <!-- Form Terpadu -->
        <form method="POST" enctype="multipart/form-data" id="formLapor" class="space-y-6">

            <!-- BAGIAN 1: PEMILIHAN DATA SISWA (Bersama) -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8 space-y-5">
                <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                    <span class="flex items-center justify-center w-6 h-6 rounded-lg bg-blue-50 text-blue-700 text-xs font-extrabold">1</span>
                    <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-900">Pilih Identitas Siswa</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <!-- Dropdown Kelas -->
                    <div>
                        <label for="kelas" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Tingkat Kelas <span class="text-red-500">*</span>
                        </label>
                        <select name="kelas" id="kelas" required
                                class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-300 rounded-xl text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all font-medium cursor-pointer">
                            <option value="">-- Pilih Kelas --</option>
                            <?php foreach ($kelas_sekolah as $k) : ?>
                                <option value="<?= $k["id_kelas"]; ?>"><?= htmlspecialchars($k["nama_kelas"]); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Dropdown Jurusan (AJAX Dependent) -->
                    <div>
                        <label for="jurusan" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Jurusan <span class="text-red-500">*</span>
                        </label>
                        <select name="jurusan" id="jurusan" required disabled
                                class="w-full px-3.5 py-2.5 text-sm bg-slate-100 border border-slate-200 rounded-xl text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all font-medium cursor-not-allowed">
                            <option value="">Pilih kelas dahulu</option>
                        </select>
                    </div>

                    <!-- Dropdown Nama Siswa (AJAX Dependent) -->
                    <div>
                        <label for="nama" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Nama Siswa <span class="text-red-500">*</span>
                        </label>
                        <select name="nama" id="nama" required disabled
                                class="w-full px-3.5 py-2.5 text-sm bg-slate-100 border border-slate-200 rounded-xl text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all font-medium cursor-not-allowed">
                            <option value="0">Pilih jurusan dahulu</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- ==========================================
                 BAGIAN 2A: DETAIL PELANGGARAN
            =========================================== -->
            <div id="section-pelanggaran" class="<?= $active_mode === 'pelanggaran' ? '' : 'hidden'; ?> bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8 space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <span class="flex items-center justify-center w-6 h-6 rounded-lg bg-red-50 text-red-700 text-xs font-extrabold">2</span>
                        <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-900">Rincian Pelanggaran Tata Tertib</h2>
                    </div>

                    <button type="button" onclick="tambahPelanggaran()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-100 hover:bg-slate-200/80 text-slate-700 transition-colors cursor-pointer">
                        <i class="bi bi-plus-lg"></i>
                        <span>Tambah Pelanggaran</span>
                    </button>
                </div>

                <div id="listPelanggaran" class="space-y-4">
                    <!-- Item Pelanggaran 1 -->
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-2 rule-entry" id="entry_plgr_1">
                        <div class="flex items-center justify-between">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                                Pelanggaran #1
                            </label>
                        </div>
                        <select name="pelanggaran[]" class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-white border border-slate-300 rounded-xl text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all font-medium cursor-pointer" required>
                            <option value="0">-- Pilih Jenis Pelanggaran --</option>
                            <?php foreach ($grouped_pelanggaran as $kategori => $items) : ?>
                                <optgroup label="[<?= htmlspecialchars($kategori); ?>]">
                                    <?php foreach ($items as $item) : ?>
                                        <option value="<?= $item["id_pelanggaran"]; ?>">
                                            <?= htmlspecialchars($item["det_pelanggaran"]); ?> (-<?= $item["poin_pelanggaran"]; ?> Poin)
                                        </option>
                                    <?php endforeach; ?>
                                </optgroup>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Tombol Submit Pelanggaran -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-xs text-slate-400">Petugas Pelapor: <strong class="text-slate-700"><?= htmlspecialchars($user_name); ?></strong></span>
                    <button type="submit" name="submit_pelanggaran" id="btn-submit-pelanggaran"
                            class="px-6 py-3 rounded-xl text-xs sm:text-sm font-bold text-white bg-slate-900 hover:bg-slate-800 active:bg-slate-950 transition-all shadow-sm cursor-pointer flex items-center gap-2">
                        <i class="bi bi-send-fill text-xs"></i>
                        <span>Simpan Laporan Pelanggaran</span>
                    </button>
                </div>
            </div>

            <!-- ==========================================
                 BAGIAN 2B: DETAIL PRESTASI (DENGAN UPLOAD BUKTI)
            =========================================== -->
            <div id="section-prestasi" class="<?= $active_mode === 'prestasi' ? '' : 'hidden'; ?> bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8 space-y-5">
                <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                    <span class="flex items-center justify-center w-6 h-6 rounded-lg bg-blue-50 text-blue-700 text-xs font-extrabold">2</span>
                    <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-900">Rincian Prestasi & Bukti Pendukung</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Jenis Prestasi -->
                    <div class="sm:col-span-2">
                        <label for="prestasi" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Jenis / Capaian Prestasi <span class="text-red-500">*</span>
                        </label>
                        <select name="prestasi" id="prestasi"
                                class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-white border border-slate-300 rounded-xl text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all font-medium cursor-pointer">
                            <option value="">-- Pilih Capaian Prestasi --</option>
                            <?php foreach ($ket_prestasi_list as $pres) : ?>
                                <option value="<?= $pres["id_prestasi"]; ?>">
                                    <?= htmlspecialchars($pres["det_prestasi"]); ?> (+<?= $pres["poin_prestasi"]; ?> Poin)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Tanggal Prestasi -->
                    <div>
                        <label for="tgl_prestasi" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Tanggal Perolehan <span class="text-red-500">*</span>
                        </label>
                        <input type="date" id="tgl_prestasi" name="tgl_prestasi" value="<?= date('Y-m-d'); ?>"
                               class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-white border border-slate-300 rounded-xl text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all font-medium">
                    </div>

                    <!-- Bukti Prestasi (Wajib/Mandatory) -->
                    <div>
                        <label for="bukti_dok" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Bukti Dokumen / Sertifikat <span class="text-red-500">*</span>
                        </label>
                        <input type="file" id="bukti_dok" name="dok" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                               class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer border border-slate-300 rounded-xl transition-colors">
                        <p class="text-[11px] text-slate-400 mt-1">Format didukung: PDF, DOC, DOCX, JPG, PNG (Maksimal 10MB).</p>
                    </div>
                </div>

                <!-- Tombol Submit Prestasi -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-xs text-slate-400">Dicatat oleh: <strong class="text-slate-700"><?= htmlspecialchars($user_name); ?></strong></span>
                    <button type="submit" name="submit_prestasi" id="btn-submit-prestasi"
                            class="px-6 py-3 rounded-xl text-xs sm:text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 transition-all shadow-sm cursor-pointer flex items-center gap-2">
                        <i class="bi bi-award-fill text-xs"></i>
                        <span>Simpan Laporan Prestasi</span>
                    </button>
                </div>
            </div>

        </form>

    </main>

    <!-- Footer Selaras -->
    <footer class="w-full bg-white border-t border-slate-200/80 py-4 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500 text-center sm:text-left">
            <span class="font-medium text-slate-700">&copy; Copyright 2022, RPL A0204. All rights reserved.</span>
            <span class="text-slate-400">updated 2026, RPL R2809.</span>
        </div>
    </footer>

    <!-- Template Baris Pelanggaran Baru (Hidden for dynamic cloning) -->
    <template id="template-pelanggaran">
        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-2 rule-entry">
            <div class="flex items-center justify-between">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 label-entry">
                    Pelanggaran #
                </label>
                <button type="button" onclick="hapusEntryPelanggaran(this)" class="text-red-500 hover:text-red-700 text-xs font-semibold flex items-center gap-1 cursor-pointer">
                    <i class="bi bi-trash3 text-xs"></i> Hapus
                </button>
            </div>
            <select name="pelanggaran[]" class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-white border border-slate-300 rounded-xl text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all font-medium cursor-pointer" required>
                <option value="0">-- Pilih Jenis Pelanggaran --</option>
                <?php foreach ($grouped_pelanggaran as $kategori => $items) : ?>
                    <optgroup label="[<?= htmlspecialchars($kategori); ?>]">
                        <?php foreach ($items as $item) : ?>
                            <option value="<?= $item["id_pelanggaran"]; ?>">
                                <?= htmlspecialchars($item["det_pelanggaran"]); ?> (-<?= $item["poin_pelanggaran"]; ?> Poin)
                            </option>
                        <?php endforeach; ?>
                    </optgroup>
                <?php endforeach; ?>
            </select>
        </div>
    </template>

    <!-- JavaScript Logika & Interaktivitas -->
    <script>
        let currentMode = '<?= $active_mode; ?>';
        const canAddPrestasi = <?= $can_add_prestasi ? 'true' : 'false'; ?>;

        // Ganti Mode Pelaporan (Pelanggaran vs Prestasi)
        function switchMode(mode) {
            if (mode === 'prestasi' && !canAddPrestasi) {
                mode = 'pelanggaran';
            }
            currentMode = mode;
            const btnPelanggaran = document.getElementById('tab-btn-pelanggaran');
            const btnPrestasi = document.getElementById('tab-btn-prestasi');
            const secPelanggaran = document.getElementById('section-pelanggaran');
            const secPrestasi = document.getElementById('section-prestasi');
            const inputPrestasi = document.getElementById('prestasi');
            const inputDok = document.getElementById('bukti_dok');

            if (mode === 'pelanggaran') {
                secPelanggaran?.classList.remove('hidden');
                secPrestasi?.classList.add('hidden');
                
                if (btnPelanggaran) {
                    btnPelanggaran.className = "flex-1 py-2 px-4 rounded-xl text-xs font-bold transition-all cursor-pointer flex items-center justify-center gap-2 bg-white text-slate-900 shadow-sm";
                    btnPelanggaran.querySelector('i').className = "bi bi-exclamation-triangle-fill text-amber-500";
                }
                if (btnPrestasi) {
                    btnPrestasi.className = "flex-1 py-2 px-4 rounded-xl text-xs font-bold transition-all cursor-pointer flex items-center justify-center gap-2 text-slate-600 hover:text-slate-900";
                    btnPrestasi.querySelector('i').className = "bi bi-trophy-fill text-slate-400";
                }

                // Sesuaikan atribut required
                if (inputPrestasi) inputPrestasi.removeAttribute('required');
                if (inputDok) inputDok.removeAttribute('required');
            } else {
                secPrestasi?.classList.remove('hidden');
                secPelanggaran?.classList.add('hidden');

                if (btnPrestasi) {
                    btnPrestasi.className = "flex-1 py-2 px-4 rounded-xl text-xs font-bold transition-all cursor-pointer flex items-center justify-center gap-2 bg-white text-slate-900 shadow-sm";
                    btnPrestasi.querySelector('i').className = "bi bi-trophy-fill text-blue-600";
                }
                if (btnPelanggaran) {
                    btnPelanggaran.className = "flex-1 py-2 px-4 rounded-xl text-xs font-bold transition-all cursor-pointer flex items-center justify-center gap-2 text-slate-600 hover:text-slate-900";
                    btnPelanggaran.querySelector('i').className = "bi bi-exclamation-triangle-fill text-slate-400";
                }

                // Wajibkan rincian prestasi dan dokumen bukti
                if (inputPrestasi) inputPrestasi.setAttribute('required', 'required');
                if (inputDok) inputDok.setAttribute('required', 'required');
            }
        }

        // Inisialisasi atribut required saat halaman dimuat
        document.addEventListener('DOMContentLoaded', () => {
            switchMode(currentMode);
        });

        // Dropdown Navbar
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

        // AJAX Dropdown Kelas -> Jurusan -> Siswa
        $("#kelas").change(function() {
            const id_kelas = $(this).val();
            const $jurusan = $("#jurusan");
            const $nama = $("#nama");

            if (id_kelas !== "") {
                $jurusan.removeAttr("disabled")
                        .removeClass("bg-slate-100 text-slate-400 cursor-not-allowed")
                        .addClass("bg-white text-slate-900 cursor-pointer");
            } else {
                $jurusan.attr("disabled", "disabled")
                        .addClass("bg-slate-100 text-slate-400 cursor-not-allowed")
                        .removeClass("bg-white text-slate-900 cursor-pointer");
                $nama.attr("disabled", "disabled")
                     .addClass("bg-slate-100 text-slate-400 cursor-not-allowed")
                     .removeClass("bg-white text-slate-900 cursor-pointer");
=======
    <!-- jQuery for AJAX -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <style>
        /* Custom Scrollbar for listPelanggaran */
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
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
        }
    </style>
</head>
<body class="bg-[#fcfcfd] text-gray-800 font-sans antialiased selection:bg-primary selection:text-white flex flex-col min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100 shadow-[0_4px_30px_rgba(0,0,0,0.02)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-24 items-center">
                <!-- Logo -->
                <a href="./../index.php" class="flex items-center gap-4 group">
                    <div class="w-14 h-14 rounded-2xl bg-gray-50 flex items-center justify-center p-2 shadow-inner group-hover:shadow-md transition-all">
                        <img src="./../img/logosmk12.png" alt="Logo" class="w-full h-full object-contain">
                    </div>
                    <span class="font-serif font-bold text-2xl tracking-wide text-gray-900 group-hover:text-primary transition-colors">OSIS SMKN 12</span>
                </a>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="./../index.php" class="text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors py-2 px-1">Beranda</a>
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
            <a href="./../index.php" class="block px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-50 font-medium">Beranda</a>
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
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-[2rem] shadow-[0_8px_30px_rgba(0,0,0,0.04)] border border-gray-100 overflow-hidden">
                <!-- Header -->
                <div class="bg-gradient-to-r from-gray-50 to-white px-8 py-10 border-b border-gray-100 text-center relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1 bg-primary"></div>
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-primary/10 text-primary mb-5">
                        <i class="bi bi-exclamation-triangle text-2xl"></i>
                    </div>
                    <h2 class="font-serif text-3xl font-bold text-gray-900 mb-2">Laporkan Pelanggaran</h2>
                    <p class="text-gray-500">Formulir pelaporan tindak pelanggaran tata tertib siswa.</p>
                </div>
                
                <!-- Form Body -->
                <div class="p-8 sm:p-12">
                    <form method="POST" id="formLapor">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-10">
                            
                            <!-- Left Column: Siswa Details -->
                            <div class="space-y-6">
                                <div>
                                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-5 flex items-center gap-2 border-b border-gray-100 pb-3">
                                        <i class="bi bi-person-badge text-primary"></i> Data Siswa
                                    </h3>
                                </div>
                                
                                <div>
                                    <label for="kelas" class="block text-sm font-semibold text-gray-700 mb-2">Kelas</label>
                                    <select name="kelas" id="kelas" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-3 border outline-none transition-all cursor-pointer bg-white hover:border-gray-300" required>
                                        <option value="">Pilih kelas</option>
                                        <?php foreach ($kelas_sekolah as $kelas) : ?>
                                            <option value="<?= $kelas["id_kelas"]; ?>"><?= $kelas["nama_kelas"]; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div>
                                    <label for="jurusan" class="block text-sm font-semibold text-gray-700 mb-2">Jurusan</label>
                                    <select name="jurusan" id="jurusan" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-3 border outline-none transition-all cursor-pointer bg-gray-50 disabled:opacity-60 disabled:cursor-not-allowed hover:border-gray-300" disabled required>
                                        <option value="">Pilih jurusan</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="nama" class="block text-sm font-semibold text-gray-700 mb-2">Nama Siswa</label>
                                    <select name="nama" id="nama" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-3 border outline-none transition-all cursor-pointer bg-gray-50 disabled:opacity-60 disabled:cursor-not-allowed hover:border-gray-300" required disabled>
                                        <option value="0">Pilih nama siswa</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Right Column: Pelanggaran Details -->
                            <div class="space-y-6">
                                <div class="flex items-center justify-between mb-5 border-b border-gray-100 pb-3">
                                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider flex items-center gap-2">
                                        <i class="bi bi-card-checklist text-primary"></i> Pelanggaran
                                    </h3>
                                    <button type="button" onclick="tambahPelanggaran()" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-primary/10 text-primary hover:bg-primary hover:text-white transition-colors focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2" title="Tambah Pelanggaran">
                                        <i class="bi bi-plus-lg"></i>
                                    </button>
                                </div>
                                
                                <div id="listPelanggaran" class="space-y-4 max-h-[250px] overflow-y-auto pr-3 custom-scrollbar">
                                    <div id="plgr1" class="relative group bg-gray-50 rounded-xl p-4 border border-gray-100">
                                        <label for="pelanggaran" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Pelanggaran 1</label>
                                        <select name="pelanggaran[]" id="pelanggaran" class="w-full rounded-lg border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-3 py-2.5 border outline-none transition-all cursor-pointer bg-white" required>
                                            <option value="0">Pilih pelanggaran</option>
                                            <optgroup label="<?= ucwords($ket_pelanggaran_keterlambatan[0]["jenis_pelanggaran"]); ?>">
                                                <?php foreach ($ket_pelanggaran_keterlambatan as $keterlambatan) : ?>
                                                    <option value="<?= $keterlambatan["id_pelanggaran"]; ?>"><?= $keterlambatan["det_pelanggaran"]; ?></option>
                                                <?php endforeach; ?>
                                            </optgroup>
                                            <optgroup label="<?= ucwords($ket_pelanggaran_pakaian[0]["jenis_pelanggaran"]); ?>">
                                                <?php foreach ($ket_pelanggaran_pakaian as $pakaian) : ?>
                                                    <option value="<?= $pakaian["id_pelanggaran"]; ?>"><?= $pakaian["det_pelanggaran"]; ?></option>
                                                <?php endforeach; ?>
                                            </optgroup>
                                            <optgroup label="<?= ucwords($ket_pelanggaran_upacara[0]["jenis_pelanggaran"]); ?>">
                                                <?php foreach ($ket_pelanggaran_upacara as $upacara) : ?>
                                                    <option value="<?= $upacara["id_pelanggaran"]; ?>"><?= $upacara["det_pelanggaran"]; ?></option>
                                                <?php endforeach; ?>
                                            </optgroup>
                                            <optgroup label="<?= ucwords($ket_pelanggaran_media_elektronik[0]["jenis_pelanggaran"]); ?>">
                                                <?php foreach ($ket_pelanggaran_media_elektronik as $media_elektronik) : ?>
                                                    <option value="<?= $media_elektronik["id_pelanggaran"]; ?>"><?= $media_elektronik["det_pelanggaran"]; ?></option>
                                                <?php endforeach; ?>
                                            </optgroup>
                                            <optgroup label="<?= ucwords($ket_pelanggaran_aksesoris[0]["jenis_pelanggaran"]); ?>">
                                                <?php foreach ($ket_pelanggaran_aksesoris as $aksesoris) : ?>
                                                    <option value="<?= $aksesoris["id_pelanggaran"]; ?>"><?= $aksesoris["det_pelanggaran"]; ?></option>
                                                <?php endforeach; ?>
                                            </optgroup>
                                            <optgroup label="<?= ucwords($ket_pelanggaran_kehadiran[0]["jenis_pelanggaran"]); ?>">
                                                <?php foreach ($ket_pelanggaran_kehadiran as $kehadiran) : ?>
                                                    <option value="<?= $kehadiran["id_pelanggaran"]; ?>"><?= $kehadiran["det_pelanggaran"]; ?></option>
                                                <?php endforeach; ?>
                                            </optgroup>
                                            <optgroup label="<?= ucwords($ket_pelanggaran_lingkungan_sekolah[0]["jenis_pelanggaran"]); ?>">
                                                <?php foreach ($ket_pelanggaran_lingkungan_sekolah as $lingkungan_sekolah) : ?>
                                                    <option value="<?= $lingkungan_sekolah["id_pelanggaran"]; ?>"><?= $lingkungan_sekolah["det_pelanggaran"]; ?></option>
                                                <?php endforeach; ?>
                                            </optgroup>
                                            <optgroup label="<?= ucwords($ket_pelanggaran_mencuri[0]["jenis_pelanggaran"]); ?>">
                                                <?php foreach ($ket_pelanggaran_mencuri as $mencuri) : ?>
                                                    <option value="<?= $mencuri["id_pelanggaran"]; ?>"><?= $mencuri["det_pelanggaran"]; ?></option>
                                                <?php endforeach; ?>
                                            </optgroup>
                                            <optgroup label="<?= ucwords($ket_pelanggaran_merokok[0]["jenis_pelanggaran"]); ?>">
                                                <?php foreach ($ket_pelanggaran_merokok as $merokok) : ?>
                                                    <option value="<?= $merokok["id_pelanggaran"]; ?>"><?= $merokok["det_pelanggaran"]; ?></option>
                                                <?php endforeach; ?>
                                            </optgroup>
                                            <optgroup label="<?= ucwords($ket_pelanggaran_pornografi[0]["jenis_pelanggaran"]); ?>">
                                                <?php foreach ($ket_pelanggaran_pornografi as $pornografi) : ?>
                                                    <option value="<?= $pornografi["id_pelanggaran"]; ?>"><?= $pornografi["det_pelanggaran"]; ?></option>
                                                <?php endforeach; ?>
                                            </optgroup>
                                            <optgroup label="<?= ucwords($ket_pelanggaran_senjata_tajam[0]["jenis_pelanggaran"]); ?>">
                                                <?php foreach ($ket_pelanggaran_senjata_tajam as $senjata_tajam) : ?>
                                                    <option value="<?= $senjata_tajam["id_pelanggaran"]; ?>"><?= $senjata_tajam["det_pelanggaran"]; ?></option>
                                                <?php endforeach; ?>
                                            </optgroup>
                                            <optgroup label="<?= ucwords($ket_pelanggaran_perkelahian[0]["jenis_pelanggaran"]); ?>">
                                                <?php foreach ($ket_pelanggaran_perkelahian as $perkelahian) : ?>
                                                    <option value="<?= $perkelahian["id_pelanggaran"]; ?>"><?= $perkelahian["det_pelanggaran"]; ?></option>
                                                <?php endforeach; ?>
                                            </optgroup>
                                            <optgroup label="<?= ucwords($ket_pelanggaran_narkoba[0]["jenis_pelanggaran"]); ?>">
                                                <?php foreach ($ket_pelanggaran_narkoba as $narkoba) : ?>
                                                    <option value="<?= $narkoba["id_pelanggaran"]; ?>"><?= $narkoba["det_pelanggaran"]; ?></option>
                                                <?php endforeach; ?>
                                            </optgroup>
                                            <optgroup label="<?= ucwords($ket_pelanggaran_kepribadian[0]["jenis_pelanggaran"]); ?>">
                                                <?php foreach ($ket_pelanggaran_kepribadian as $kepribadian) : ?>
                                                    <option value="<?= $kepribadian["id_pelanggaran"]; ?>"><?= $kepribadian["det_pelanggaran"]; ?></option>
                                                <?php endforeach; ?>
                                            </optgroup>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-10 pt-8 border-t border-gray-100 flex justify-end">
                            <button type="submit" name="submit" class="inline-flex items-center gap-2 px-8 py-3.5 rounded-xl bg-primary text-gray-900 font-bold transition-all hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
                                <i class="bi bi-send-fill"></i> Laporkan
                            </button>
                        </div>
                    </form>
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

        // Form functions
        $("#kelas").change(function() {
            const id_kelas = $("#kelas").val();
            if(id_kelas !== "") {
                $("#jurusan").removeAttr("disabled");
                $("#jurusan").removeClass("bg-gray-50 disabled:opacity-60 disabled:cursor-not-allowed").addClass("bg-white");
            } else {
                $("#jurusan").attr("disabled", "disabled");
                $("#jurusan").addClass("bg-gray-50 disabled:opacity-60 disabled:cursor-not-allowed").removeClass("bg-white");
                $("#nama").attr("disabled", "disabled");
                $("#nama").addClass("bg-gray-50 disabled:opacity-60 disabled:cursor-not-allowed").removeClass("bg-white");
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
            }

            $.ajax({
                type: "POST",
                dataType: "html",
                url: "./data_lapor.php",
                data: "kelas=" + id_kelas,
                success: function(data) {
<<<<<<< HEAD
                    $jurusan.html(data);
                    $nama.html('<option value="0">Pilih nama siswa</option>');
=======
                    $("#jurusan").html(data);
                    $("#nama").html('<option value="0">Pilih nama siswa</option>');
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
                }
            });
        });

        $("#jurusan").change(function() {
<<<<<<< HEAD
            const id_jurusan = $(this).val();
            const $nama = $("#nama");

            if (id_jurusan !== "") {
                $nama.removeAttr("disabled")
                     .removeClass("bg-slate-100 text-slate-400 cursor-not-allowed")
                     .addClass("bg-white text-slate-900 cursor-pointer");
            } else {
                $nama.attr("disabled", "disabled")
                     .addClass("bg-slate-100 text-slate-400 cursor-not-allowed")
                     .removeClass("bg-white text-slate-900 cursor-pointer");
=======
            const id_jurusan = $("#jurusan").val();
            if(id_jurusan !== "") {
                $("#nama").removeAttr("disabled");
                $("#nama").removeClass("bg-gray-50 disabled:opacity-60 disabled:cursor-not-allowed").addClass("bg-white");
            } else {
                $("#nama").attr("disabled", "disabled");
                $("#nama").addClass("bg-gray-50 disabled:opacity-60 disabled:cursor-not-allowed").removeClass("bg-white");
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
            }

            $.ajax({
                type: "POST",
                dataType: "html",
                url: "./data_lapor.php",
                data: "jurusan=" + id_jurusan,
                success: function(data) {
<<<<<<< HEAD
                    $nama.html(data);
=======
                    $("#nama").html(data);
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
                }
            });
        });

<<<<<<< HEAD
        // Tambah Baris Pelanggaran Dinamis
        function tambahPelanggaran() {
            const template = document.getElementById('template-pelanggaran');
            const clone = template.content.cloneNode(true);
            const container = document.getElementById('listPelanggaran');
            container.appendChild(clone);
            perbaruiNomorPelanggaran();
        }

        // Hapus Baris Pelanggaran
        function hapusEntryPelanggaran(btn) {
            const entry = btn.closest('.rule-entry');
            if (entry) {
                entry.remove();
                perbaruiNomorPelanggaran();
            }
        }

        // Penomoran Otomatis Pelanggaran
        function perbaruiNomorPelanggaran() {
            const entries = document.querySelectorAll('#listPelanggaran .rule-entry');
            entries.forEach((el, index) => {
                const label = el.querySelector('.label-entry');
                if (label) {
                    label.textContent = `Pelanggaran #${index + 1}`;
                }
            });
        }
    </script>
</body>
</html>
=======
        let indexPelanggaran = 1;
        function tambahPelanggaran() {
            const plgr = document.getElementById("plgr" + indexPelanggaran);
            const nextIndex = indexPelanggaran + 1;
            const element = `<div id="plgr${nextIndex}" class="relative group bg-gray-50 rounded-xl p-4 border border-gray-100 mt-4">
                                <label for="pelanggaran" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Pelanggaran ${nextIndex}</label>
                                <select name="pelanggaran[]" id="pelanggaran" class="w-full rounded-lg border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-3 py-2.5 border outline-none transition-all cursor-pointer bg-white" required>
                                    <option value="0">Pilih pelanggaran</option>
                                    <optgroup label="<?= ucwords($ket_pelanggaran_keterlambatan[0]["jenis_pelanggaran"]); ?>">
                                        <?php foreach ($ket_pelanggaran_keterlambatan as $keterlambatan) : ?>
                                        <option value="<?= $keterlambatan["id_pelanggaran"]; ?>"><?= $keterlambatan["det_pelanggaran"]; ?></option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                    <optgroup label="<?= ucwords($ket_pelanggaran_pakaian[0]["jenis_pelanggaran"]); ?>">
                                        <?php foreach ($ket_pelanggaran_pakaian as $pakaian) : ?>
                                        <option value="<?= $pakaian["id_pelanggaran"]; ?>"><?= $pakaian["det_pelanggaran"]; ?></option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                    <optgroup label="<?= ucwords($ket_pelanggaran_upacara[0]["jenis_pelanggaran"]); ?>">
                                        <?php foreach ($ket_pelanggaran_upacara as $upacara) : ?>
                                        <option value="<?= $upacara["id_pelanggaran"]; ?>"><?= $upacara["det_pelanggaran"]; ?></option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                    <optgroup label="<?= ucwords($ket_pelanggaran_media_elektronik[0]["jenis_pelanggaran"]); ?>">
                                        <?php foreach ($ket_pelanggaran_media_elektronik as $media_elektronik) : ?>
                                        <option value="<?= $media_elektronik["id_pelanggaran"]; ?>"><?= $media_elektronik["det_pelanggaran"]; ?></option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                    <optgroup label="<?= ucwords($ket_pelanggaran_aksesoris[0]["jenis_pelanggaran"]); ?>">
                                        <?php foreach ($ket_pelanggaran_aksesoris as $aksesoris) : ?>
                                        <option value="<?= $aksesoris["id_pelanggaran"]; ?>"><?= $aksesoris["det_pelanggaran"]; ?></option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                    <optgroup label="<?= ucwords($ket_pelanggaran_kehadiran[0]["jenis_pelanggaran"]); ?>">
                                        <?php foreach ($ket_pelanggaran_kehadiran as $kehadiran) : ?>
                                        <option value="<?= $kehadiran["id_pelanggaran"]; ?>"><?= $kehadiran["det_pelanggaran"]; ?></option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                    <optgroup label="<?= ucwords($ket_pelanggaran_lingkungan_sekolah[0]["jenis_pelanggaran"]); ?>">
                                        <?php foreach ($ket_pelanggaran_lingkungan_sekolah as $lingkungan_sekolah) : ?>
                                        <option value="<?= $lingkungan_sekolah["id_pelanggaran"]; ?>"><?= $lingkungan_sekolah["det_pelanggaran"]; ?></option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                    <optgroup label="<?= ucwords($ket_pelanggaran_mencuri[0]["jenis_pelanggaran"]); ?>">
                                        <?php foreach ($ket_pelanggaran_mencuri as $mencuri) : ?>
                                        <option value="<?= $mencuri["id_pelanggaran"]; ?>"><?= $mencuri["det_pelanggaran"]; ?></option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                    <optgroup label="<?= ucwords($ket_pelanggaran_merokok[0]["jenis_pelanggaran"]); ?>">
                                        <?php foreach ($ket_pelanggaran_merokok as $merokok) : ?>
                                        <option value="<?= $merokok["id_pelanggaran"]; ?>"><?= $merokok["det_pelanggaran"]; ?></option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                    <optgroup label="<?= ucwords($ket_pelanggaran_pornografi[0]["jenis_pelanggaran"]); ?>">
                                        <?php foreach ($ket_pelanggaran_pornografi as $pornografi) : ?>
                                        <option value="<?= $pornografi["id_pelanggaran"]; ?>"><?= $pornografi["det_pelanggaran"]; ?></option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                    <optgroup label="<?= ucwords($ket_pelanggaran_senjata_tajam[0]["jenis_pelanggaran"]); ?>">
                                        <?php foreach ($ket_pelanggaran_senjata_tajam as $senjata_tajam) : ?>
                                        <option value="<?= $senjata_tajam["id_pelanggaran"]; ?>"><?= $senjata_tajam["det_pelanggaran"]; ?></option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                    <optgroup label="<?= ucwords($ket_pelanggaran_perkelahian[0]["jenis_pelanggaran"]); ?>">
                                        <?php foreach ($ket_pelanggaran_perkelahian as $perkelahian) : ?>
                                        <option value="<?= $perkelahian["id_pelanggaran"]; ?>"><?= $perkelahian["det_pelanggaran"]; ?></option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                    <optgroup label="<?= ucwords($ket_pelanggaran_narkoba[0]["jenis_pelanggaran"]); ?>">
                                        <?php foreach ($ket_pelanggaran_narkoba as $narkoba) : ?>
                                        <option value="<?= $narkoba["id_pelanggaran"]; ?>"><?= $narkoba["det_pelanggaran"]; ?></option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                    <optgroup label="<?= ucwords($ket_pelanggaran_kepribadian[0]["jenis_pelanggaran"]); ?>">
                                        <?php foreach ($ket_pelanggaran_kepribadian as $kepribadian) : ?>
                                        <option value="<?= $kepribadian["id_pelanggaran"]; ?>"><?= $kepribadian["det_pelanggaran"]; ?></option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                </select>
                            </div>`;
            plgr.insertAdjacentHTML('afterend', element);
            indexPelanggaran++;
            
            // Scroll to bottom of the list
            const list = document.getElementById('listPelanggaran');
            list.scrollTop = list.scrollHeight;
        }
    </script>
</body>
</html>
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
