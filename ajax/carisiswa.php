<?php
session_start();

if (isset($_SESSION["osis"])) {
    $osis = 'hidden';
} else {
    $osis = "";
}

require '../php/functions.php';

<<<<<<< HEAD
$batas = 50;
$halaman = isset($_GET["halaman"]) ? (int)$_GET["halaman"] : 1;
if ($halaman < 1) $halaman = 1;
=======
$jmlh_siswa = query("SELECT * FROM siswa");

$batas = 50;
$halaman = isset($_GET["halaman"]) ? (int)$_GET["halaman"] : 1;
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
$halaman_awal = ($halaman > 1) ? ($halaman * $batas) - $batas : 0;
$previous = $halaman - 1;
$next = $halaman + 1;

<<<<<<< HEAD
$keyword_input = isset($_GET["keyword"]) ? trim($_GET["keyword"]) : "";
$filter_kelas = isset($_GET["kelas"]) ? trim($_GET["kelas"]) : "";
$filter_jurusan = isset($_GET["jurusan"]) ? trim($_GET["jurusan"]) : "";

$where_clauses = [];
if ($keyword_input != "") {
    $clean_kw = mysqli_real_escape_string($conn, $keyword_input);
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
$keyword_input = isset($_GET["keyword"]) ? $_GET["keyword"] : "";
$filter_kelas = isset($_GET["kelas"]) ? $_GET["kelas"] : "";
$filter_jurusan = isset($_GET["jurusan"]) ? $_GET["jurusan"] : "";

$where_clauses = [];
if ($keyword_input != "") {
    $where_clauses[] = "(siswa.nis LIKE '%$keyword_input%' OR siswa.nama_siswa LIKE '%$keyword_input%')";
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

$query = "SELECT siswa.id_siswa, siswa.id_kelas, siswa.id_jurusan, siswa.nis, 
<<<<<<< HEAD
      siswa.nama_siswa, siswa.role, siswa.jmlh_poin, siswa.foto, kelas.nama_kelas, jurusan.kode_jurusan FROM siswa 
=======
      siswa.nama_siswa, siswa.jmlh_poin, kelas.nama_kelas, jurusan.kode_jurusan FROM siswa 
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
      INNER JOIN kelas ON siswa.id_kelas=kelas.id_kelas 
      INNER JOIN jurusan ON siswa.id_jurusan=jurusan.id_jurusan" . $where_sql . " ORDER BY jmlh_poin, nama_kelas LIMIT $halaman_awal, $batas";

$siswa_sekolah = query($query);

<<<<<<< HEAD
$query_count = "SELECT siswa.id_siswa FROM siswa INNER JOIN kelas ON siswa.id_kelas=kelas.id_kelas INNER JOIN jurusan ON siswa.id_jurusan=jurusan.id_jurusan" . $where_sql;
$jumlah_data = count(query($query_count));

$total_halaman = ceil($jumlah_data / $batas);
if ($total_halaman < 1) $total_halaman = 1;
$nomor = $halaman_awal + 1;
?>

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
                <?php if (empty($siswa_sekolah)) : ?>
                    <tr>
                        <td colspan="6" class="py-12 text-center text-slate-400">
                            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 mb-3">
                                <i class="bi bi-inbox text-2xl"></i>
                            </div>
                            <p class="font-bold text-slate-700">Tidak ada data siswa ditemukan</p>
                            <p class="text-xs text-slate-400 mt-1">Coba sesuaikan kata kunci pencarian atau filter.</p>
                        </td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($siswa_sekolah as $siswa) : ?>
                        <?php 
                        $jmlh_poin = intval($siswa["jmlh_poin"]);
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
=======
$query_count = "SELECT * FROM siswa INNER JOIN kelas ON siswa.id_kelas=kelas.id_kelas INNER JOIN jurusan ON siswa.id_jurusan=jurusan.id_jurusan" . $where_sql;
$jumlah_data = count(query($query_count));

$total_halaman = ceil($jumlah_data / $batas);
$nomor = $halaman_awal + 1;

?>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siswa | SMKN 12 JAKARTA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../css/umum.css">
</head>

<body>
    <section style="margin: 0 -12px 0 -12px">
        <div class="container-lg " id="container_siswa">
            <div class="table-responsive-sm">
                <table border="1" cellpadding="10" cellspacing="0" class="table table-bordered table-hover text-center">
                    <thead class="table-light">
                        <th class="align-middle">No.</th>
                        <th class="align-middle" <?= $osis; ?>>NIS</th>
                        <th class="align-middle">Nama</th>
                        <th class="align-middle">Poin</th>
                        <th class="align-middle">Kelas</th>
                    </thead>
                    <?php foreach ($siswa_sekolah as $siswa) : ?>
                        <?php 
                        $jmlh_poin = intval($siswa["jmlh_poin"]);
                        ?>
                        <tbody>
                            <th><?= $nomor++; ?></th>
                            <td <?= $osis; ?>><?= $siswa["nis"]; ?></td>
                            <td class="text-start ps-3"><a href="./data_siswa.php?id=<?= $siswa["id_siswa"]; ?>" class=""><?= $siswa["nama_siswa"]; ?></a></td>
                            <td>
                                <?php if ($jmlh_poin > 0) : ?>
                                    <?= $siswa["jmlh_poin"]; ?>
                                <?php else : ?>
                                    Drop Out
                                <?php endif; ?>
                            </td>
                            <td><?= $siswa["nama_kelas"]; ?> <?= $siswa["kode_jurusan"]; ?></td>
                        </tbody>
                    <?php endforeach; ?>
                </table>
                <nav class="mt-4">
                    <?php 
                        $qs = $_GET;
                        unset($qs['halaman']);
                        $query_string = http_build_query($qs);
                        $query_string = $query_string ? '&' . $query_string : '';
                    ?>
                    <ul class="pagination justify-content-center">
                        <li class="page-item">
                            <a class="page-link text-dark" <?php if ($halaman > 1) {
                                                                echo "href='?halaman=$previous$query_string'";
                                                            } ?>><span aria-hidden="true">&laquo;</span></a>
                        </li>
                        <?php for ($i = 1; $i <= $total_halaman; $i++) : ?>
                            <li class="page-item">
                                <a href="?halaman=<?= $i; ?><?= $query_string ?>" class="page-link text-dark"><?= $i; ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item">
                            <a class="page-link text-dark" <?php if ($halaman < $total_halaman) {
                                                                echo "href='?halaman=$next$query_string'";
                                                            } ?>><span aria-hidden="true">&raquo;</span></a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>

</html>
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
