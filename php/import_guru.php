<?php
session_start();
require 'functions.php';

if (!isset($_SESSION["login"])) {
    header('Location: ./login.php');
    exit;
}

if (!can_manage_guru()) {
    header('Location: ./guru.php');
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

                    $nip = trim((string)($row[0] ?? ''));
                    $nama = ucwords(strtolower(trim((string)($row[1] ?? ''))));
                    $email = trim((string)($row[2] ?? ''));
                    $role_raw = strtolower(trim((string)($row[3] ?? 'guru')));
                    $role = ($role_raw === 'admin') ? 'admin' : 'Guru';

                    if (empty($nip) || empty($nama)) {
                        $gagal++;
                        continue;
                    }

                    try {
                        $stmt_cek = mysqli_prepare($conn, "SELECT id_guru FROM guru_pembina WHERE nip = ?");
                        mysqli_stmt_bind_param($stmt_cek, "s", $nip);
                        mysqli_stmt_execute($stmt_cek);
                        $res_cek = mysqli_stmt_get_result($stmt_cek);
                        $exists = $res_cek && mysqli_num_rows($res_cek) > 0;
                        mysqli_stmt_close($stmt_cek);

                        if ($exists) {
                            $gagal++;
                            continue;
                        }

                        $hashed_pw = password_hash($nip, PASSWORD_DEFAULT);
                        $stmt_ins = mysqli_prepare($conn, "INSERT INTO guru_pembina (`nip`, `nama_guru`, `email`, `role`, `password`) VALUES (?, ?, ?, ?, ?)");
                        mysqli_stmt_bind_param($stmt_ins, "sssss", $nip, $nama, $email, $role, $hashed_pw);
                        mysqli_stmt_execute($stmt_ins);
                        $ok = mysqli_stmt_affected_rows($stmt_ins) > 0;
                        mysqli_stmt_close($stmt_ins);

                        if ($ok) {
                            $berhasil++;
                        } else {
                            $gagal++;
                        }
                    } catch (mysqli_sql_exception $e) {
                        error_log('import_guru error: ' . $e->getMessage());
                        $gagal++;
                    }
                }
                
                echo "<script>
                      alert('Import Selesai! Berhasil: $berhasil baris. Gagal/Dilewati: $gagal baris.');
                      document.location.href = './guru.php';
                      </script>";
            } else {
                $error = \Shuchkin\SimpleXLSX::parseError();
                echo "<script>
                      alert(" . json_encode('Gagal membaca file Excel: ' . $error) . ");
                      document.location.href = './guru.php';
                      </script>";
            }
        } else {
            echo "<script>
                  alert('Format file tidak didukung! Pastikan file berformat .xlsx');
                  document.location.href = './guru.php';
                  </script>";
        }
    } else {
        echo "<script>
              alert('Tidak ada file yang diunggah!');
              document.location.href = './guru.php';
              </script>";
    }
} else {
    header("Location: ./guru.php");
}
?>
