<?php
session_start();
include __DIR__ . "/php/bd_conect.php";

// Fetch homepage content
$sql = "SELECT * FROM site_home LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $home = $result->fetch_assoc();
} else {
    die("Error: No homepage content found.");
}

// Fetch company data (logo)
$sqlEmpresa = "SELECT * FROM empresa LIMIT 1";
$resultEmpresa = $conn->query($sqlEmpresa);

if ($resultEmpresa->num_rows > 0) {
    $empresa = $resultEmpresa->fetch_assoc();
} else {
    die("Error: No company data found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo $home['titulo_en']; ?></title>
<link rel="stylesheet" href="/MINAN.NOVO/css/style.css">
</head>

<body>

<header class="navbar">
  <div class="logo">
    <img src="/MINAN.NOVO/<?php echo $empresa['logo_url']; ?>" alt="Logo">
  </div>

  <?php include __DIR__ . "/menu.php"; ?>
</header>

<!-- SLIDER -->
<div class="slider">
  <div class="slide" style="background-image: url('/MINAN.NOVO/<?php echo $home['slide1']; ?>');"></div>
  <div class="slide" style="background-image: url('/MINAN.NOVO/<?php echo $home['slide2']; ?>');"></div>
  <div class="slide" style="background-image: url('/MINAN.NOVO/<?php echo $home['slide3']; ?>');"></div>

  <div class="hero-text">
    <h1><?php echo $home['titulo_en']; ?></h1>
    <p><?php echo $home['subtitulo_en']; ?></p>
    <a href="<?php echo $home['botao_link']; ?>" class="btn">
      <?php echo $home['botao_texto_en']; ?>
    </a>
  </div>
</div>

</body>
</html>
