<!DOCTYPE html>
<html class="wide wow-animation" lang="en">

<head>
    <title>Menu</title>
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
    <div class="preloader">

    </div>
    <div class="page">
    <?php
    include("../vista/modulos/nav.php");
    ?>  

        <?php
        include("../modelo/Carrito.php");
        $dpe = new DetallePedido();

        if (isset($_REQUEST['id'])) {
            $action = $_REQUEST['id'];

            switch ($action) {
                case 1:
                    if (isset($_POST['cantidad'], $_POST['preciop'], $_POST['id_prod'], $_POST['id_orden'], $_POST['id_usuario'])) {
                        $cantidad = $_POST['cantidad'];
                        $subtotal = $_POST['preciop'];
                        $id_prod = $_POST['id_prod'];
                        $id_orden = $_POST['id_orden'];
                        $id_usuario = $_POST['id_usuario'];


                        $dpe->inicializar($cantidad, $subtotal, $id_prod, $id_orden, $id_usuario);
                        $dpe->agregarProducto();
                    } else {
                        echo "Error: Datos incompletos para agregar producto.";
                    }
                    break;
                    case 3:
                        isset($_POST['id_dped']);
                            $dpe->eliminardelCarrito($_POST['id_dped']);
                            break;




                default:
                    echo "Acción no reconocida.";
                    break;
            }
        } else {
            echo "ID no está definido.";
        }

        $dpe->cerrarbd();
        ?>
    </div>


    <div class="container">

    </div>
    </section>



    <div class="container">

        <h3 class="oh-desktop"><span class="d-inline-block wow slideInUp">ve nuestra variedad de platillos y bebidas</span></h3>

        <a class="button button-md button-secondary-2 button-winona wow fadeInUp" href="../Vista/reservacion.php" data-wow-delay=".2s">Reservar tu mesa</a>
        <a class="button button-md button-secondary-2 button-winona wow fadeInUp" href="../index.php" data-wow-delay=".2s">Regresar</a>

        <div class="row row-lg row-30">
        </div>



        <!-- parallax top-->
        <!-- Our Team-->


        <!-- Our clients-->

        <!-- Page Footer-->

    </div>
    <?php
    include("../Vista/modulos/footer.php")
    ?>

    </div>
    <!-- Global Mailform Output-->
    <div class="snackbars" id="form-output-global"></div>
    <!-- Javascript-->
    <script src="../Vista/js/core.min.js"></script>
    <script src="../Vista/js/script.js"></script>
</body>

</html>