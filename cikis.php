<?php
session_start();
session_destroy();
echo "<b>Oturum Sonlanirildi, Yonlendiriliyorsun...</b>";
header("Refresh: 3; url=index.php");
?>