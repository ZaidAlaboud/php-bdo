<?php
include("baglan.php");

$id         = $_POST["id"];
$odano      = $_POST["odano"];
$yatak_sayi = $_POST["yatak_sayi"];
$isim       = $_POST["isim"];
$son_tarih  = $_POST["son_tarih"];
$eski_resim = $_POST["eski_resim"];
$resim_yolu = $eski_resim;

if (!empty($_FILES["resim"]["name"])) {
    $yuklenen_ad = $_FILES["resim"]["name"];
    $gecici_ad   = $_FILES["resim"]["tmp_name"];
    $hedef_klasor = "resimler/";
    $yeni_ad = uniqid() . "_" . basename($yuklenen_ad);
    $hedef_yol = $hedef_klasor . $yeni_ad;

    if (!is_dir($hedef_klasor)) {
        mkdir($hedef_klasor, 0755, true);
    }

    if (move_uploaded_file($gecici_ad, $hedef_yol)) {
        $resim_yolu = $hedef_yol;
        if (file_exists($eski_resim)) {
            unlink($eski_resim);
        }
    }
}

$sorgu = $baglan->prepare("UPDATE odalar SET odano = ?, yatak_sayi = ?, isim = ?, son_tarih = ?, resim = ? WHERE id = ?");
$guncelle = $sorgu->execute([$odano, $yatak_sayi, $isim, $son_tarih, $resim_yolu, $id]);

if ($guncelle) {
    echo "<div class='alert alert-success text-center mt-4'>Veri Guncellenmis Yonlendiriliyorsun</div>";
    header("Refresh: 2; url=listele.php");
} else {
    echo "<div class='alert alert-danger text-center mt-4'>Hata Oluştu</div>";
}
$baglan = null;
?>
