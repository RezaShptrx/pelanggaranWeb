<?php
session_start();
<<<<<<< HEAD
require '../functions.php';

if (!isset($_SESSION["login"])) {
    header('Location: ../login.php');
    exit;
}

if (!can_manage_siswa()) {
    header("Location: ../siswa.php");
    exit;
}

$user_name = get_logged_in_user_name();
$role_label = get_logged_in_role_label();

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
if ($id <= 0) {
    header("Location: ../siswa.php");
    exit;
}

$siswa_q = query("SELECT * FROM siswa WHERE id_siswa = $id");
if (empty($siswa_q)) {
    header("Location: ../siswa.php");
    exit;
}
$siswa = $siswa_q[0];

$kelas_sekolah = query("SELECT * FROM kelas ORDER BY id_kelas ASC");
$jurusan_sekolah = query("SELECT * FROM jurusan WHERE id_kelas = " . intval($siswa["id_kelas"]));

=======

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
}

if (isset($_SESSION["siswa"])) {
    header("Location: ../data_siswa.php?id=" . $_SESSION["id_siswa"]);
}

require '../functions.php';

$id = $_GET["id"];

if (!$id) {
    return header("Location: ../siswa.php");
}

$siswa = query("SELECT * FROM siswa WHERE id_siswa = $id")[0];
$kelas_sekolah = query("SELECT * FROM kelas");
$nis = $siswa["nis"];
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
$orang_tua = query("SELECT * FROM orang_tua WHERE id_siswa = $id");
$ot = !empty($orang_tua) ? $orang_tua[0] : [
    "nama_orang_tua" => "",
    "nomor_whatsapp" => "",
    "id_skorkita_wa" => ""
];

<<<<<<< HEAD
// User display name for navbar
$user_name = get_logged_in_user_name();
$role_label = get_logged_in_role_label();

if (isset($_POST["ubah"])) {
    if (ubah_siswa($_POST) > 0) {
        echo "<script>
            alert('Data siswa berhasil diperbarui!');
            document.location.href = '../data_siswa.php?id=" . $id . "';
            </script>";
        exit;
    } else {
        echo "<script>
            alert('Tidak ada perubahan data atau pembaruan gagal.');
            document.location.href = '../data_siswa.php?id=" . $id . "';
            </script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
=======

if (isset($_POST["ubah"])) {
    if (ubah_siswa($_POST) > 0) {
        echo "
            <script>
                alert('Data berhasil diubah!')
                // redirect versi javascript
                document.location.href = '../data_siswa.php?id=" . $id . "';
                </script>
                ";
    } else {
        echo "
                <script>
                alert('Data gagal diubah!')
                // redirect versi javascript
                document.location.href = '../data_siswa.php?id=" . $id . "';
                </script>
                ";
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
    <title>Ubah Data Siswa: <?= htmlspecialchars($siswa["nama_siswa"]); ?> — SMKN 12</title>
=======
    <title>Ubah Data Siswa</title>
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<<<<<<< HEAD
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" href="../../img/logosmk12.png">

    <!-- jQuery for AJAX -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

=======
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <link rel="icon" href="../../img/logosmk12.png">

>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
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
            <a href="../../index.php" class="flex items-center gap-3 group">
                <img src="../../img/logosmk12.png" alt="Logo SMKN 12 Jakarta" class="w-9 h-9 object-contain transition-transform group-hover:scale-105">
                <div class="flex flex-col">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">SMK Negeri 12 Jakarta</span>
                    <span class="text-sm font-extrabold tracking-tight text-slate-900 group-hover:text-blue-600 transition-colors">SKORKITA</span>
                </div>
            </a>

            <!-- Menu Desktop -->
            <div class="hidden md:flex items-center gap-1">
                <a href="../../index.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
                    Beranda
                </a>
                <a href="../siswa.php" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-900 text-white transition-colors">
                    Data Siswa
                </a>
                <a href="../guru.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors <?= $guru; ?>">
                    Data Guru
                </a>
                <a href="../ktnpelanggaran.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
                    Ketentuan
                </a>
                <a href="../laporan.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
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
                        <a href="../logout.php" class="w-full text-left flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-red-600 hover:bg-red-50 transition-colors">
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
            <a href="../../index.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Beranda</a>
            <a href="../siswa.php" class="block px-3 py-2 rounded-lg text-xs font-bold bg-slate-900 text-white">Data Siswa</a>
            <a href="../guru.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50 <?= $guru; ?>">Data Guru</a>
            <a href="../ktnpelanggaran.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Ketentuan</a>
            <a href="../laporan.php" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Rekap Laporan</a>
            <div class="border-t border-slate-100 pt-2">
                <a href="../logout.php" class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-bold text-red-600 hover:bg-red-50">
                    <i class="bi bi-box-arrow-right"></i> Keluar
                </a>
            </div>
        </div>
    </header>

    <!-- Main Workspace -->
    <main class="flex-grow py-8 sm:py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <!-- Breadcrumb Navigation -->
            <div class="flex items-center justify-between">
                <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                    <a href="../siswa.php" class="hover:text-blue-600 transition-colors">Data Siswa</a>
                    <i class="bi bi-chevron-right text-[10px] text-slate-400"></i>
                    <a href="../data_siswa.php?id=<?= $id; ?>" class="hover:text-blue-600 transition-colors"><?= htmlspecialchars($siswa["nama_siswa"]); ?></a>
                    <i class="bi bi-chevron-right text-[10px] text-slate-400"></i>
                    <span class="text-slate-900 font-bold">Ubah Data</span>
                </nav>
                <a href="../data_siswa.php?id=<?= $id; ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-slate-200/90 text-slate-700 hover:bg-slate-100 text-xs font-bold transition-all shadow-sm">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali</span>
                </a>
            </div>

            <!-- Form Card -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/60 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-lg border border-blue-200/60">
                            <i class="bi bi-pencil-square"></i>
                        </div>
                        <div>
                            <h1 class="text-lg font-bold text-slate-900">Edit Data Siswa</h1>
                            <p class="text-xs text-slate-500">Perbarui informasi identitas dan data wali murid</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 font-mono text-xs font-semibold">
                        NIS: <?= htmlspecialchars($siswa["nis"]); ?>
                    </span>
                </div>

                <div class="p-6 sm:p-8">
                    <form action="" method="post" enctype="multipart/form-data" class="space-y-6">
                        <input type="hidden" name="id" value="<?= $siswa["id_siswa"]; ?>">
                        <input type="hidden" name="fotoLama" value="<?= $siswa["foto"]; ?>">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <!-- Tingkat Kelas -->
                            <div>
                                <label for="kelas" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Tingkat Kelas</label>
                                <select name="kelas" id="kelas" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all cursor-pointer font-medium" required>
                                    <option value="">Pilih Tingkat</option>
                                    <?php foreach ($kelas_sekolah as $k) : ?>
                                        <option value="<?= $k["id_kelas"]; ?>" <?= ($k["id_kelas"] == $siswa["id_kelas"]) ? 'selected' : ''; ?>>
                                            Kelas <?= $k["nama_kelas"]; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Jurusan -->
                            <div>
                                <label for="jurusan" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Jurusan</label>
                                <select name="jurusan" id="jurusan" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all cursor-pointer font-medium" required>
                                    <?php foreach ($jurusan_sekolah as $j) : ?>
                                        <option value="<?= $j["id_jurusan"]; ?>" <?= ($j["id_jurusan"] == $siswa["id_jurusan"]) ? 'selected' : ''; ?>>
                                            <?= $j["kode_jurusan"]; ?> — <?= $j["nama_jurusan"]; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- NIS -->
                        <div>
                            <label for="nis" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nomor Induk Siswa (NIS)</label>
                            <input type="number" id="nis" name="nis" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all font-mono" required autocomplete="off" value="<?= htmlspecialchars($siswa["nis"]); ?>" placeholder="5 digit">
                        </div>

                        <!-- Nama Lengkap -->
                        <div>
                            <label for="nama" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nama Lengkap Siswa</label>
                            <input type="text" id="nama" name="nama" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all font-medium" required autocomplete="off" value="<?= htmlspecialchars($siswa["nama_siswa"]); ?>" placeholder="Nama lengkap siswa...">
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Alamat Email</label>
                            <input type="email" id="email" name="email" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all" required autocomplete="off" value="<?= htmlspecialchars($siswa["email"]); ?>" placeholder="email@smkn12jakarta.sch.id">
                        </div>

                        <div class="pt-4 border-t border-slate-100">
                            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-4">Informasi Orang Tua / Wali</h2>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="nama_orang_tua" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nama Orang Tua / Wali</label>
                                    <input type="text" id="nama_orang_tua" name="nama_orang_tua" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all font-medium" required autocomplete="off" value="<?= htmlspecialchars($ot["nama_orang_tua"]); ?>" placeholder="Nama lengkap orang tua...">
                                </div>
                                <div>
                                    <label for="nomor_whatsapp" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">No. WhatsApp Wali</label>
                                    <input type="text" id="nomor_whatsapp" name="nomor_whatsapp" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all font-mono" required autocomplete="off" value="<?= htmlspecialchars($ot["nomor_whatsapp"]); ?>" placeholder="Contoh: 081234567890">
                                </div>
                            </div>
                        </div>

                        <!-- Avatar Inisial Siswa -->
                        <div class="pt-4 border-t border-slate-100">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Avatar Siswa</label>
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 rounded-2xl bg-blue-50 border border-blue-200/80 flex items-center justify-center shrink-0">
                                    <span class="text-xl font-black text-blue-600">
                                        <?= strtoupper(substr($siswa["nama_siswa"], 0, 2)); ?>
                                    </span>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-slate-800">Avatar Inisial Otomatis</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Sistem menggunakan inisial nama siswa secara terpadu.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="pt-6 border-t border-slate-100 flex flex-col-reverse sm:flex-row gap-3 justify-end">
                            <a href="../data_siswa.php?id=<?= $id; ?>" class="px-6 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-100 transition-colors text-center">
                                Batal
                            </a>
                            <button type="submit" name="ubah" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-sm shadow-blue-500/20 active:scale-[0.99] transition-all">
                                <i class="bi bi-check-lg"></i>
                                <span>Simpan Perubahan</span>
=======
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>
<body class="bg-[#fcfcfd] text-gray-800 font-sans antialiased selection:bg-primary selection:text-white flex flex-col min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100 shadow-[0_4px_30px_rgba(0,0,0,0.02)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-24 items-center">
                <!-- Logo -->
                <a href="../../index.php" class="flex items-center gap-4 group">
                    <div class="w-14 h-14 rounded-2xl bg-gray-50 flex items-center justify-center p-2 shadow-inner group-hover:shadow-md transition-all">
                        <img src="../../img/logosmk12.png" alt="Logo" class="w-full h-full object-contain">
                    </div>
                    <span class="font-serif font-bold text-2xl tracking-wide text-gray-900 group-hover:text-primary transition-colors">OSIS SMKN 12</span>
                </a>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="../../index.php" class="text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors py-2 px-1">Beranda</a>
                    <a href="../siswa.php" class="text-sm font-semibold text-primary border-b-2 border-primary py-2 px-1">Siswa</a>
                    <a href="../guru.php" class="text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors py-2 px-1" <?= $guru; ?>>Guru</a>
                    <a href="../ktnpelanggaran.php" class="text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors py-2 px-1">Ketentuan</a>
                    
                    <!-- Dropdown -->
                    <div class="relative ml-4" id="userMenuContainer">
                        <button onclick="toggleDropdown('userMenu')" class="flex items-center justify-center w-10 h-10 rounded-full hover:bg-gray-100 transition-colors focus:ring-2 focus:ring-primary focus:outline-none">
                            <i class="bi bi-list text-xl text-gray-600"></i>
                        </button>
                        <div id="userMenu" class="hidden absolute right-0 mt-3 w-48 bg-white rounded-2xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.1)] border border-gray-100 py-2 z-50 transform origin-top-right transition-all">
                            <?php if (isset($_SESSION["login"])) : ?>
                                <a href="../logout.php" class="w-full flex items-center gap-3 px-5 py-3 text-sm text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors font-medium"><i class="bi bi-box-arrow-right"></i> Keluar</a>
                            <?php endif; ?>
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
            <a href="../../index.php" class="block px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-50 font-medium">Beranda</a>
            <a href="../siswa.php" class="block px-4 py-3 rounded-xl bg-primary/10 text-primary font-semibold">Siswa</a>
            <a href="../guru.php" class="block px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-50 font-medium" <?= $guru; ?>>Guru</a>
            <a href="../ktnpelanggaran.php" class="block px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-50 font-medium">Ketentuan</a>
            <?php if (isset($_SESSION["login"])) : ?>
                <div class="border-t border-gray-100 my-4 pt-2"></div>
                <a href="../logout.php" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-600 hover:bg-red-50 font-bold"><i class="bi bi-box-arrow-right"></i> Keluar</a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow pt-12 pb-24">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-[2rem] shadow-[0_8px_30px_rgba(0,0,0,0.04)] border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-secondary to-primary px-8 py-6 relative overflow-hidden">
                    <h1 class="font-serif text-2xl font-bold text-white relative z-10 flex items-center gap-3">
                        <i class="bi bi-pencil-square"></i> Ubah Data Siswa
                    </h1>
                </div>
                
                <div class="p-8">
                    <form action="" method="post" enctype="multipart/form-data" class="space-y-6">
                        <input type="hidden" name="id" value="<?= $siswa["id_siswa"]; ?>">
                        <input type="hidden" name="fotoLama" value="<?= $siswa["foto"]; ?>">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Kelas -->
                            <div>
                                <label for="kelas" class="block text-sm font-bold text-gray-700 mb-2">Kelas <span class="text-xs font-normal text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full ml-2 border border-amber-100">(wajib isi ulang)</span></label>
                                <select name="kelas" id="kelas" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-2.5 border outline-none transition-all bg-white" required>
                                    <option value="1">Pilih kelas</option>
                                    <option value="1">X</option>
                                    <option value="2">XI</option>
                                    <option value="3">XII</option>
                                </select>
                            </div>
                            
                            <!-- Jurusan -->
                            <div>
                                <label for="jurusan" class="block text-sm font-bold text-gray-700 mb-2">Jurusan <span class="text-xs font-normal text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full ml-2 border border-amber-100">(wajib isi ulang)</span></label>
                                <select name="jurusan" id="jurusan" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-2.5 border outline-none transition-all bg-white" required>
                                    <option value="1">Pilih jurusan</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- NIS -->
                        <div>
                            <label for="nis" class="block text-sm font-bold text-gray-700 mb-2">NIS</label>
                            <input type="number" id="nis" name="nis" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-2.5 border outline-none transition-all" required autocomplete="off" value="<?= $siswa["nis"]; ?>" placeholder="5 digit">
                        </div>
                        
                        <!-- Nama Lengkap -->
                        <div>
                            <label for="nama" class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-2.5 border outline-none transition-all" required autocomplete="off" value="<?= $siswa["nama_siswa"]; ?>" placeholder="Nama lengkap siswa">
                        </div>
                        
                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                            <input type="email" id="email" name="email" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-2.5 border outline-none transition-all" required autocomplete="off" value="<?= $siswa["email"]; ?>" placeholder="email@gmail.com">
                        </div>

                        <h3 class="text-lg font-bold text-gray-900 mt-8 mb-4 border-b border-gray-100 pb-2">Data Orang Tua</h3>
                        
                        <!-- Nama Orang Tua -->
                        <div>
                            <label for="nama_orang_tua" class="block text-sm font-bold text-gray-700 mb-2">Nama Orang Tua</label>
                            <input type="text" id="nama_orang_tua" name="nama_orang_tua" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-2.5 border outline-none transition-all" required autocomplete="off" value="<?= $ot["nama_orang_tua"]; ?>" placeholder="Nama lengkap orang tua">
                        </div>
                        
                        <!-- Nomor WhatsApp -->
                        <div>
                            <label for="nomor_whatsapp" class="block text-sm font-bold text-gray-700 mb-2">Nomor WhatsApp</label>
                            <input type="text" id="nomor_whatsapp" name="nomor_whatsapp" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm px-4 py-2.5 border outline-none transition-all" required autocomplete="off" value="<?= $ot["nomor_whatsapp"]; ?>" placeholder="Contoh: 081234567890">
                        </div>
                        
                        <!-- Foto -->
                        <div>
                            <label for="foto" class="block text-sm font-bold text-gray-700 mb-2">Foto Profil</label>
                            <div class="flex items-center gap-6">
                                <div class="w-16 h-16 rounded-2xl overflow-hidden shadow-sm border border-gray-100 flex-shrink-0 bg-gray-50 flex items-center justify-center">
                                    <?php if (empty($siswa["foto"])) : ?>
                                        <img src="../../img/logosmk12.png" alt="Profile" class="w-full h-full object-contain p-2">
                                    <?php else : ?>
                                        <img src="../../foto_siswa/<?= $siswa["foto"]; ?>" alt="Profile" class="w-full h-full object-cover">
                                    <?php endif; ?>
                                </div>
                                <input type="file" id="foto" name="foto" class="w-full text-sm text-gray-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 cursor-pointer focus:outline-none transition-all">
                            </div>
                        </div>
                        
                        <div class="pt-6 border-t border-gray-100 flex flex-col sm:flex-row gap-3 justify-end">
                            <a href="../data_siswa.php?id=<?= $id; ?>" class="inline-flex justify-center items-center px-6 py-2.5 rounded-xl bg-white border border-gray-200 text-gray-700 font-bold hover:bg-gray-50 transition-colors focus:ring-2 focus:ring-gray-200 focus:ring-offset-2">Batal</a>
                            <button type="submit" name="ubah" class="inline-flex justify-center items-center px-6 py-2.5 rounded-xl bg-primary text-gray-900 font-bold hover:bg-secondary transition-colors focus:ring-2 focus:ring-primary focus:ring-offset-2">
                                <i class="bi bi-check-lg mr-2"></i> Simpan Perubahan
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
                            </button>
                        </div>
                    </form>
                </div>
            </div>
<<<<<<< HEAD

=======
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

        // Dynamic AJAX loading for class to major
        $("#kelas").change(function() {
            const id_kelas = $("#kelas").val();
            if(id_kelas !== "") {
                $.ajax({
                    type: "POST",
                    dataType: "html",
                    url: "../data_lapor.php",
                    data: "kelas=" + id_kelas,
                    success: function(data) {
                        $("#jurusan").html(data);
                    }
                });
            }
        });
    </script>
</body>
</html>
=======
    <footer class="bg-white border-t border-gray-100 mt-auto pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-12 mb-16">
                <div class="md:col-span-5">
                    <div class="flex items-center gap-3 mb-6">
                        <img src="../../img/logosmk12.png" alt="Logo" class="w-12 h-12 object-contain">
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
                        <li><a href="../ktnpelanggaran.php" class="text-gray-500 hover:text-primary transition-colors font-medium">Ketentuan Pelanggaran</a></li>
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
        // Dropdown functions
        function toggleDropdown(id) {
            const dropdown = document.getElementById(id);
            // close other dropdowns
            document.querySelectorAll('#userMenu, #mobileMenu').forEach(el => {
                if(el.id !== id && !el.classList.contains('hidden')) {
                    el.classList.add('hidden');
                }
            });
            dropdown.classList.toggle('hidden');
        }

        window.addEventListener('click', function(e) {
            // Close dropdowns if clicked outside
            if (!e.target.closest('.relative') && !e.target.closest('#userMenuContainer')) {
                document.querySelectorAll('#userMenu').forEach(el => {
                    if(!el.classList.contains('hidden')) el.classList.add('hidden');
                });
            }
        });

        // AJAX for Kelas -> Jurusan
        $("#kelas").change(function() {
            const id_kelas = $("#kelas").val();
            $.ajax({
                type: "POST",
                dataType: "html",
                url: "../data_lapor.php",
                data: "kelas=" + id_kelas,
                success: function(data) {
                    $("#jurusan").html(data);
                }
            });
        });
    </script>
</body>
</html>
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
