<?php
$current = basename($_SERVER['PHP_SELF']);
?>

<nav class="menu">

    <a href="index.php" class="<?= $current == 'index.php' ? 'active' : '' ?>">HOME</a>

    <div class="submenu">
        <a href="a-empresa.php" class="<?= $current == 'a-empresa.php' ? 'active' : '' ?>">ABOUT US</a>

        <div class="submenu-content">
            <a href="clientes.php" class="<?= $current == 'clientes.php' ? 'active' : '' ?>">CLIENTS</a>
            <a href="recursos-tecnic.php" class="<?= $current == 'recursos-tecnic.php' ? 'active' : '' ?>">TECHNICAL RESOURCES</a>
            <a href="parceiros.php" class="<?= $current == 'parceiros.php' ? 'active' : '' ?>">PARTNERS</a>
        </div>
    </div>

    <a href="servicos.php" class="<?= $current == 'servicos.php' ? 'active' : '' ?>">SERVICES</a>
    <a href="contactos.php" class="<?= $current == 'contactos.php' ? 'active' : '' ?>">CONTACTS</a>
    <a href="politica.php" class="<?= $current == 'politica.php' ? 'active' : '' ?>">CORPORATE POLICY</a>

</nav>
