<?php
session_start();
if (!isset($_SESSION["kullanici"])) {
  header("Location: giris.php");
  exit();
}

include("baglan.php");
$sorgu = $baglan->prepare("SELECT * FROM odalar WHERE id = ?");
$sorgu->execute([$_GET["id"]]);
$satir = $sorgu->fetch();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8" />
    <title>Oda Güncelle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include("menu.php"); ?>
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-dark text-white">Oda Bilgilerini Güncelle</div>
        <div class="card-body">
            <form method="post" action="guncelle.php" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $satir['id'] ?>">
                <input type="hidden" name="eski_resim" value="<?= $satir['resim'] ?>">

                <div class="mb-3">
                    <label for="odano" class="form-label">Oda Numarası</label>
                    <input type="text" class="form-control" name="odano" value="<?= $satir['odano'] ?>" required>
                </div>

                <div class="mb-3">
                    <label for="yatak_sayi" class="form-label">Yatak Sayısı</label>
                    <input type="number" class="form-control" name="yatak_sayi" value="<?= $satir['yatak_sayi'] ?>" required>
                </div>

                <div class="mb-3">
                    <label for="isim" class="form-label">Rezervasyon Sahibi</label>
                    <input type="text" class="form-control" name="isim" value="<?= $satir['isim'] ?>" required>
                </div>

                <div class="mb-3">
                    <label for="son_tarih" class="form-label">Rezervasyon Bitiş Tarihi</label>
                    <input type="date" class="form-control" name="son_tarih" value="<?= $satir['son_tarih'] ?>" required>
                </div>

                <div class="mb-3">
                    <label for="resim" class="form-label">Yeni Resim (isteğe bağlı)</label>
                    <input type="file" class="form-control" name="resim" accept="image/*">
                    <img src="<?= $satir['resim'] ?>" width="150" class="mt-2">
                </div>

                <div class="mb-3">
                    <input type="submit" class="btn btn-primary" value="Güncelle">
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
