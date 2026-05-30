

<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title>Otel Yönetim Paneli</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    .banner-img {
      width: 100%;
      height: 300px;
      object-fit: cover;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
  </style>
</head>
<body>

<?php include("menu.php"); ?>

<div class="container mt-4">

  <div class="mb-4">
    <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1200&q=80" alt="Otel Banner" class="banner-img">
  </div>

  <div class="text-center mb-5">
    <h1 class="display-5">Hoş Geldiniz, 
    <?php if (isset($_SESSION["kullanici"])): ?>
      <span class="text-primary"><?php echo $_SESSION["kullanici"]; ?></span>
    <?php endif; ?>
    </h1>
    <p class="lead">Otel Yönetim Paneli</p>
  </div>

<div class="card border-0 shadow mb-5">
  <div class="card-body">
    <ul class="list-group list-group-flush mb-3">
      <li class="list-group-item">Oda rezervasyonları kolayca takip ve kontrol edilebilir.</li>
      <li class="list-group-item">Tüm müşteri bilgileri güvenli şekilde saklanır ve yönetilir.</li>
      <li class="list-group-item">Giriş-çıkış tarihleri hızlı şekilde ayarlanabilir.</li>
      <li class="list-group-item">Oda fotoğrafları yüklenip güncellenerek görsel katalog oluşturulabilir.</li>
    </ul>
  </div>
</div>


</div>
<?php include("footer.php"); ?>
</body>
</html>
