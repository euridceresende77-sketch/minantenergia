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

// Fetch technical resources
$sql = "SELECT * FROM recursos_tecnicos ORDER BY nome ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>MINANTENERGIA RESOURCES</title>

<link rel="stylesheet" href="/MINAN.NOVO/css/style.css">
</head>

<body>

<header class="navbar">
   <div class="logo">
      <img src="/MINAN.NOVO/<?php echo $empresa['logo_url']; ?>" alt="Logo">
   </div>

   <?php include __DIR__ . "/menu.php"; ?>
</header>

<div class="container">

  <h1>MINANTENERGIA RESOURCES</h1>

  <h2>OUR TECHNICAL RESOURCES</h2>

  <ul>
    <?php while($row = $result->fetch_assoc()): ?>
      <li>– <?= $row['nome'] ?></li>
    <?php endwhile; ?>
  </ul>

</div>

<footer>
  &copy; 2026 MINANTENERGIA, LDA — All rights reserved.
</footer>

</body>
</html>
