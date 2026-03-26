<!DOCTYPE html>
<html class="wide wow-animation" lang="en">
<head>
    <title>Ticket</title>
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
        <?php include('./modulos/nav.php'); ?>

        <div class="container">
            <h3 class="oh-desktop"><span class="d-inline-block wow slideInUp">Pago exitoso</span></h3>
            <a class="button button-md button-secondary-2 button-winona wow fadeInUp" href="../Vista/PDF/Ticket.php?id=<?php echo $id; ?>">Obtener ticket</a> <!-- Aquí se pasa el ID 1 como ejemplo -->
            <div class="row row-lg row-30"></div>
        </div>

        <!-- parallax top-->
        <!-- Our Team-->
        <div class="container">
            <h3 class="oh-desktop"><span class="d-inline-block wow slideInUp">Obten tu ticket de compra</span></h3>
        </div>

        <!-- Our clients-->
        <!-- Page Footer-->
        <?php include('../Vista/modulos/footer.php'); ?>
    </div>
    <!-- Global Mailform Output-->
    <div class="snackbars" id="form-output-global"></div>
    <!-- Javascript-->
    <script src="../Vista/js/core.min.js"></script>
    <script src="../Vista/js/script.js"></script>
</body>
</html>
