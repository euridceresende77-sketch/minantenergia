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

// Fetch clients
$sql = "SELECT * FROM clientes ORDER BY id ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
     <meta charset="UTF-8">
     <title>Clients - MINANTENERGIA</title>

     <link rel="stylesheet" href="/MINAN.NOVO/css/style.css">

     <style>
        .texto-intro {
            margin-top: 40px;
            font-size: 18px;
            line-height: 1.6;
        }

        .lista-clientes {
            margin-top: 40px;
        }

        .cliente-item {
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
    MINANTENERGIA CLIENTS
</h1>

<div class="texto-intro">

    <p>We always aim to offer our clients two essential aspects:</p>

    <ul>
        <li>Peace of mind and confidence in the services we provide.</li>
    </ul>

    <p>All our services are tailored to the needs of each client and focused on ensuring continued satisfaction in our collaboration.</p>

    <h2 style="color:#d35400; margin-top:30px;">Some of our clients</h2>

</div>

<div class="lista-clientes" style="margin-top:20px;">

<?php while($row = $result->fetch_assoc()): ?>

  <div class="cliente-item">
      <?php echo $row['nome']; ?>
  </div>

<?php endwhile; ?>

</div>

</div>

<footer>
  &copy; 2026 MINANTENERGIA, LDA — All rights reserved.
</footer>

</body>
</html>
