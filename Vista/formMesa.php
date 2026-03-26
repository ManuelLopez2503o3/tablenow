<!DOCTYPE html>
<html lang="en">

<head>
    <title>Roles</title>
    <meta name="format-detection" content="telephone=no">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta charset="utf-8">
    <link rel="icon" href="../Vista/images/logob.png" type="image/x-icon">

    <!-- Google Font: Source Sans Pro -->
    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="../Vista/plugins/fontawesome-free/css/all.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="../Vista/dista/css/adminlte.min.css">
    <link rel="stylesheet" href="../Vista/css/tabladmin.css">
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">

        <!-- navbar -->

        <!-- Navbar -->
        <?PHP
        include "../Vista/modulos/navbar.php";
        ?>
        <!-- /.navbar -->
        <?php include "../Vista/modulos/navAdmin.php";?>

        <!-- Main Sidebar Container -->

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">

                            <h1 class="m-0"> <box-icon name='medium-square' type='logo' color='#e24141'></box-icon></h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="../Vista/adminpanel.php">Inicio</a></li>

                            </ol>
                        </div><!-- /.col -->
                    </div><!-- /.row -->
                </div><!-- /.container-fluid -->
            </div>
            <!-- /.content-header -->

            <!-- Main content -->
            <div class="content">
                <div class="container-fluid">
                    <div class="row">


                    </div>

                    <!-- aqui va el modelo -->



                    <div id="agrupar">

                        <div id="contenido">
                        </div>
                        <h1>Ingresa mesa</h1>
                        <?php
                        if (isset($_REQUEST["id"])) {
                            switch ($_REQUEST["id"]) {
                                case 1:
                        ?>
                                    <form action="../controlador/ctrlMesa.php" method="post" id="registro-form">
                                        <div class="form-group">
                                            <label for="numero_mesa">Número de Mesa</label>
                                            <input type="number" id="numero_mesa" name="numero_mesa" min="0" max="999" required>
                                            <div class="error-message" id="numero_mesa-error"></div>
                                        </div>
                                        <div class="form-group">
                                            <label for="cantidad">Cantidad</label>
                                            <input type="number" id="cantidad" name="cantidad" min="0" max="99999999" required>
                                            <div class="error-message" id="cantidad-error"></div>
                                        </div>
                                        <div class="form-group">
                                            <label for="disponibilidad">Disponibilidad</label>
                                            <select id="disponibilidad" name="disponibilidad" required>
                                                <option value="Esta disponible">Sí</option>
                                                <option value="No esta disponible">No</option>
                                            </select>
                                            <div class="error-message" id="disponibilidad-error"></div>
                                        </div>
                                        <div class="form-group">
                                            <label for="hora">Hora</label>
                                            <select id="hora" name="hora" required>
                                                <?php
                                                for ($h = 10; $h <= 17; $h++) {
                                                    $hora = sprintf('%02d:00', $h);
                                                    echo "<option value='$hora'>$hora</option>";
                                                }
                                                ?>
                                            </select>
                                            <div class="error-message" id="hora-error"></div>
                                        </div>
                                        <input type="hidden" name="id" value="1">
                                        <input class="modificar" type="submit" value="Registrar">
                                    </form>

                                    <form action="../controlador/ctrlMesa.php" method="post">
                                        <input type="hidden" name="id" value="2">
                                        <input class="modificar" type="submit" value="Regresar">
                                    </form>
                        <?php
                                    break;
                            }
                        }
                        ?>





                    </div>

                </div>
                <!-- /.col-md-6 -->
            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->

    <!-- Main Footer -->
    <footer class="main-footer">
        <!-- To the right -->
        <div class="float-right d-none d-sm-inline">
            Alguna cosas que desee enlazar
        </div>
        <!-- Default to the left -->
        <strong>Copyright &copy; 2014-2021 <a href="https://adminlte.io">AdminLTE.io</a>.</strong> All rights reserved.
    </footer>
    </div>
    <!-- ./wrapper -->
    <!-- REQUIRED SCRIPTS -->
    <!-- jQuery -->
    <script src="../Vista/plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="../Vista/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- ChartJS -->
    <script src="../Vista/plugins/chart.js/Chart.min.js"></script>
    <!-- AdminLTE App -->
    <script src="../Vista/dist/js/adminlte.min.js"></script>
    <script>
        function CargarContenido(contenedor, contenido) {
            $("." + contenedor).load(contenido);
        }
    </script>
</body>

</html>