<?php
session_start();
session_unset();
session_destroy();
header('Location: index.php'); // ganti ini dengan halaman beranda kamu
exit;
