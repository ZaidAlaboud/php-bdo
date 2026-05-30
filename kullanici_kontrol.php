<?php
if (session_status() == PHP_SESSION_NONE) {
    

session_start();
if (!isset($_SESSION['kullanici'])) {
    echo "<b>Erişim yetkiniz yok. Önce giriş yapmalısınız.</b>";
    header("Refresh: 3; url=index.php");
    die();
}
}
?>