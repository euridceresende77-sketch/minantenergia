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

// Fetch main contacts
$sql = "SELECT * FROM contactos ORDER BY id ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <title>Contacts - MINANTENERGIA</title>

     <link rel="stylesheet" href="/MINAN.NOVO/css/style.css">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<header class="navbar">
 <div class="logo">
    <img src="/MINAN.NOVO/<?php echo $empresa['logo_url']; ?>" alt="Logo">
  </div>

  <nav class="menu">

        <a href="index.php">HOME</a>

        <div class="submenu">
          <a href="a-empresa.php">ABOUT US</a>
          <div class="submenu-content">
            <a href="clientes.php">CLIENTS</a>
            <a href="recursos-tecnic.php">TECHNICAL RESOURCES</a>
            <a href="parceiros.php">PARTNERS</a>
          </div>
        </div>

        <a href="servicos.php">SERVICES</a>
        <a href="contactos.php" class="active">CONTACTS</a>
        <a href="politica.php">CORPORATE POLICY</a>

  </nav>
</header>


<div class="contactos-container">

<?php while($row = $result->fetch_assoc()): ?>

  <div class="bloco-contacto">

    <?php if (!empty($row['mapa_link'])): ?>
     <div class="mapa-responsivo">
        <iframe src="<?= $row['mapa_link'] ?>" loading="lazy" allowfullscreen></iframe>
     </div>
    <?php endif; ?>

    <div class="info-contacto">
      <h2><?= $row['titulo'] ?></h2>

      <p>
        <strong>Location:</strong>
        <?= $row['localizacao'] ?>
      </p>

      <p><strong>Email:</strong> <?= $row['email'] ?></p>

      <p>
        <strong>Phone:</strong>
        <?= $row['telefone'] ?>
      </p>

      <div class="social">
        <?php if (!empty($row['instagram'])): ?>
          <a href="<?= $row['instagram'] ?>"><i class="fa-brands fa-instagram"></i></a>
        <?php endif; ?>

        <?php if (!empty($row['whatsapp'])): ?>
          <a href="<?= $row['whatsapp'] ?>"><i class="fa-brands fa-whatsapp"></i></a>
        <?php endif; ?>

        <?php if (!empty($row['facebook'])): ?>
          <a href="<?= $row['facebook'] ?>"><i class="fa-brands fa-facebook"></i></a>
        <?php endif; ?>
      </div>
    </div>

  </div>

<?php endwhile; ?>

</div> <!-- fecha contactos-container -->


<!-- ==========================================
     OUTROS ESCRITÓRIOS (BASE DE DADOS)
=========================================== -->
<h3 style="margin-left:20px; margin-top:40px;">Other Offices</h3>

<?php
$sqlProv = "SELECT * FROM contactos_provincias 
            WHERE provincia <> 'Luanda'
            ORDER BY provincia ASC";

$resultProv = $conn->query($sqlProv);

if ($resultProv->num_rows > 0) {
    echo '<ul class="lista-escritorios">';
    while ($prov = $resultProv->fetch_assoc()) {
        echo '<li><strong>' . $prov['provincia'] . ':</strong> ' . $prov['endereco'] . '</li>';
    }
    echo '</ul>';
} else {
    echo "<p style='margin-left:20px;'>No additional offices registered.</p>";
}
?>



<footer>
  &copy; 2026 MINANTENERGIA, LDA — All rights reserved.
</footer>

</body>
</html>
