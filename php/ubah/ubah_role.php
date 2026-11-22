<?php 
<<<<<<< HEAD
session_start();
require "../functions.php";

$id = isset($_GET["sk"]) ? intval($_GET["sk"]) : 0;

if (!isset($_SESSION["login"])) {
    header("Location: ../login.php");
    exit;
}

// Hanya Guru dan Admin yang berhak mengubah role siswa
if (!can_manage_siswa()) {
    echo "<script>
        alert('Akses ditolak! Anda tidak memiliki izin untuk mengubah role siswa.');
        document.location.href = '../data_siswa.php?id=$id';
    </script>";
    exit;
}

if (!isset($_GET["role"]) || $id <= 0) {
    header("Location: ../data_siswa.php?id=" . $id);
    exit;
}

$req_role = strtolower(trim($_GET["role"]));
$target_role = "siswa";
$msg = "Role siswa diperbarui";

if ($req_role === "siswa" || $req_role === "to_osis") {
    $target_role = "osis";
    $msg = "Siswa berhasil dijadikan Pengurus OSIS!";
} elseif ($req_role === "to_k3") {
    $target_role = "k3";
    $msg = "Siswa berhasil dijadikan Petugas K3!";
} elseif ($req_role === "osis" || $req_role === "k3" || $req_role === "to_siswa") {
    $target_role = "siswa";
    $msg = "Status role dikembalikan menjadi Siswa Reguler!";
}

$stmt = mysqli_prepare($conn, "UPDATE siswa SET `role` = ? WHERE id_siswa = ?");
mysqli_stmt_bind_param($stmt, "si", $target_role, $id);
mysqli_stmt_execute($stmt);
$affected = mysqli_stmt_affected_rows($stmt);
mysqli_stmt_close($stmt);

if ($affected > 0) {
    echo "<script>
            alert('$msg');
            document.location.href = '../data_siswa.php?id=$id';
          </script>";
} else {
    echo "<script>
            alert('Perubahan role gagal atau tidak ada perubahan.');
            document.location.href = '../data_siswa.php?id=$id';
          </script>";
}
?>
=======
require "../functions.php";

if(!isset($_GET["role"])) {
    header("Location: ../data_siswa.php?id=". $_GET["sk"]);
}

$role = $_GET["role"];
$id = $_GET["sk"];

if($role === "siswa") {
    mysqli_query($conn, "UPDATE siswa SET `role` = 'osis' WHERE id_siswa = $id");

    if(mysqli_affected_rows($conn) > 0) {
        echo "<script>
                alert('Siswa berhasil dijadikan OSIS!')
                document.location.href = '../data_siswa.php?id=$id';
                </script>
                ";
    } else {
        echo "<script>
                alert('Siswa gagal dijadikan OSIS!')
                document.location.href = '../data_siswa.php?id=$id';
                </script>
                ";
    }
}
elseif($role === "osis") {
    mysqli_query($conn, "UPDATE siswa SET `role` = 'siswa' WHERE id_siswa = $id");

    if(mysqli_affected_rows($conn) > 0) {
        echo "<script>
                alert('Berhasil dijadikan siswa!')
                document.location.href = '../data_siswa.php?id=$id';
                </script>
                ";
    } else {
        echo "<script>
                alert('Gagal dijadikan siswa!')
                document.location.href = '../data_siswa.php?id=$id';
                </script>
                ";
    }
}




>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa
