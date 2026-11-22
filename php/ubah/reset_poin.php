<?php
<<<<<<< HEAD
session_start();
require '../functions.php';

if (!isset($_SESSION["login"])) {
    header("Location: ../login.php");
    exit;
}

if (!can_reset_poin()) {
    echo "<script>
        alert('Akses ditolak! Hanya Administrator yang memiliki hak reset poin.');
        document.location.href = '../siswa.php';
    </script>";
    exit;
}

// Hanya izinkan pemanggilan melalui metode POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "<script>
        alert('Permintaan tidak valid. Reset poin harus dikonfirmasi melalui formulir keamanan.');
        document.location.href = '../siswa.php';
    </script>";
    exit;
}

// Validasi Token Keamanan CSRF
$csrf_token = $_POST["csrf_token"] ?? "";
if (!verify_csrf_token($csrf_token)) {
    echo "<script>
        alert('Token keamanan tidak valid atau telah kedaluwarsa. Silakan coba lagi.');
        document.location.href = '../siswa.php';
    </script>";
    exit;
}

// Validasi Frasa Konfirmasi Tertulis
$konfirmasi = trim($_POST["konfirmasi"] ?? "");
if ($konfirmasi !== "RESET-POIN-TAHUNAN") {
    echo "<script>
        alert('Gagal! Frasa konfirmasi tidak sesuai. Harap ketik persis: RESET-POIN-TAHUNAN');
        document.location.href = '../siswa.php';
    </script>";
    exit;
}

// Validasi Re-Autentikasi Kata Sandi Administrator
$password_admin = $_POST["password_admin"] ?? "";
if (!verify_admin_password($password_admin)) {
    echo "<script>
        alert('Gagal! Kata sandi Administrator yang Anda masukkan salah. Tindakan reset dibatalkan demi keamanan.');
        document.location.href = '../siswa.php';
    </script>";
    exit;
}

// Eksekusi Reset Poin & Pembersihan Data
if (reset_poin() > 0) {
    echo "<script>
        alert('Sukses! Poin seluruh siswa berhasil di-reset menjadi 10, serta seluruh riwayat pelanggaran dan prestasi telah dibersihkan secara permanen.');
        document.location.href = '../siswa.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal mengeksekusi reset poin atau tidak ada data yang berubah.');
        document.location.href = '../siswa.php';
    </script>";
}
exit;
?>
=======
if(isset($_SESSION["guru"])) {
    echo "<script>
            alert('Hanya admin yang punya hak reset poin!');
            document.location.href = '../logout.php';
        </script>";
}

if(isset($_SESSION["osis"])) {
    echo "<script>
            alert('Hanya admin yang punya hak reset poin!');
            document.location.href = '../logout.php';
        </script>";
}

if(isset($_SESSION["siswa"])) {
    echo "<script>
            alert('Hanya admin yang punya hak reset poin!');
            document.location.href = '../logout.php';
        </script>";
}

require "../functions.php";

if(reset_poin() > 0) {
    echo "<script>
              alert('Poin berhasil di reset!');
              document.location.href = '../siswa.php';
              </script>";
    } else {
        echo "<script>
              alert('Poin gagal di reset!');
              document.location.href = '../siswa.php';
              </script>";
    }
?>
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
