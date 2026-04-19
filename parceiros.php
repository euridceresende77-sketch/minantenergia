<?php
session_start();
include __DIR__ . "/php/bd_conect.php";

// Fetch company data (logo)
$sqlEmpresa = "SELECT * FROM empresa LIMIT 1";
$resultEmpresa = $conn->query($sqlEmpresa);

if ($resultEmpresa->num_rows > 0) {
    $empresa = $resultEmpresa->fetch_assoc();
} else {
    die("Error: No data found in 'empresa' table.");
}

// Fetch partners
$sql = "SELECT * FROM parceiros ORDER BY id ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
     <meta charset="UTF-8">
     <title>Partners - MINANTENERGIA</title>

     <link rel="stylesheet" href="/MINAN.NOVO/css/style.css">

     <style>
        .partner-item {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 12px;
        }
     </style>
</head>

<body>

<header class="navbar">
 <div class="logo">
    <img src="/MINAN.NOVO/<?php echo $empresa['logo_url']; ?>" alt="Logo">
 </div>

 <?php include __DIR__ . "/menu.php"; ?>
</header>

<div class="container">

<h1 style="color:#d35400; margin-top:40px;">
    MINANTENERGIA PARTNERS
</h1>

<div class="lista-parceiros" style="margin-top:20px;">

<?php while($row = $result->fetch_assoc()): ?>

  <div class="partner-item">
      <?php echo $row['nome_en']; ?>
  </div>

<?php endwhile; ?>

</div>

</div>

<footer>
  &copy; 2026 MINANTENERGIA, LDA — All rights reserved.
</footer>

</body>
</html>
