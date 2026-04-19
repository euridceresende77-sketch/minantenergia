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

// Fetch company data
$sql = "SELECT * FROM empresa LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $empresa = $result->fetch_assoc();
} else {
    die("No data found in 'empresa' table.");
}

// Always use English fields
$historia = $empresa['historia_en'] ?? '';
$missao   = $empresa['missao_en'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About Us | <?php echo $empresa['nome']; ?></title>

<link rel="stylesheet" href="/MINAN.NOVO/css/style.css">
</head>

<body>

<header class="navbar">
   <div class="logo">
      <img src="/MINAN.NOVO/<?php echo $empresa['logo_url']; ?>" alt="Logo">
   </div>

  <nav class="menu">
        <a href="index.php">HOME</a>
        <a href="a-empresa.php">ABOUT US</a>
        <a href="servicos.php">SERVICES</a>
        <a href="contactos.php">CONTACTS</a>
        <a href="politica.php">CORPORATE POLICY</a>
  </nav>
</header>

<div class="container">

 <h1>ABOUT US</h1>

 <p><?php echo nl2br($historia); ?></p>

 <h2>OUR CORE BUSINESS</h2>

 <p><?php echo nl2br($missao); ?></p>

  <p class="assinatura">
    Cabinda, February 3rd, 2023<br>
    <strong>The Director</strong><br>
    ANTÓNIO BUMBA
  </p>
</div>

<footer>
  &copy; 2026 <?php echo $empresa['nome']; ?>, LDA — All rights reserved.
</footer>

</body>
</html>
