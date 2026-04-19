<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bd_minantenergia";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection error: " . $conn->connect_error);
}

// Fetch company data (logo)
$sqlEmpresa = "SELECT * FROM empresa LIMIT 1";
$resultEmpresa = $conn->query($sqlEmpresa);

if ($resultEmpresa->num_rows > 0) {
    $empresa = $resultEmpresa->fetch_assoc();
} else {
    die("No data found in 'empresa' table.");
}

// Fetch slides for services page
$slides = $conn->query("SELECT * FROM slider_servicos ORDER BY id ASC");

// Fetch services by category
$sqlA = "SELECT * FROM servicos WHERE categoria = 'Technical Services' ORDER BY id ASC";
$sqlB = "SELECT * FROM servicos WHERE categoria = 'Occupational Health & Safety' ORDER BY id ASC";

$servicosA = $conn->query($sqlA);
$servicosB = $conn->query($sqlB);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Services | MINANTENERGIA</title>

<link rel="stylesheet" href="/MINAN.NOVO/css/style.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
</head>

<body>

<header class="navbar">
  <div class="logo">
      <img src="/MINAN.NOVO/<?php echo $empresa['logo_url']; ?>" alt="Logo">
  </div>

  <?php include __DIR__ . "/menu.php"; ?>
</header>

<div class="container">

  <!-- SLIDESHOW -->
  <div class="swiper mySwiper">
    <div class="swiper-wrapper">
      <?php while($slide = $slides->fetch_assoc()): ?>
        <div class="swiper-slide">
            <img src="/MINAN.NOVO/<?php echo $slide['imagem']; ?>" alt="">
        </div>
      <?php endwhile; ?>
    </div>

    <div class="swiper-pagination"></div>
    <div class="swiper-button-prev"></div>
    <div class="swiper-button-next"></div>
  </div>

  <h1>OUR SERVICES</h1>

  <!-- CATEGORY A -->
  <h2>A — Technical Services</h2>
  <ul>
    <?php while($s = $servicosA->fetch_assoc()): ?>
      <li>
        <li><?= $s['titulo'] ?></li>
        <?php if(!empty($s['descricao'])): ?>
          — <?= $s['descricao'] ?>
        <?php endif; ?>
      </li>
    <?php endwhile; ?>
  </ul>

  <!-- CATEGORY B -->
  <h2>B — Occupational Health & Safety</h2>
  <ul>
    <?php while($s = $servicosB->fetch_assoc()): ?>
      <li>
       <li><?= $s['titulo'] ?></li>
        <?php if(!empty($s['descricao'])): ?>
          — <?= $s['descricao'] ?>
        <?php endif; ?>
      </li>
    <?php endwhile; ?>
  </ul>

</div>

<footer>
  &copy; 2026 MINANTENERGIA, LDA — All rights reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
  var swiper = new Swiper(".mySwiper", {
    loop: true,
    autoplay: {
      delay: 3000,
      disableOnInteraction: false
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
  });
</script>

</body>
</html>

