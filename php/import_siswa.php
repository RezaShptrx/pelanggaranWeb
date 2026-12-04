<?php
session_start();
require 'functions.php';

if (!isset($_SESSION["login"])) {
    header('Location: ./login.php');
    exit;
}

if (!can_manage_siswa()) {
    header('Location: ./siswa.php');
    exit;
}

require 'SimpleXLSX.php';

if (isset($_POST["upload"])) {
    if (isset($_FILES['file_excel']['name']) && $_FILES['file_excel']['name'] != '') {
        $allowed_ext = ['xlsx'];
        $file_name = $_FILES['file_excel']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (in_array($file_ext, $allowed_ext)) {
            if ($xlsx = \Shuchkin\SimpleXLSX::parse($_FILES['file_excel']['tmp_name'])) {
                $rows = $xlsx->rows();
                $berhasil = 0;
                $gagal = 0;
                
                foreach ($rows as $index => $row) {
                    // Skip header row
                    if ($index === 0) continue;

                    // Cek jika baris kosong
                    if (empty($row[0]) && empty($row[1]) && empty($row[2])) continue;

                    $kelas = intval($row[0] ?? 0);
                    $kode_jurusan = strtoupper(trim((string)($row[1] ?? '')));
                    $nis = trim((string)($row[2] ?? ''));
                    $nama = ucwords(strtolower(trim((string)($row[3] ?? ''))));
                    $email = trim((string)($row[4] ?? ''));
                    $role_raw = strtolower(trim((string)($row[5] ?? 'siswa')));
                    $role = in_array($role_raw, ['siswa', 'osis', 'k3'], true) ? $role_raw : 'siswa';
                    $nama_orang_tua = isset($row[6]) ? ucwords(strtolower(trim((string)$row[6]))) : '';
                    $nomor_whatsapp = isset($row[7]) ? trim((string)$row[7]) : '';

                    // Validasi minimal
                    if ($kelas <= 0 || empty($nis) || empty($nama) || empty($kode_jurusan)) {
                        $gagal++;
                        continue;
                    }

                    try {
                        // Cari id_jurusan berdasarkan kode_jurusan dan id_kelas
                        $stmt_jur = mysqli_prepare($conn, "SELECT id_jurusan FROM jurusan WHERE kode_jurusan = ? AND id_kelas = ? LIMIT 1");
                        mysqli_stmt_bind_param($stmt_jur, "si", $kode_jurusan, $kelas);
                        mysqli_stmt_execute($stmt_jur);
                        $res_jur = mysqli_stmt_get_result($stmt_jur);
                        $dt_jur = $res_jur ? mysqli_fetch_assoc($res_jur) : null;
                        mysqli_stmt_close($stmt_jur);

                        if ($dt_jur) {
                            $jurusan = intval($dt_jur['id_jurusan']);
                        } else {
                            // Fallback cari tanpa id_kelas
                            $stmt_jur2 = mysqli_prepare($conn, "SELECT id_jurusan FROM jurusan WHERE kode_jurusan = ? LIMIT 1");
                            mysqli_stmt_bind_param($stmt_jur2, "s", $kode_jurusan);
                            mysqli_stmt_execute($stmt_jur2);
                            $res_jur2 = mysqli_stmt_get_result($stmt_jur2);
                            $dt_jur2 = $res_jur2 ? mysqli_fetch_assoc($res_jur2) : null;
                            mysqli_stmt_close($stmt_jur2);

                            if ($dt_jur2) {
                                $jurusan = intval($dt_jur2['id_jurusan']);
                            } else {
                                $gagal++;
                                continue;
                            }
                        }

                        // Cek NIS sudah ada atau belum
                        $stmt_nis = mysqli_prepare($conn, "SELECT id_siswa FROM siswa WHERE nis = ? LIMIT 1");
                        mysqli_stmt_bind_param($stmt_nis, "s", $nis);
                        mysqli_stmt_execute($stmt_nis);
                        $res_nis = mysqli_stmt_get_result($stmt_nis);
                        $exists = $res_nis && mysqli_num_rows($res_nis) > 0;
                        mysqli_stmt_close($stmt_nis);

                        if ($exists) {
                            $gagal++;
                            continue;
                        }

                        $default_poin = 10;
                        $hashed_pw = password_hash($nis, PASSWORD_DEFAULT);
                        $stmt_ins = mysqli_prepare($conn, "INSERT INTO siswa (`id_kelas`, `id_jurusan`, `nis`, `nama_siswa`, `email`, `jmlh_poin`, `role`, `foto`, `password`) VALUES (?, ?, ?, ?, ?, ?, ?, NULL, ?)");
                        mysqli_stmt_bind_param($stmt_ins, "iisssiss", $kelas, $jurusan, $nis, $nama, $email, $default_poin, $role, $hashed_pw);
                        mysqli_stmt_execute($stmt_ins);
                        $ok = mysqli_stmt_affected_rows($stmt_ins) > 0;
                        $inserted_id_siswa = mysqli_insert_id($conn);
                        mysqli_stmt_close($stmt_ins);

                        if ($ok) {
                            $berhasil++;
                            if (!empty($nama_orang_tua) || !empty($nomor_whatsapp)) {
                                $stmt_ortu = mysqli_prepare($conn, "INSERT INTO orang_tua (id_siswa, nama_orang_tua, nomor_whatsapp) VALUES (?, ?, ?)");
                                mysqli_stmt_bind_param($stmt_ortu, "iss", $inserted_id_siswa, $nama_orang_tua, $nomor_whatsapp);
                                mysqli_stmt_execute($stmt_ortu);
                                mysqli_stmt_close($stmt_ortu);
                            }
                        } else {
                            $gagal++;
                        }
                    } catch (mysqli_sql_exception $e) {
                        error_log('import_siswa error: ' . $e->getMessage());
                        $gagal++;
                    }
                }
                
                echo "<script>
                      alert('Import Selesai! Berhasil: $berhasil baris. Gagal/Dilewati: $gagal baris.');
                      document.location.href = './siswa.php';
                      </script>";
            } else {
                $error = \Shuchkin\SimpleXLSX::parseError();
                echo "<script>
                      alert(" . json_encode('Gagal membaca file Excel: ' . $error) . ");
                      document.location.href = './siswa.php';
                      </script>";
            }
        } else {
            echo "<script>
                  alert('Format file tidak didukung! Pastikan file berformat .xlsx');
                  document.location.href = './siswa.php';
                  </script>";
        }
    } else {
        echo "<script>
              alert('Tidak ada file yang diunggah!');
              document.location.href = './siswa.php';
              </script>";
    }
} else {
    header("Location: ./siswa.php");
}
?>
