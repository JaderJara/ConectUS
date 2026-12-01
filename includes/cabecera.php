<?php
$prefijo = '';
$ruta_script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');

if (strpos($ruta_script, '/forms/') !== false) {
    $prefijo = '../';
}
?>
<header class="header-conectus">
    <div class="logo">
        <div class="logo-content" onclick="toggleDropdown()">
            <img src="<?php echo $prefijo; ?>img/escudo.png" alt="Logo ConectUS" class="logo-img">
            <span class="logo-text">ConectUS</span>
        </div>

        <div class="slogan">Conectando lectores, inspirando mentes</div>

        <div class="dropdown-menu" id="dropdownMenu">
            <a href="<?php echo $prefijo; ?>manual-usuario.php" class="dropdown-item">Manual de usuario</a>
            <a href="<?php echo $prefijo; ?>creadores.php" class="dropdown-item">Creadores</a>
            <a href="<?php echo $prefijo; ?>img/mapa de procesos (1).png" class="dropdown-item">Mapa de procesos</a>
        </div>
    </div>

    <nav id="nav-menu" class="nav-menu">
        <a href="<?php echo $prefijo; ?>index.php" class="nav-link">Inicio</a>
        <a href="<?php echo $prefijo; ?>novedades.php" class="nav-link">Novedades</a>
        <a href="<?php echo $prefijo; ?>catalogo.php" class="nav-link">Catálogo</a>

        <div class="dropdown">
            <a href="#" class="nav-link" onclick="toggleReservationsDropdown(event, 'donacionesDropdown')">Donaciones</a>
            <div class="reservations-dropdown" id="donacionesDropdown">
                <a href="<?php echo $prefijo; ?>donaciones.php" class="dropdown-item">Donar libros</a>
                <a href="<?php echo $prefijo; ?>misDonaciones.php" class="dropdown-item">Mis donaciones</a>
            </div>
        </div>

        <div class="dropdown">
            <a href="#" class="nav-link" onclick="toggleReservationsDropdown(event, 'reservasDropdown')">Reservas</a>
            <div class="reservations-dropdown" id="reservasDropdown">
                <a href="<?php echo $prefijo; ?>reservas.php" class="dropdown-item">Solicitar reserva</a>
                <a href="<?php echo $prefijo; ?>misReservas.php" class="dropdown-item">Mis reservas</a>
            </div>
        </div>

        <?php if (!empty($_SESSION['rol'])) { ?>
            <?php if ($_SESSION['rol'] === 'administrador') { ?>
                <a href="<?php echo $prefijo; ?>adm.php" class="nav-link">Panel</a>
            <?php } ?>

            <a href="<?php echo $prefijo; ?>perfil.php" class="nav-link profile-link">
                <svg class="profile-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" aria-hidden="true">
                    <circle cx="12" cy="8" r="4" />
                    <path d="M12 12c-3.3 0-6 2.7-6 6v2h12v-2c0-3.3-2.7-6-6-6z" />
                </svg>
                Perfil
            </a>
        <?php } ?>
    </nav>

    <button class="menu-toggle" type="button" aria-label="Alternar menú" aria-controls="nav-menu" aria-expanded="false" onclick="toggleMobileMenu()">
        <span></span>
        <span></span>
        <span></span>
    </button>
</header>
