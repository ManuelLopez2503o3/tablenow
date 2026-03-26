<!DOCTYPE html>
<html class="wide wow-animation" lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago con PayPal</title>
    <link rel="icon" href="../Vista/images/logob.png" type="image/x-icon">
    <!-- Stylesheets-->
    <link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Roboto:100,300,300i,400,500,600,700,900%7CRaleway:500">
    <link rel="stylesheet" href="../Vista/css/bootstrap.css">
    <link rel="stylesheet" href="../Vista/css/fonts.css">
    <link rel="stylesheet" href="../Vista/css/estilos.css">

    <script src="https://www.paypal.com/sdk/js?client-id=AbtuI7hgauVcNNkc9ilXS1d-I96mHwTuxW_5wyiG3DbLsiwgPuLW3Lxu-EG6xsgN56O_r8cExu58N_tr&currency=MXN"></script>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f0f0f0;
        }

        #paypal-button-container {
            text-align: center;
        }
    </style>
</head>

<body>
    <div id="paypal-button-container">
        <?php include('../Vista/modulos/nav.php'); ?>
        <?php
        include('../Modelo/mdPago.php');

        $id = $_GET['id'] ?? 0; 
        $pago = new Pago();
        $datos = json_decode($pago->ingresarPago($id), true);
        $subtotal = $datos['subtotal'];
        $totalFinal = $datos['total'];
        ?>
        <script>
            var subtotal = <?php echo $subtotal; ?>;
            var totalFinal = <?php echo $totalFinal; ?>;
        
            console.log("Subtotal:", subtotal); 
            console.log("Total Final:", totalFinal); 
        
            paypal.Buttons({
                style: {
                    color: 'blue',
                    shape: 'pill'
                },
                createOrder: function(data, actions) {
                    return actions.order.create({
                        purchase_units: [{
                            amount: {
                                value: totalFinal.toFixed(2) 
                            }
                        }]
                    });
                },
                onApprove: function(data, actions) {
                    return actions.order.capture().then(function(detalles) {
                        console.log(detalles);
                        window.location.href = "TICKET.php?correo=<?php echo htmlspecialchars($_GET['correo']); ?>&id=<?php echo htmlspecialchars($_GET['id']); ?>";
                    });
                },
                onCancel: function(data) {
                    alert("Pago cancelado");
                    console.log(data);
                    window.location.href = "pedido.php?correo=<?php echo htmlspecialchars($_GET['correo']); ?>&id=<?php echo htmlspecialchars($_GET['id']); ?>";

                }
            }).render('#paypal-button-container');
        </script>
    </div>
</body>
</html>
