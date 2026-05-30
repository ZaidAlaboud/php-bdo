<?php
session_start();
if (!isset($_SESSION["kullanici"])) {
  header("Location: giris.php");
  exit();
}

include("menu.php");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>Oda Ekle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Yeni Oda Ekle</h4>
                </div>
                <div class="card-body">
                    <form method="post" action="ekle.php" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="odano" class="form-label">Oda Numarası</label>
                            <input type="text" class="form-control" name="odano" id="odano" required>
                        </div>

                        <div class="mb-3">
                            <label for="yataksayi" class="form-label">Yatak Sayısı</label>
                            <input type="number" class="form-control" name="yatak_sayi" id="yataksayi" required min="1">
                        </div>

                        <div class="mb-3">
                            <label for="isim" class="form-label">Rezervasyon Sahibi</label>
                            <input type="text" class="form-control" name="isim" id="isim" required>
                        </div>

                        <div class="mb-3">
                            <label for="son_tarih" class="form-label">Rezervasyon Bitiş Tarihi</label>
                            <input type="date" class="form-control" name="son_tarih" id="son_tarih" required>
                        </div>

                        <div class="mb-3">
                            <label for="resim" class="form-label">Oda Resmi</label>
                            <input type="file" class="form-control" name="resim" id="resim" required accept="image/*">
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" name="kaydet" class="btn btn-dark btn-lg">
                                <i class="fas fa-save me-2"></i>Odayı Kaydet
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
