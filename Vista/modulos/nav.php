<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Asegúrate de que la ruta base sea correcta
$baseDir = "/Tablenow";

if (isset($_REQUEST['correo'])) {
    $correo = $_REQUEST['correo'];
    $id = $_REQUEST['id'];
    $carritoCount = empty($_SESSION['CARRITO']) ? 0 : count($_SESSION['CARRITO']);
    echo '
<header class="section page-header">
        <!-- barra de navegacion y menu de sandwich-->
        <div class="rd-navbar-wrap">
            <nav class="rd-navbar rd-navbar-modern" data-layout="rd-navbar-fixed" data-sm-layout="rd-navbar-fixed"
                data-md-layout="rd-navbar-fixed" data-md-device-layout="rd-navbar-fixed" data-lg-layout="rd-navbar-static"
                data-lg-device-layout="rd-navbar-fixed" data-xl-layout="rd-navbar-static"
                data-xl-device-layout="rd-navbar-static" data-xxl-layout="rd-navbar-static"
                data-xxl-device-layout="rd-navbar-static" data-lg-stick-up-offset="56px" data-xl-stick-up-offset="56px"
                data-xxl-stick-up-offset="56px" data-lg-stick-up="true" data-xl-stick-up="true" data-xxl-stick-up="true">
                <div class="rd-navbar-inner-outer">
                    <div class="rd-navbar-inner">
                        <!-- RD Navbar cuerpo-->
                        <div class="rd-navbar-panel">
                            <!-- RD Navbar Toggle-->
                            <button class="rd-navbar-toggle"
                                data-rd-navbar-toggle=".rd-navbar-nav-wrap"><span></span></button>
                            <!-- RD Navbar logo-->
                            <div class="rd-navbar-brand"><a class="brand" href="../../Tablenow/index.php"><img
                                        class="brand-logo-dark" src="../../Tablenow/Vista/images/logofina (1).jpg" alt= /></a>
                            </div>
                        </div>
                        <div class="rd-navbar-right rd-navbar-nav-wrap">
                            <div class="rd-navbar-main">
                                <!-- RD Navbar links-->
                                <ul class="rd-navbar-nav">
                                    <li class="rd-nav-item "><a class="rd-nav-link"
                                            href="../../Tablenow/index.php?correo=' . $correo . '&id=' . $id . '">Inicio</a>
                                    </li>
                                    <li class="rd-nav-item"><a class="rd-nav-link"
                                            href="../../Tablenow/Vista/Sobrenosotros.php?correo=' . $correo . '&id=' . $id . '">Nosotros</a>
                                    </li>
                                    <li class="rd-nav-item"><a class="rd-nav-link"
                                            href="../../Tablenow/Vista/menu.php?correo=' . $correo . '&id=' . $id . '">Menú</a>
                                    </li>
                                    
                                    <li class="rd-nav-item"><a class="rd-nav-link"
                                            href="../../Tablenow/Vista/reservacion.php?correo=' . $correo . '&id=' . $id . '">Reserva</a>
                                    </li>

                                     <li class="rd-nav-item"><a class="rd-nav-link"
                                        href="../../Tablenow/Vista/Pedido.php?correo=' . $correo . '&id=' . $id . '">
                                        <i class="bx bxs-cart"></i> Pedido</a>
                                    </li>


                                    <li class="rd-nav-item"><a class="rd-nav-link"
                                            href="../../Tablenow/Vista/contacto.php?correo=' . $correo . '&id=' . $id . '">Contactanos</a>
                                    </li>
                                    <li class="rd-nav-item"><a class="rd-nav-link"
                                            href="../../Tablenow/index.php">Cerrar sesion</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </header>
    ';
} else {
    ?>
    <header class="section page-header">
        <!-- barra de navegacion y menu de sandwich-->
        <div class="rd-navbar-wrap">
            <nav class="rd-navbar rd-navbar-modern" data-layout="rd-navbar-fixed" data-sm-layout="rd-navbar-fixed"
                data-md-layout="rd-navbar-fixed" data-md-device-layout="rd-navbar-fixed" data-lg-layout="rd-navbar-static"
                data-lg-device-layout="rd-navbar-fixed" data-xl-layout="rd-navbar-static"
                data-xl-device-layout="rd-navbar-static" data-xxl-layout="rd-navbar-static"
                data-xxl-device-layout="rd-navbar-static" data-lg-stick-up-offset="56px" data-xl-stick-up-offset="56px"
                data-xxl-stick-up-offset="56px" data-lg-stick-up="true" data-xl-stick-up="true" data-xxl-stick-up="true">
                <div class="rd-navbar-inner-outer">
                    <div class="rd-navbar-inner">
                        <!-- RD Navbar cuerpo-->
                        <div class="rd-navbar-panel">
                            <!-- RD Navbar Toggle-->
                            <button class="rd-navbar-toggle"
                                data-rd-navbar-toggle=".rd-navbar-nav-wrap"><span></span></button>
                            <!-- RD Navbar logo-->
                            <div class="rd-navbar-brand"><a class="brand" href="../../Tablenow/index.php"><img
                                        class="brand-logo-dark" src="../../Tablenow/Vista/images/logofina (1).jpg"
                                        alt= /></a>
                            </div>
                        </div>
                        <div class="rd-navbar-right rd-navbar-nav-wrap">
                            <div class="rd-navbar-main">
                                <!-- RD Navbar links-->
                                <ul class="rd-navbar-nav">
                                    <li class="rd-nav-item "><a class="rd-nav-link" href="../index.php">Inicio</a>
                                    </li>
                                    <li class="rd-nav-item"><a class="rd-nav-link"
                                            href="../../Tablenow/Vista/Sobrenosotros.php">Nosotros</a>
                                    </li>
                                    <li class="rd-nav-item"><a class="rd-nav-link"
                                            href="../../Tablenow/Vista/menu.php">Menú</a>
                                    </li>
                                    <li class="rd-nav-item"><a class="rd-nav-link"
                                            href="../../Tablenow/Vista/inicarsesion.php">Registrate</a>
                                    </li>
                                    <li class="rd-nav-item"><a class="rd-nav-link"
                                            href="../../Tablenow/Vista/reservacion.php">Reserva</a>
                                    </li>
                                    <li class="rd-nav-item"><a class="rd-nav-link"
                                            href="../../Tablenow/Vista/contacto.php">Contactanos</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </header>
    <?php
}
?>
