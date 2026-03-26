<!DOCTYPE html>
<html class="wide wow-animation" lang="en">

<head>
  <title>TableNow</title>
  <meta name="format-detection" content="telephone=no">
  <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta charset="utf-8">
  <link rel="icon" href="../Tablenow/Vista/images/logob.png" type="image/x-icon">
  <!-- Stylesheets-->
  <link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Roboto:100,300,300i,400,500,600,700,900%7CRaleway:500">
  <link rel="stylesheet" href="../Tablenow/Vista/css/bootstrap.css">
  <link rel="stylesheet" href="../Tablenow/Vista/css/fonts.css">
  <link rel="stylesheet" href="../Tablenow/Vista/css/estilos.css">
</head>

<body>
  <?php
  include("./Vista/modulos/nav.php");
  ?>

  <!-- Swiper-->
  <section class="section swiper-container swiper-slider swiper-slider-2 swiper-slider-3" data-loop="true" data-autoplay="5000" data-simulate-touch="false" data-slide-effect="fade">
    <div class="swiper-wrapper text-sm-left">
      <div class="swiper-slide context-dark" style="background-image: url('../Tablenow/Vista/images/Fondo1.jpg');">
        <div class="swiper-slide-caption section-md">
          <div class="container">
            <div class="row">
              <div class="col-sm-9 col-md-8 col-lg-7 col-xl-7 offset-lg-1 offset-xxl-0">
                <h1 class="oh swiper-title"><span class="d-inline-block" data-caption-animate="slideInUp" data-caption-delay="0">Bienvenidos a Dady's</span></h1>
                <p class="big swiper-text" data-caption-animate="fadeInLeft" data-caption-delay="300">Sabor
                  expres,calidad eterna</p>
                <a class="button button-lg button-primary button-winona button-shadow-2" href="../Tablenow/Vista/menu.php" data-caption-animate="fadeInUp" data-caption-delay="300">Ir al menú</a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="swiper-slide context-dark" style="background-image: url('../Tablenow/Vista/images/fondo2.jpg');">
        <div class="swiper-slide-caption section-md">
          <div class="container">
            <div class="row">
              <div class="col-sm-8 col-lg-7 offset-lg-1 offset-xxl-0">
                <h1 class="oh swiper-title"><span class="d-inline-block" data-caption-animate="slideInDown" data-caption-delay="0">Dar nuestro mejor sevicio es nuestra prioridad</span></h1>
                <p class="big swiper-text" data-caption-animate="fadeInRight" data-caption-delay="300">Que esperas para
                  visitarnos</p>
                <div class="button-wrap oh"><a class="button button-lg button-primary button-winona button-shadow-2" href="../Tablenow/Vista/menu.php" data-caption-animate="slideInUp" data-caption-delay="0">Ir al menú</a></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Swiper Pagination-->
  <!-- navegacion con flechas-->
  <div class="swiper-button-prev">
    <div class="preview">
      <div class="preview__img"></div>
    </div>
    <div class="swiper-button-arrow"></div>
  </div>
  <div class="swiper-button-next">
    <div class="swiper-button-arrow"></div>
    <div class="preview">
      <div class="preview__img"></div>
    </div>
  </div>
  </section>
  <!-- nuestro menu-->
  <section class="section section-md bg-default">
    <div class="container">
      <h3 class="oh-desktop"><span class="d-inline-block wow slideInDown">En nuestro menú contamos con..</span></h3>
      <div class="row row-md row-30">
        <div class="col-sm-6 col-lg-4">
          <div class="oh-desktop">
            <!-- Services Terri-->
            <article class="services-terri wow slideInUp">
              <div class="services-terri-figure"><img src="../Tablenow/Vista/images/ensaladaMenu.jpg" alt= />
              </div>
              <div class="services-terri-caption"><img>
                <?php
                if (isset($_REQUEST['correo']) && isset($_REQUEST['id'])) {
                  $correo = $_REQUEST['correo'];
                  $id = $_REQUEST['id'];

                  echo '<h5 class="services-terri-title"><a href="../Tablenow/Vista/ensaladas.php?correo=' . $correo . '&id=' . $id . '">Ensaladas</a></h5>';
                } else {
                  echo '<h5 class="services-terri-title"><a href="../Tablenow/Vista/ensaladas.php">Ensaladas</a></h5>';
                }
                ?>
              </div>
            </article>
          </div>
        </div>
        <div class="col-sm-6 col-lg-4">
          <div class="oh-desktop">
            <!-- Services Terri-->
            <article class="services-terri wow slideInDown">
              <div class="services-terri-figure"><img src="../Tablenow/Vista/images/HAMBUR.jpg" alt= />
              </div>
              <div class="services-terri-caption">
                <?php
                if (isset($_REQUEST['correo']) && isset($_REQUEST['id'])) {
                  $correo = $_REQUEST['correo'];
                  $id = $_REQUEST['id'];

                  echo '<h5 class="services-terri-title"><a href="../Tablenow/Vista/Hamburguesas.php?correo=' . $correo . '&id=' . $id . '">Hamburguesas</a></h5>';
                } else {
                  echo '<h5 class="services-terri-title"><a href="../Tablenow/Vista/Hamburguesas.php">Hamburguesas</a></h5>';
                }
                ?>
              </div>
            </article>
          </div>
        </div>
        <div class="col-sm-6 col-lg-4">
          <div class="oh-desktop">
            <!-- Services Terri-->
            <article class="services-terri wow slideInUp">
              <div class="services-terri-figure"><img src="../Tablenow/Vista/images/PAPAFRITA.jpg" alt="Papas Fritas" />
              </div>
              <div class="services-terri-caption">
                <?php
                if (isset($_REQUEST['correo']) && isset($_REQUEST['id'])) {
                  $correo = $_REQUEST['correo'];
                  $id = $_REQUEST['id'];

                  echo '<h5 class="services-terri-title"><a href="../Tablenow/Vista/papas.php?correo=' . $correo . '&id=' . $id . '">Papas</a></h5>';
                } else {
                  echo '<h5 class="services-terri-title"><a href="../Tablenow/Vista/papas.php">Papas</a></h5>';
                }
                ?>
              </div>
            </article>
          </div>
        </div>
        <div class="col-sm-6 col-lg-4">
          <div class="oh-desktop">
            <!-- Services Terri-->
            <article class="services-terri wow slideInDown">
              <div class="services-terri-figure"><img src="../Tablenow/Vista/images/alitabone.jpg" alt= />
              </div>
              <div class="services-terri-caption">
                <?php
                if (isset($_REQUEST['correo']) && isset($_REQUEST['id'])) {
                  $correo = $_REQUEST['correo'];
                  $id = $_REQUEST['id'];

                  echo '<h5 class="services-terri-title"><a href="../Tablenow/Vista/WINGS.php?correo=' . $correo . '&id=' . $id . '">Alitas y<br>Boneless</a></h5>';
                } else {
                  echo '<h5 class="services-terri-title"><a href="../Tablenow/Vista/WINGS.php">Alitas y<br>Boneless</a></h5>';
                }
                ?>
              </div>
            </article>
          </div>
        </div>
        <div class="col-sm-6 col-lg-4">
          <div class="oh-desktop">
            <!-- Services Terri-->
            <article class="services-terri wow slideInUp">
              <div class="services-terri-figure"><img src="../Tablenow/Vista/images/bebidas.jpg" alt= />
              </div>
              <div class="services-terri-caption">
                <?php
                if (isset($_REQUEST['correo']) && isset($_REQUEST['id'])) {
                  $correo = $_REQUEST['correo'];
                  $id = $_REQUEST['id'];

                  echo '<h5 class="services-terri-title"><a href="../Tablenow/Vista/bebidas.php?correo=' . $correo . '&id=' . $id . '">Bebidas</a></h5>';
                } else {
                  echo '<h5 class="services-terri-title"><a href="../Tablenow/Vista/bebidas.php">Bebidas</a></h5>';
                }
                ?>
              </div>
            </article>
          </div>
        </div>
        <div class="col-sm-6 col-lg-4">
          <div class="oh-desktop">
            <!-- Services Terri-->
            <article class="services-terri wow slideInDown">
              <div class="services-terri-figure"><img src="../Tablenow/Vista/images/PAS.jpg" alt= />
              </div>
              <div class="services-terri-caption">
                <?php
                if (isset($_REQUEST['correo']) && isset($_REQUEST['id'])) {
                  $correo = $_REQUEST['correo'];
                  $id = $_REQUEST['id'];

                  echo '<h5 class="services-terri-title"><a href="../Tablenow/Vista/pastas.php?correo=' . $correo . '&id=' . $id . '">Pastas</a></h5>';
                } else {
                  echo '<h5 class="services-terri-title"><a href="../Tablenow/Vista/pastas.php">Pastas</a></h5>';
                }
                ?>
              </div>
            </article>
          </div>

        </div>
      </div>
    </div>
  </section>

  <!-- citas-->
  <section class="primary-overlay section parallax-container">
    <div class="parallax-content section-xl context-dark text-md-left">
      <div class="container">
        <div class="cta-modern">
          <h3 class="cta-modern-title wow fadeInRight">La mejor experiencia para ti</h3>
          <p class="lead">¿Qué esperas para hacer tu reservación?"</p>
          <?php
          if (isset($_REQUEST['correo']) && isset($_REQUEST['id'])) {
            $correo = $_REQUEST['correo'];
            $id = $_REQUEST['id'];

            echo '<a class="button button-md button-secondary-2 button-winona wow fadeInUp" href="../Tablenow/Vista/reservacion.php?correo=' . $correo . '&id=' . $id . '" data-wow-delay=".2s">Reserva tu mesa</a>';
          } else {
            echo '<a class="button button-md button-secondary-2 button-winona wow fadeInUp" href="../Tablenow/Vista/reservacion.php" data-wow-delay=".2s">Reserva tu mesa</a>';
          }
          ?>
        </div>
      </div>
    </div>
  </section>
  <!-- Tell-->


  <!-- Section Services  Last section-->
  <section class="section section-sm bg-default">
    <div class="container">
      <div class="owl-carousel owl-style-11 dots-style-2" data-items="1" data-sm-items="1" data-lg-items="2" data-xl-items="4" data-margin="30" data-dots="true" data-mouse-drag="true" data-rtl="true">
        <article class="box-icon-megan wow fadeInUp">
          <div class="box-icon-megan-header">
            <div class="box-icon-megan-icon linearicons-radar"></div>
          </div>
          <h5 class="box-icon-megan-title"><a href="../Tablenow/Vista/registrarse.php">Inicia sesión</a></h5>
          <p class="box-icon-megan-text">Necesitamos saber quién eres para brindarte un mejor servicio.
          </p>
        </article>
        <article class="box-icon-megan wow fadeInUp" data-wow-delay=".1s">
          <div class="box-icon-megan-header">
            <div class="box-icon-megan-icon linearicons-bag"> </div>
          </div>
          <h5 class="box-icon-megan-title"><a href="../Tablenow/Vista/reservacion.php">Realiza tu reservación</a></h5>
          <p class="box-icon-megan-text">Reserva tu mesa,hora de llegada,número de personas y tus alimentos a consumir</p>
        </article>
        <article class="box-icon-megan wow fadeInUp" data-wow-delay=".1s">
          <div class="box-icon-megan-header">
            <div class="box-icon-megan-icon linearicons-map2"></div>
          </div>
          <h5 class="box-icon-megan-title"><a href="#">Dirigete al local</a></h5>
          <p class="box-icon-megan-text">Una vez pagado la reserva, acude a tiempo a nuestro establecimiento.</p>
        </article>
        <article class="box-icon-megan wow fadeInUp" data-wow-delay=".15s">
          <div class="box-icon-megan-header">
            <div class="box-icon-megan-icon linearicons-thumbs-up"></div>
          </div>
          <h5 class="box-icon-megan-title"><a href="#">Disfruta</a></h5>
          <p class="box-icon-megan-text">Solo queda disfrutar de tus deliciosos alimentos seleccionados.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- Page Footer-->
  <?php
  include "./Vista/modulos/footer.php";
  ?>

  </div>
  <div class="snackbars" id="form-output-global"></div>
  <!-- Javascript-->
  <script src="../Tablenow/Vista/js/core.min.js"></script>
  <script src="../Tablenow/Vista/js/script.js"></script>

</body>

</html>