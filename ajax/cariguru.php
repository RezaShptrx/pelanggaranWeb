<?php
<<<<<<< HEAD
session_start();
require '../php/functions.php';

if (!can_view_guru()) {
    exit;
}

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

$semua_personel = array_merge($guru_list, $k3_list);
$jumlah_data = count($semua_personel);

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
                            <p class="font-bold text-slate-700">Tidak ada data personil ditemukan</p>
                            <p class="text-xs text-slate-400 mt-1">Coba sesuaikan kata kunci pencarian.</p>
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
=======
require '../php/functions.php';

$jmlh_guru = query("SELECT * FROM guru_pembina");

$batas = 10;
$halaman = isset($_GET["halaman"])?(int)$_GET["halaman"] : 1;
$halaman_awal = ($halaman>1) ? ($halaman * $batas) - $batas : 0;
$previous = $halaman - 1;
$next = $halaman + 1;

$keyword = $_GET["keyword"];

$query = "SELECT id_guru, nip, nama_guru, email FROM guru_pembina WHERE
          nip LIKE '$keyword%' OR
          nama_guru LIKE '%$keyword%'
          LIMIT 10
          ";

$guru_sekolah = query($query);

if(empty($_GET["keyword"])) {
    $jumlah_data = count($jmlh_guru);
} else {
    $jumlah_data = count($guru_sekolah);
}

$total_halaman = ceil($jumlah_data/$batas);
$nomor = $halaman_awal+1;
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guru | SMKN 12 JAKARTA</title>
</head>
<body>  
    <section style="margin: 0 -12px 0 -12px">
        <div class="container-lg" id="container_guru">
            <div class="table-responsive-sm">
                <table border="1" cellpadding="10" cellspacing="0" class="table table-bordered table-hover text-center">
                    <thead class="table-light">
                        <th class="align-middle">No.</th>
                        <th class="align-middle">Nama</th>
                        <th class="align-middle">NIP / NUPTK</th>
                    </thead>
                    <?php foreach( $guru_sekolah as $guru) : ?>
                    <tbody>
                        <th><?= $nomor++; ?></th>
                        <td class="text-start"><a href="../php/data_guru.php?id=<?= $guru["id_guru"]; ?>"><?= $guru["nama_guru"]; ?></a></td>
                        <td><?= $guru["nip"]; ?></td>
                        <td style="width:3rem;">
                            <div class="dropdown">
                                <button class="btn" type="button" id="actionMenu" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="actionMenu">
                                    <li><a class="dropdown-item" href="../php/hapus/hapus_guru.php?id=<?= $guru["id_guru"]; ?>" onclick="return confirm('Hapus data?')">Hapus</a></li>
                                    <li><a class="dropdown-item" href="../php/ubah/ubah_guru.php?id=<?= $guru["id_guru"]; ?>">Ubah</a></li>
                                </ul>
                            </div>
                        </td>
                    </tbody>
                    <?php endforeach; ?>
                </table>
                <nav>
                    <ul class="pagination justify-content-center">
                        <li class="page-item">
                            <a  class="page-link text-dark" <?php if($halaman > 1){echo "href='?halaman=$previous'";} ?>><span aria-hidden="true">&laquo;</span></a>
                        </li>
                        <?php for($i=1;$i<=$total_halaman;$i++) : ?>
                        <li class="page-item">
                            <a href="?halaman=<?= $i; ?>" class="page-link text-dark"><?= $i; ?></a>
                        </li>
                        <?php endfor; ?>
                        <li class="page-item">
                            <a class="page-link text-dark" <?php if($halaman < $total_halaman){echo "href='?halaman=$next'";} ?>><span aria-hidden="true">&raquo;</span></a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </section>

</body>
</html>
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
