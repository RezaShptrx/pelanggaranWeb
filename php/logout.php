<?php
session_start();

// memberhetntikan session agar balik ke halaman login
$_SESSION = [];
session_unset();
session_destroy();

// menghapus cookie
// valuenya dikosongkan dan waktunya dibuat -
<<<<<<< HEAD
setcookie('gk', '', time() - 3600, '/');
setcookie('gu', '', time() - 3600, '/');
setcookie('gr', '', time() - 3600, '/');
setcookie('sk', '', time() - 3600, '/');
setcookie('su', '', time() - 3600, '/');
setcookie('sr', '', time() - 3600, '/');
=======
setcookie('gk', '', time() - 3600);
setcookie('gu', '', time() - 3600);
setcookie('gr', '', time() - 3600);
setcookie('sk', '', time() - 3600);
setcookie('su', '', time() - 3600);
setcookie('sr', '', time() - 3600);
>>>>>>> 2d0f4ddad2d2b2f3a5817e88eb80c285213831aa

header('Location: ./login.php');
exit;
?>