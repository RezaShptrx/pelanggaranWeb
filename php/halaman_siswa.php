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
$id = $_SESSION["id_siswa"] ?? null;
=======
$id = $_SESSION["id_siswa"];
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa

if (!$id) {
    header("Location: ./../index.php");
    exit;
}

<<<<<<< HEAD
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
=======
$siswa = query("SELECT `id_kelas`, `id_jurusan`, `nis`, `nama_siswa`, `email`, `jmlh_poin`, `role`,`foto` FROM siswa WHERE id_siswa = $id")[0];
$kelas = query("SELECT nama_kelas FROM kelas WHERE id_kelas =" . $siswa["id_kelas"])[0];
$jurusan = query("SELECT nama_jurusan FROM jurusan WHERE id_jurusan = " . $siswa["id_jurusan"])[0];
$semua_pelanggaran_siswa = query("SELECT * FROM pelanggaran_siswa WHERE id_pelanggar = $id ORDER BY waktu_pelanggaran DESC");
$pelanggaran_siswa = array_slice($semua_pelanggaran_siswa, 0, 2);
$total_pelanggaran = count($semua_pelanggaran_siswa);
$prestasi_siswa  = query("SELECT * FROM prestasi_siswa WHERE id_siswa = $id");
$ket_prestasi = query("SELECT * FROM ket_prestasi");

if (isset($_POST["tambah_prestasi"])) {
    if (tambah_prestasi($_POST, $id) > 0) {
        echo "<script>
        alert('Data berhasil ditambahkan!');
        document.location.href = 'data_siswa.php?id=" . $id . "';
        </script>";
    } else {
        echo "<script>
        alert('Data gagal ditambahkan!');
        document.location.href = 'data_siswa.php?id=" . $id . "';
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
    <title>Portal Siswa | <?= htmlspecialchars($siswa["nama_siswa"]); ?></title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" type="image/png" href="../img/logosmk12.png">

    <!-- Tailwind CSS CDN -->
=======
    <title>Data Siswa | <?= $siswa["nama_siswa"]; ?></title>
    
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
=======
<body class="bg-[#fcfcfd] text-gray-800 font-sans antialiased selection:bg-primary selection:text-white flex flex-col min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100 shadow-[0_4px_30px_rgba(0,0,0,0.02)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-24 items-center">
                <!-- Logo -->
                <a href="#" class="flex items-center gap-4 group cursor-default">
                    <div class="w-14 h-14 rounded-2xl bg-gray-50 flex items-center justify-center p-2 shadow-inner group-hover:shadow-md transition-all">
                        <img src="../img/logosmk12.png" alt="Logo" class="w-full h-full object-contain">
                    </div>
                    <span class="font-serif font-bold text-2xl tracking-wide text-gray-900 group-hover:text-primary transition-colors">OSIS SMKN 12</span>
                </a>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="./ketentuan_siswa.php" class="text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors py-2 px-1">Ketentuan</a>
                    
                    <!-- Dropdown -->
                    <div class="relative ml-4" id="userMenuContainer">
                        <button onclick="toggleDropdown('userMenu')" class="flex items-center justify-center w-10 h-10 rounded-full hover:bg-gray-100 transition-colors focus:ring-2 focus:ring-primary focus:outline-none">
                            <i class="bi bi-list text-xl text-gray-600"></i>
                        </button>
                        <div id="userMenu" class="hidden absolute right-0 mt-3 w-48 bg-white rounded-2xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.1)] border border-gray-100 py-2 z-50 transform origin-top-right transition-all">
                            <a href="#" onclick="openModal('ganti_pw')" class="block px-5 py-3 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary transition-colors font-medium"><i class="bi bi-key me-2"></i>Ganti Password</a>
                            <a href="#" onclick="openModal('ganti_email')" class="block px-5 py-3 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary transition-colors font-medium"><i class="bi bi-envelope me-2"></i>Ganti Email</a>
                            <a href="#" onclick="openModal('ganti_foto')" class="block px-5 py-3 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary transition-colors font-medium"><i class="bi bi-image me-2"></i>Ganti Foto</a>
                            <div class="border-t border-gray-100 my-1"></div>
                            <a href="./logout.php" class="w-full flex items-center gap-3 px-5 py-3 text-sm text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors font-medium"><i class="bi bi-box-arrow-right"></i> Keluar</a>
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
            <a href="./ketentuan_siswa.php" class="block px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-50 font-medium">Ketentuan</a>
            <div class="border-t border-gray-100 my-4 pt-2"></div>
            <a href="#" onclick="openModal('ganti_pw')" class="block px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-50 font-medium"><i class="bi bi-key me-2"></i>Ganti Password</a>
            <a href="#" onclick="openModal('ganti_email')" class="block px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-50 font-medium"><i class="bi bi-envelope me-2"></i>Ganti Email</a>
            <a href="#" onclick="openModal('ganti_foto')" class="block px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-50 font-medium"><i class="bi bi-image me-2"></i>Ganti Foto</a>
            <a href="./logout.php" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-600 hover:bg-red-50 font-bold"><i class="bi bi-box-arrow-right"></i> Keluar</a>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow pt-12 pb-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <!-- Profil Siswa Card -->
            <div class="bg-white rounded-[2rem] shadow-[0_8px_30px_rgba(0,0,0,0.04)] border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-secondary to-primary px-8 py-6 relative overflow-hidden">
                    <h1 class="font-serif text-2xl font-bold text-white relative z-10">Data Siswa</h1>
                </div>
                
                <div class="p-8">
                    <div class="flex flex-col md:flex-row gap-8 items-start">
                        <!-- Profile Image -->
                        <div class="w-full md:w-1/3 flex justify-center md:justify-start">
                            <div class="relative w-48 h-48 sm:w-64 sm:h-64 rounded-3xl overflow-hidden shadow-lg border-4 border-white bg-gray-50">
                                <?php if (!$siswa["foto"]) : ?>
                                    <img src="./../img/LOGO SMKN 12.png" alt="<?= $siswa["nama_siswa"]; ?>" class="w-full h-full object-contain p-4">
                                <?php else : ?>
                                    <img src="./../foto_siswa/<?= $siswa["foto"]; ?>" alt="<?= $siswa["nama_siswa"]; ?>" class="w-full h-full object-cover">
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Profile Data -->
                        <div class="w-full md:w-2/3">
                            <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100 mb-6">
                                <dl class="grid grid-cols-1 gap-y-4 text-sm sm:text-base">
                                    <div class="grid grid-cols-3 gap-4">
                                        <dt class="font-bold text-gray-500 col-span-1">Nama</dt>
                                        <dd class="font-semibold text-gray-900 col-span-2"><?= $siswa["nama_siswa"]; ?></dd>
                                    </div>
                                    <div class="grid grid-cols-3 gap-4">
                                        <dt class="font-bold text-gray-500 col-span-1">NIS</dt>
                                        <dd class="font-medium text-gray-900 col-span-2"><?= $siswa["nis"]; ?></dd>
                                    </div>
                                    <div class="grid grid-cols-3 gap-4">
                                        <dt class="font-bold text-gray-500 col-span-1">Kelas</dt>
                                        <dd class="font-medium text-gray-900 col-span-2"><?= $kelas["nama_kelas"]; ?></dd>
                                    </div>
                                    <div class="grid grid-cols-3 gap-4">
                                        <dt class="font-bold text-gray-500 col-span-1">Jurusan</dt>
                                        <dd class="font-medium text-gray-900 col-span-2"><?= $jurusan["nama_jurusan"]; ?></dd>
                                    </div>
                                    <div class="grid grid-cols-3 gap-4">
                                        <dt class="font-bold text-gray-500 col-span-1">Email</dt>
                                        <dd class="font-medium text-gray-900 col-span-2"><?= $siswa["email"]; ?></dd>
                                    </div>
                                    <div class="grid grid-cols-3 gap-4">
                                        <dt class="font-bold text-gray-500 col-span-1">Poin</dt>
                                        <dd class="col-span-2">
                                            <?php if ($siswa["jmlh_poin"] >= 0) : ?>
                                                <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-sm font-bold bg-primary/10 text-black border border-primary/20">
                                                    <?= $siswa["jmlh_poin"]; ?>
                                                </span>
                                            <?php else : ?>
                                                <span class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-red-50 text-red-700 text-sm font-bold border border-red-200">
                                                    Drop Out
                                                </span>
                                            <?php endif; ?>
                                        </dd>
                                    </div>
                                </dl>
                            </div>
                            
                            <!-- No Action Buttons -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Prestasi Section -->
            <div class="bg-white rounded-[2rem] shadow-[0_8px_30px_rgba(0,0,0,0.04)] border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-5 relative overflow-hidden flex items-center justify-between">
                    <h2 class="font-serif text-xl font-bold text-white relative z-10 flex items-center gap-3"><i class="bi bi-trophy-fill"></i> Prestasi</h2>
                </div>
                
                <div class="p-8">
                    <?php if ($prestasi_siswa) : ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <?php foreach ($prestasi_siswa as $prestasi) : ?>
                                <div class="bg-white border border-gray-200 rounded-2xl p-5 hover:shadow-md transition-shadow relative">
                                    <div class="absolute top-4 right-4" <?= $hide_siswa; ?>>
                                        <a href="hapus/hapus_prestasiSiswa.php?id_prestasi=<?= $prestasi["id_prestasi_siswa"]; ?>&id_siswa=<?= $id; ?>" onclick="return confirm('Hapus Prestasi?')" class="w-8 h-8 flex items-center justify-center rounded-full bg-red-50 text-red-500 hover:bg-red-100 transition-colors">
                                            <i class="bi bi-x-lg text-sm"></i>
                                        </a>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2.5 py-1 rounded-full border border-blue-100">
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
                                            <?= date('d M Y', strtotime($prestasi["tgl_prestasi"])); ?>
                                        </span>
                                    </div>
                                    
<<<<<<< HEAD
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
=======
                                    <?php $ket = mysqli_query($conn, "SELECT det_prestasi FROM ket_prestasi WHERE id_prestasi = " . $prestasi["id_prestasi"])->fetch_assoc(); ?>
                                    <h3 class="font-bold text-gray-900 mb-4"><?= $ket["det_prestasi"]; ?></h3>
                                    
                                    <a href="../dokumen/<?= $prestasi["bukti"]; ?>" target="_blank" class="inline-flex items-center gap-2 text-sm font-semibold text-blue-600 hover:text-blue-800 transition-colors">
                                        <i class="bi bi-file-earmark-text"></i> Lihat Bukti Dokumen <i class="bi bi-box-arrow-up-right text-xs"></i>
                                    </a>
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else : ?>
<<<<<<< HEAD
                        <div class="text-center py-10 px-4">
                            <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-slate-100 text-slate-400 mb-3">
                                <i class="bi bi-award text-2xl"></i>
                            </div>
                            <h3 class="text-sm font-bold text-slate-800">Belum Ada Rekam Prestasi</h3>
                            <p class="text-xs text-slate-500 mt-1 max-w-xs mx-auto">
                                Prestasi yang diraih di bidang akademik dan non-akademik akan ditampilkan di sini.
                            </p>
=======
                        <div class="text-center py-12">
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 text-gray-300 mb-4">
                                <i class="bi bi-award text-3xl"></i>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900">Belum ada prestasi</h3>
                            <p class="text-gray-500 mt-1">Siswa ini belum memiliki catatan prestasi.</p>
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
                        </div>
                    <?php endif; ?>
                </div>
            </div>

<<<<<<< HEAD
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
=======
            <!-- Pelanggaran Section -->
            <div class="bg-white rounded-[2rem] shadow-[0_8px_30px_rgba(0,0,0,0.04)] border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-red-600 to-rose-600 px-8 py-5 relative overflow-hidden flex items-center justify-between">
                    <h2 class="font-serif text-xl font-bold text-white relative z-10 flex items-center gap-3"><i class="bi bi-exclamation-triangle-fill"></i> Pelanggaran</h2>
                </div>
                
                <div class="p-8">
                    <?php if ($pelanggaran_siswa) : ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <?php foreach ($pelanggaran_siswa as $plgr) : ?>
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
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
                                        <ul class="space-y-1">
                                            <?php
                                            $id_plgr = $plgr["id_pelanggaran"];
                                            $pelanggaran = query("SELECT det_pelanggaran FROM ket_pelanggaran WHERE id_pelanggaran in ($id_plgr)");
                                            foreach ($pelanggaran as $det_plgr) :
                                            ?>
<<<<<<< HEAD
                                                <li class="text-xs font-medium text-slate-800 flex items-start gap-1.5">
                                                    <i class="bi bi-dash-circle text-red-500 mt-0.5 shrink-0 text-[11px]"></i>
                                                    <span><?= htmlspecialchars($det_plgr["det_pelanggaran"]); ?></span>
=======
                                                <li class="text-gray-900 font-medium flex items-start gap-2">
                                                    <i class="bi bi-dash text-red-500"></i>
                                                    <?= $det_plgr["det_pelanggaran"]; ?>
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
<<<<<<< HEAD

                                    <?php
                                    if (strlen($plgr["id_pelapor"]) === 5) {
                                        $pelapor_q = mysqli_query($conn, "SELECT nama_siswa FROM siswa WHERE nis =" . intval($plgr["id_pelapor"]));
                                        $pelapor = ($pelapor_q && $row = $pelapor_q->fetch_assoc()) ? $row["nama_siswa"] : "-";
                                    } else {
                                        $pelapor_q = mysqli_query($conn, "SELECT nama_guru FROM guru_pembina WHERE nip =" . intval($plgr["id_pelapor"]));
                                        $pelapor = ($pelapor_q && $row = $pelapor_q->fetch_assoc()) ? $row["nama_guru"] : "-";
                                    }
                                    ?>
                                    <div class="pt-2 border-t border-slate-100 flex items-center gap-1.5 text-[11px] text-slate-400" <?= $hide_siswa; ?>>
                                        <i class="bi bi-person-check text-slate-500"></i>
                                        <span>Petugas Pelapor: <strong class="text-slate-700 font-semibold"><?= htmlspecialchars($pelapor); ?></strong></span>
=======
                                    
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
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
<<<<<<< HEAD

                        <?php if ($total_pelanggaran > 2) : ?>
                            <div class="mt-4 pt-3 border-t border-slate-100 text-center">
                                <a href="riwayat_pelanggaran.php" class="inline-flex items-center gap-1.5 text-xs font-bold text-red-600 hover:text-red-800 transition-colors">
                                    <span>Lihat Semua Riwayat (<?= $total_pelanggaran; ?> Pelanggaran)</span>
                                    <i class="bi bi-arrow-right"></i>
=======
                        
                        <?php if ($total_pelanggaran > 2) : ?>
                            <div class="mt-8 flex justify-center">
                                <a href="riwayat_pelanggaran.php" class="bg-red-50 hover:bg-red-100 text-red-600 font-medium px-6 py-2.5 rounded-xl transition-colors border border-red-100 flex items-center gap-2">
                                    Lihat Riwayat Pelanggaran <i class="bi bi-arrow-right"></i>
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
                                </a>
                            </div>
                        <?php endif; ?>
                    <?php else : ?>
<<<<<<< HEAD
                        <div class="text-center py-10 px-4">
                            <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 mb-3">
                                <i class="bi bi-shield-check text-2xl"></i>
                            </div>
                            <h3 class="text-sm font-bold text-slate-800">Siswa Tertib & Teladan</h3>
                            <p class="text-xs text-slate-500 mt-1 max-w-xs mx-auto">
                                Tidak ada catatan pelanggaran tata tertib. Pertahankan kedisiplinan dan integritas Anda!
                            </p>
=======
                        <div class="text-center py-12">
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-emerald-50 text-emerald-400 mb-4">
                                <i class="bi bi-shield-check text-3xl"></i>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900">Siswa Teladan</h3>
                            <p class="text-gray-500 mt-1">Siswa ini tidak memiliki catatan pelanggaran tata tertib.</p>
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
<<<<<<< HEAD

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
=======
    </main>

    <!-- Footer -->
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

    <!-- Modal Ganti Password -->
    <div id="ganti_pw" class="hidden fixed inset-0 z-[100]" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity" onclick="closeModal('ganti_pw')"></div>
        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-gray-100">
                    <div class="bg-white px-6 pb-6 pt-8">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-4">
                            <h3 class="text-xl font-serif font-bold text-gray-900" id="modal-title">Ganti Password</h3>
                            <button type="button" onclick="closeModal('ganti_pw')" class="text-gray-400 hover:text-gray-500 focus:outline-none">
                                <i class="bi bi-x-lg text-xl"></i>
                            </button>
                        </div>
                        <div class="mt-4">
                            <form action="./ubah/ubah_password.php?id=<?= $id; ?>" method="post" id="form_ganti_pw" class="space-y-4">
                                <input type="hidden" name="username" value="<?= $username; ?>">
                                
                                <div>
                                    <label for="pw_lama" class="block text-sm font-semibold text-gray-700 mb-1.5">Password Lama</label>
                                    <div class="relative">
                                        <input type="password" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-2.5 pr-10 border outline-none transition-all" id="pw_lama" placeholder="Masukkan password lama..." name="pw_lama" required autocomplete="off">
                                        <button type="button" onclick="togglePassword('pw_lama', this)" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                                            <i class="bi bi-eye text-lg"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div>
                                    <label for="pw_baru" class="block text-sm font-semibold text-gray-700 mb-1.5">Password Baru</label>
                                    <div class="relative">
                                        <input type="password" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-2.5 pr-10 border outline-none transition-all" id="pw_baru" name="pw_baru" required placeholder="Masukkan password baru..." autocomplete="off">
                                        <button type="button" onclick="togglePassword('pw_baru', this)" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                                            <i class="bi bi-eye text-lg"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div>
                                    <label for="con_pw_baru" class="block text-sm font-semibold text-gray-700 mb-1.5">Konfirmasi Password Baru</label>
                                    <div class="relative">
                                        <input type="password" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-2.5 pr-10 border outline-none transition-all" id="con_pw_baru" name="con_pw_baru" required placeholder="Ulangi password baru..." autocomplete="off">
                                        <button type="button" onclick="togglePassword('con_pw_baru', this)" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                                            <i class="bi bi-eye text-lg"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="bg-gray-50/80 px-6 py-4 sm:flex sm:flex-row-reverse">
                        <button type="submit" form="form_ganti_pw" name="ganti" class="inline-flex w-full justify-center rounded-xl bg-primary px-6 py-3 text-sm font-bold text-white shadow-sm hover:bg-primary sm:ml-3 sm:w-auto transition-colors">Simpan</button>
                        <button type="button" onclick="closeModal('ganti_pw')" class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-6 py-3 text-sm font-bold text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">Batal</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Ganti Foto -->
    <div id="ganti_foto" class="hidden fixed inset-0 z-[100]" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity" onclick="closeModal('ganti_foto')"></div>
        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-gray-100">
                    <div class="bg-white px-6 pb-6 pt-8">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-4">
                            <h3 class="text-xl font-serif font-bold text-gray-900" id="modal-title">Ganti Foto Profil</h3>
                            <button type="button" onclick="closeModal('ganti_foto')" class="text-gray-400 hover:text-gray-500 focus:outline-none">
                                <i class="bi bi-x-lg text-xl"></i>
                            </button>
                        </div>
                        <div class="mt-4">
                            <form action="./ubah/ubah_foto.php?id=<?= $id; ?>" method="post" enctype="multipart/form-data" id="form_ganti_foto" class="space-y-4">
                                <input type="hidden" name="fotoLama" value="<?= $siswa['foto'] ?? ''; ?>">
                                <div>
                                    <label for="foto" class="block text-sm font-semibold text-gray-700 mb-1.5">Pilih Foto Baru</label>
                                    <input type="file" class="w-full rounded-xl border border-gray-200 shadow-sm file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 cursor-pointer text-sm text-gray-600 focus:outline-none transition-all" id="foto" name="foto" required>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="bg-gray-50/80 px-6 py-4 sm:flex sm:flex-row-reverse">
                        <button type="submit" form="form_ganti_foto" name="ganti" class="inline-flex w-full justify-center rounded-xl bg-primary px-6 py-3 text-sm font-bold text-white shadow-sm hover:bg-secondary sm:ml-3 sm:w-auto transition-colors">Simpan Foto</button>
                        <button type="button" onclick="closeModal('ganti_foto')" class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-6 py-3 text-sm font-bold text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">Batal</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Ganti Email -->
    <div id="ganti_email" class="hidden fixed inset-0 z-[100]" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity" onclick="closeModal('ganti_email')"></div>
        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-gray-100">
                    <div class="bg-white px-6 pb-6 pt-8">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-4">
                            <h3 class="text-xl font-serif font-bold text-gray-900" id="modal-title">Ganti Email</h3>
                            <button type="button" onclick="closeModal('ganti_email')" class="text-gray-400 hover:text-gray-500 focus:outline-none">
                                <i class="bi bi-x-lg text-xl"></i>
                            </button>
                        </div>
                        <div class="mt-4">
                            <form action="./ubah/ubah_email.php?id=<?= $id; ?>" method="post" id="form_ganti_email" class="space-y-4">
                                <div>
                                    <label for="email_baru" class="block text-sm font-semibold text-gray-700 mb-1.5">Email Baru</label>
                                    <input type="email" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-2.5 border outline-none transition-all" id="email_baru" name="email_baru" required placeholder="email@contoh.com" value="<?= $siswa['email']; ?>" autocomplete="off">
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="bg-gray-50/80 px-6 py-4 sm:flex sm:flex-row-reverse">
                        <button type="submit" form="form_ganti_email" name="ganti_email" class="inline-flex w-full justify-center rounded-xl bg-blue-500 px-6 py-3 text-sm font-bold text-white shadow-sm hover:bg-blue-600 sm:ml-3 sm:w-auto transition-colors">Simpan Email</button>
                        <button type="button" onclick="closeModal('ganti_email')" class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-6 py-3 text-sm font-bold text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">Batal</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Prestasi -->
    <div id="tambah_prestasi" class="hidden fixed inset-0 z-[100]" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity" onclick="closeModal('tambah_prestasi')"></div>
        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-gray-100">
                    <div class="bg-white px-6 pb-6 pt-8">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-4">
                            <h3 class="text-xl font-serif font-bold text-gray-900" id="modal-title">Tambah Prestasi Siswa</h3>
                            <button type="button" onclick="closeModal('tambah_prestasi')" class="text-gray-400 hover:text-gray-500 focus:outline-none">
                                <i class="bi bi-x-lg text-xl"></i>
                            </button>
                        </div>
                        <div class="mt-4">
                            <form action="" method="post" enctype="multipart/form-data" id="form_tambah_prestasi" class="space-y-4">
                                <div>
                                    <label for="prestasi" class="block text-sm font-semibold text-gray-700 mb-1.5">Jenis Prestasi</label>
                                    <select name="prestasi" id="prestasi" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-2.5 border outline-none transition-all bg-white" required>
                                        <option value="">-- Pilih Prestasi --</option>
                                        <?php foreach ($ket_prestasi as $prestasi) : ?>
                                            <option value="<?= $prestasi["id_prestasi"]; ?>"><?= $prestasi["det_prestasi"]; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div>
                                    <label for="tgl_lomba" class="block text-sm font-semibold text-gray-700 mb-1.5">Tanggal Prestasi</label>
                                    <input type="date" id="tgl_lomba" name="tgl_prestasi" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-2.5 border outline-none transition-all" required>
                                </div>
                                
                                <div>
                                    <label for="bukti" class="block text-sm font-semibold text-gray-700 mb-1.5">Bukti (Sertifikat/Piagam)</label>
                                    <input type="file" id="bukti" name="dok" class="w-full rounded-xl border border-gray-200 shadow-sm file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 cursor-pointer text-sm text-gray-600 focus:outline-none transition-all" required>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="bg-gray-50/80 px-6 py-4 sm:flex sm:flex-row-reverse">
                        <button type="submit" form="form_tambah_prestasi" name="tambah_prestasi" class="inline-flex w-full justify-center rounded-xl bg-primary px-6 py-3 text-sm font-bold text-white shadow-sm hover:bg-secondary sm:ml-3 sm:w-auto transition-colors">Tambah Prestasi</button>
                        <button type="button" onclick="closeModal('tambah_prestasi')" class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-6 py-3 text-sm font-bold text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">Batal</button>
                    </div>
                </div>
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
            </div>
        </div>
    </div>

<<<<<<< HEAD
    <!-- Script Kontrol Interaktif -->
    <script>
        // Dropdown menu toggle
        function toggleDropdown(id) {
            const dropdown = document.getElementById(id);
=======
    <script>
        // Dropdown functions
        function toggleDropdown(id) {
            const dropdown = document.getElementById(id);
            // close other dropdowns
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
            document.querySelectorAll('#userMenu, #mobileMenu').forEach(el => {
                if(el.id !== id && !el.classList.contains('hidden')) {
                    el.classList.add('hidden');
                }
            });
            dropdown.classList.toggle('hidden');
        }

<<<<<<< HEAD
        // Tutup dropdown saat klik di luar
        window.addEventListener('click', function(e) {
            if (!e.target.closest('#userMenuContainer') && !e.target.closest('#mobileMenu') && !e.target.closest('button[onclick*="toggleDropdown"]')) {
                document.querySelectorAll('#userMenu, #mobileMenu').forEach(el => {
=======
        window.addEventListener('click', function(e) {
            // Close dropdowns if clicked outside
            if (!e.target.closest('.relative') && !e.target.closest('#userMenuContainer')) {
                document.querySelectorAll('#userMenu').forEach(el => {
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
                    if(!el.classList.contains('hidden')) el.classList.add('hidden');
                });
            }
        });

<<<<<<< HEAD
        // Kontrol Modal
        function openModal(id) {
            const modal = document.getElementById(id);
            if(modal) {
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
=======
        // Modal functions
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
            document.body.style.overflow = 'hidden';
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
            document.querySelectorAll('#userMenu, #mobileMenu').forEach(el => el.classList.add('hidden'));
        }

        function closeModal(id) {
<<<<<<< HEAD
            const modal = document.getElementById(id);
            if(modal) {
                modal.classList.add('hidden');
                document.body.style.overflow = '';
=======
            document.getElementById(id).classList.add('hidden');
            document.body.style.overflow = '';
        }

        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
            }
        }
    </script>
</body>
<<<<<<< HEAD
</html>
=======
</html>
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
