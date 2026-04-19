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
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Corporate Policy | MINANTENERGIA</title>

<link rel="stylesheet" href="/MINAN.NOVO/css/style.css">

<style>
    .policy-container {
        margin-top: 40px;
        font-size: 18px;
        line-height: 1.7;
    }

    .policy-container h1 {
        color: #d35400;
        margin-bottom: 20px;
    }

    .policy-list {
        margin-top: 20px;
        list-style: none;
        padding-left: 0;
    }

    .policy-list li {
        margin-bottom: 12px;
        font-size: 20px;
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

<div class="container policy-container">

    <h1>CORPORATE POLICY</h1>

    <ul class="policy-list">
        <li>• Understand Clients’ Objectives</li>
        <li>• Provide Acquired Local Experience</li>
        <li>• Recommend Viable and Appropriate Solutions</li>
        <li>• Enable Closer Interaction Between Clients and Local Authorities</li>
        <li>• Achieve Client Satisfaction by Creating Long‑Lasting Bonds</li>
    </ul>

</div>

<footer>
  &copy; 2026 MINANTENERGIA, LDA — All rights reserved.
</footer>

</body>
</html>
