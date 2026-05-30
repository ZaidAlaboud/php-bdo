<?php
session_start();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title>Otel Yönetim - Giriş</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

<div class="container vh-100 d-flex align-items-center justify-content-center">
  <div class="col-md-5">
    <div class="card border-0 shadow-lg">
      <div class="card-header bg-dark text-white text-center py-3">
        <h4 class="mb-0"><i class="fas fa-hotel me-2"></i>Otel Yönetim Paneli</h4>
      </div>
      <div class="card-body p-4">
        <h5 class="text-center mb-4 text-secondary">Yönetici Girişi</h5>
        <form method="post" action="giris.php">
          <div class="mb-3">
            <label class="form-label">Kullanıcı Adı</label>
            <div class="input-group">
              <span class="input-group-text bg-light"><i class="fas fa-user text-secondary"></i></span>
              <input type="text" class="form-control" name="kullanici" placeholder="Kullanıcı adınızı girin" required>
            </div>
          </div>
          <div class="mb-4">
            <label class="form-label">Şifre</label>
            <div class="input-group">
              <span class="input-group-text bg-light"><i class="fas fa-lock text-secondary"></i></span>
              <input type="password" class="form-control" name="sifre" placeholder="Şifrenizi girin" required>
            </div>
          </div>
          <div class="d-grid mb-3">
            <button type="submit" name="giris" class="btn btn-dark btn-lg py-2">
              <i class="fas fa-sign-in-alt me-2"></i>Giriş Yap
            </button>
          </div>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
          include("baglan.php");
          $kullanici = $_POST["kullanici"];
          $sifre = $_POST["sifre"];

          $sorgu = $baglan->prepare("SELECT * FROM kullanicilar WHERE kullanici=? AND sifre=?");
          $sorgu->execute([$kullanici, $sifre]);

          if ($sorgu->rowCount() > 0) {
            $_SESSION["kullanici"] = $kullanici;
            echo '<div class="alert alert-success mt-3 text-center">Giriş başarılı. Yönlendiriliyorsunuz...</div>';
            header("Refresh: 2; url=index.php");
          } else {
            echo '<div class="alert alert-danger mt-3 text-center">Hata Oluştu</div>';
          }
        }
        ?>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script