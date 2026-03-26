<?php
// Activa el reporte de errores
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Definir la variable $id (Asegúrate de que $id esté correctamente definida)
$id = isset($_GET['id']) ? $_GET['id'] : null;
if ($id === null) {
    die('Error: El parámetro id no está definido.');
}
?>

<!DOCTYPE html>
<html class="wide wow-animation" lang="en">

<head>
    <title>Pago</title>
    <meta name="format-detection" content="telephone=no">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta charset="utf-8">
    <link rel="icon" href="../Vista/images/logob (3).png" type="image/x-icon">
    <!-- Stylesheets-->
    <link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Roboto:100,300,300i,400,500,600,700,900%7CRaleway:500">
    <link rel="stylesheet" href="../Vista/css/bootstrap.css">
    <link rel="stylesheet" href="../Vista/css/fonts.css">
    <link rel="stylesheet" href="../Vista/css/estilos.css">
</head>

<body>
    <div class="preloader"></div>
    <div class="page">
        <?php
        // Incluye el archivo de navegación
        if (file_exists('./modulos/nav.php')) {
            include('./modulos/nav.php');
        } else {
            die('Error: Archivo nav.php no encontrado');
        }
        ?>
       

        <div class="container">
            <h3 class="oh-desktop"><span class="d-inline-block wow slideInUp">Tu reservacion</span></h3>
            <div class="row row-lg row-30">
                <?php
                // Incluye el archivo de reserva y muestra la reserva
                if (file_exists('../Modelo/mdReserva.php')) {
                    include('../Modelo/mdReserva.php');
                    $re = new Reservaciones();
                    $re->mostrarReserva($id);
                } else {
                    die('Error: Archivo mdReserva.php no encontrado');
                }
                ?>
            </div>
        </div>

        <!-- parallax top-->
        <!-- Our Team-->
        <div class="container">
            <h3 class="oh-desktop"><span class="d-inline-block wow slideInUp">Tu compra es muy valiosa</span></h3>
            <div class="row row-lg row-30">
                <?php
                if (file_exists('../Modelo/Carrito.php')) {
                    include('../Modelo/Carrito.php');
                    $ca = new DetallePedido();
                    $ca->mostrarCarroP($id);
                    $ca->obtenerPedidosU();
                } else {
                    die('Error: Archivo Carrito.php no encontrado');
                }
                ?>
            </div>
            <h3 class="oh-desktop"><span class="d-inline-block wow slideInUp">Paga con lo que mas te guste</span></h3>
            <div class="row row-lg row-30"></div>
        </div>

        <div class="container">
            <a class="button button-md button-secondary-2 button-winona wow fadeInUp" href="../Vista/pagopaypal.php?correo=<?php echo htmlspecialchars($_GET['correo']); ?>&id=<?php echo htmlspecialchars($_GET['id']); ?>">Pagar con Paypal</a>
            <div class="row row-lg row-30"></div>
        </div>
        <div class="container">
            <a class="button button-md button-secondary-2 button-winona wow fadeInUp" href="../Vista/Pedido.php?correo=<?php echo htmlspecialchars($_GET['correo']); ?>&id=<?php echo htmlspecialchars($_GET['id']); ?>" data-wow-delay=".2s">Regresar</a>
            <div class="row row-lg row-30"></div>
        </div>

        <!-- Our clients-->
        <!-- Page Footer-->
        <?php
        // Incluye el archivo de pie de página
        if (file_exists('../Vista/modulos/footer.php')) {
            include('../Vista/modulos/footer.php');
        } else {
            die('Error: Archivo footer.php no encontrado');
        }
        ?>
    </div>
    <!-- Global Mailform Output-->
    <div class="snackbars" id="form-output-global"></div>
    <!-- Javascript-->
    <script src="../Vista/js/core.min.js"></script>
    <script src="../Vista/js/script.js"></script>
</body>

</html>
