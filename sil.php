<?php
session_start();
if (!isset($_SESSION["kullanici"])) {
  header("Location: giris.php");
  exit();
}
?>

<body>
<?php
include("menu.php");
include("kullanici_kontrol.php");
?>

<?php
include('baglan.php');
$id = $_GET["id"];

$sorgu = $baglan->prepare("DELETE FROM odalar WHERE id=?");
$sil = $sorgu->execute(array($id));
if ($sorgu->rowCount() > 0) {
    echo $sorgu->rowCount() . " <b>Rezervasyon silindi</b>";
    header("Refresh: 3; url=listele.php");
} else {
    echo $sorgu->rowCount() . " <b>Bir Sorun Oluştu</b>";
}

$baglan = null;
?>
</body>
</html>