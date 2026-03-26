<!DOCTYPE html>
<html class="wide wow-animation" lang="es">

<head>
  <title>Pedido</title>
  <meta name="format-detection" content="telephone=no">
  <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta charset="utf-8">
  <link rel="icon" href="../Vista/images/logob.png" type="image/x-icon">
  <!-- Stylesheets-->
  <link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Roboto:100,300,300i,400,500,600,700,900%7CRaleway:500">
  <link rel="stylesheet" href="../Vista/css/bootstrap.css">
  <link rel="stylesheet" href="../Vista/css/fonts.css">
  <link rel="stylesheet" href="../Vista/css/estilos.css">
  <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>

</head>

<body>
  <div class="preloader"></div>
  <div class="page">

    <?php include("./modulos/nav.php"); ?>

   

    <div class="container">
      <h3 class="oh-desktop"><span class="d-inline-block wow slideInUp">Pedido</span></h3>

      <div class="row row-lg row-30">
        
      
        <?php
      include("../Modelo/Carrito.php");
        $ca= new DetallePedido();
        
        $ca->mostrarCarro($id);
        ?>
          
        
      </div>
      <div class="row row-lg row-30">
        <div class="col-12">
        </div>
      </div>

    </div>

    <div class="container">
     
      <a class="button button-md button-secondary-2 button-winona wow fadeInUp" href="../Vista/menu.php?correo=<?php echo htmlspecialchars($_GET['correo']); ?>&id=<?php echo htmlspecialchars($_GET['id']); ?>" data-wow-delay=".2s">Seguir comprando</a>
      
      <div class="row row-lg row-30"></div>
      <a class="button button-md button-secondary-2 button-winona wow fadeInUp" href="../Vista/formPagoU.php?correo=<?php echo htmlspecialchars($_GET['correo']); ?>&id=<?php echo htmlspecialchars($_GET['id']); ?>" data-wow-delay=".2s">ir a Pagar</a>

    </div>

    <?php include("../Vista/modulos/footer.php") ?>

  </div>
  <div class="snackbars" id="form-output-global"></div>
  <script src="../Vista/js/core.min.js"></script>
  <script src="../Vista/js/script.js"></script>
</body>

</html>
