<?php
include("baglan.php");
$sorgu = $baglan->prepare("SELECT * from odalar");
$sorgu->execute();
include("menu.php");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Rezervasyonlar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container my-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold">Otel Rezervasyon Listesi</h2>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>ID</th>
                    <th>Oda No</th>
                    <th>Yatak Sayısı</th>
                    <th>Rezervasyon Sahibi</th>
                    <th>Başlangıç Tarihi</th>
                    <th>Bitiş Tarihi</th>
                    <th>Resim</th>
                    <th>İşlemler</th>
                </tr>
            </thead>
            <tbody class="text-center">
                <?php foreach($sorgu as $satir): ?>
                <tr>
                    <td><?= $satir["id"] ?></td>
                    <td><?= $satir["odano"] ?></td>
                    <td><?= $satir["yatak_sayi"] ?></td>
                    <td><?= $satir["isim"] ?></td>
                    <td><?= $satir["tarih"] ?></td>
                    <td><?= $satir["son_tarih"] ?></td>
                    <td><img src="<?= $satir["resim"] ?>" width="90" height="60" class="img-thumbnail" alt="oda"></td>
                    <td>
  <a href="guncelle_form.php?id=<?= $satir["id"] ?>" class="btn btn-sm btn-dark">Güncelle</a>
  <a href="sil.php?id=<?= $satir["id"] ?>" class="btn btn-sm btn-light border">Sil</a>
</td>

                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include("footer.php"); ?>
</body>
</html>

<?php $baglan = null; ?>
