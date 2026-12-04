<?php
session_start();
require 'functions.php';

if (!isset($_SESSION["login"])) {
    header('Location: ./login.php');
    exit;
}

if (!can_manage_ketentuan()) {
    header('Location: ./ktnpelanggaran.php');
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

                    if (empty($row[0]) && empty($row[1])) continue;

                    $jenis_plgr = strtolower(trim((string)($row[0] ?? '')));
                    $det_plgr = ucfirst(trim((string)($row[1] ?? '')));
                    $poin_plgr = intval($row[2] ?? 0);

                    if (empty($jenis_plgr) || empty($det_plgr) || $poin_plgr <= 0) {
                        $gagal++;
                        continue;
                    }

                    try {
                        $stmt_ins = mysqli_prepare($conn, "INSERT INTO ket_pelanggaran (`jenis_pelanggaran`, `det_pelanggaran`, `poin_pelanggaran`) VALUES (?, ?, ?)");
                        mysqli_stmt_bind_param($stmt_ins, "ssi", $jenis_plgr, $det_plgr, $poin_plgr);
                        mysqli_stmt_execute($stmt_ins);
                        $ok = mysqli_stmt_affected_rows($stmt_ins) > 0;
                        mysqli_stmt_close($stmt_ins);

                        if ($ok) {
                            $berhasil++;
                        } else {
                            $gagal++;
                        }
                    } catch (mysqli_sql_exception $e) {
                        error_log('import_plgr error: ' . $e->getMessage());
                        $gagal++;
                    }
                }
                
                echo "<script>
                      alert('Import Selesai! Berhasil: $berhasil baris. Gagal/Dilewati: $gagal baris.');
                      document.location.href = './ktnpelanggaran.php';
                      </script>";
            } else {
                $error = \Shuchkin\SimpleXLSX::parseError();
                echo "<script>
                      alert(" . json_encode('Gagal membaca file Excel: ' . $error) . ");
                      document.location.href = './ktnpelanggaran.php';
                      </script>";
            }
        } else {
            echo "<script>
                  alert('Format file tidak didukung! Pastikan file berformat .xlsx');
                  document.location.href = './ktnpelanggaran.php';
                  </script>";
        }
    } else {
        echo "<script>
              alert('Tidak ada file yang diunggah!');
              document.location.href = './ktnpelanggaran.php';
              </script>";
    }
} else {
    header("Location: ./ktnpelanggaran.php");
}
?>
