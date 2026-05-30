<!DOCTYPE html>
<html>
<body>
<?php
include("menu.php");

$odano      = $_POST["odano"];
$yataksayi  = $_POST["yatak_sayi"];
$isim       = $_POST["isim"];
$son_tarih  = $_POST["son_tarih"];

$yukleme = "resimler/" . $_FILES["resim"]["name"];

if ($_FILES["resim"]["size"] > 1024 * 1024 * 2) {
    echo "Resim boyutu büyük.";
} else {
    $uzanti = pathinfo($_FILES["resim"]["name"], PATHINFO_EXTENSION);
    if ($uzanti == "jpg" || $uzanti == "jpeg" || $uzanti == "png" || $uzanti == "gif") {
        move_uploaded_file($_FILES["resim"]["tmp_name"], $yukleme);
    } else {
        echo "Dosyanız resim formatında değil.";
    }
}

include("baglan.php");

$sorgu = $baglan->prepare("INSERT INTO odalar (odano, yatak_sayi, isim, son_tarih, resim) VALUES (?, ?, ?, ?, ?)");
$ekle = $sorgu->execute(array($odano, $yataksayi, $isim, $son_tarih, $yukleme));

if ($ekle) {
    echo "<b>Başarıyla Eklendi</b>";
    header("Refresh: 3; url=listele.php");
} else {
    echo "<b>Bir Sorun Oluştu</b>";
}

$baglan = null;
?>
</body>
</html>
