<?php
class Pago
{
    private $total;
    private $tipo;
    private $clave_transaccion;

    public function inicializar($total, $tipo, $clave_transaccion)
    {
        $this->total = $total;
        $this->tipo = $tipo;
        $this->clave_transaccion = $clave_transaccion;
    }

    public function conexionBd()
    {
        $con = mysqli_connect("localhost", "root", "", "tablenow") or die("Problemas con la conexión a la base de datos");
        return $con;
    }

    public function cerrarBD()
    {
        mysqli_close($this->conexionBd());
    }

    public function ingresarPago($id)
    {
        $con = $this->conexionBd();
    
        $consultaIdCom = "SELECT id_com FROM compra WHERE id = ?";
        $queryIdCom = $con->prepare($consultaIdCom);
        $queryIdCom->bind_param("i", $id);
        $queryIdCom->execute();
        $resultadoIdCom = $queryIdCom->get_result();
    
        if ($filaIdCom = $resultadoIdCom->fetch_assoc()) {
            $id_com = $filaIdCom["id_com"];
        } else {
            echo "No se encontró el id_com para el id proporcionado.";
            $this->cerrarBD($con);
            return;
        }
    
        $consultaPagoExistente = "SELECT COUNT(*) AS count FROM pago WHERE id_com = ?";
        $queryPagoExistente = $con->prepare($consultaPagoExistente);
        $queryPagoExistente->bind_param("i", $id_com);
        $queryPagoExistente->execute();
        $resultadoPagoExistente = $queryPagoExistente->get_result();
    
        $filaPagoExistente = $resultadoPagoExistente->fetch_assoc();
        if ($filaPagoExistente['count'] > 0) {
            echo "Ya existe un registro de pago para este número de compra.";
            $this->cerrarBD($con);
            return;
        }
    
    
        $consultaSubtotal = "SELECT SUM(d.preciop) AS subtotal
                             FROM detallepedido d
                             WHERE d.id = ?";
        $querySubtotal = $con->prepare($consultaSubtotal);
        $querySubtotal->bind_param("i", $id);
        $querySubtotal->execute();
        $resultadoSubtotal = $querySubtotal->get_result();
    
        if ($filaSubtotal = $resultadoSubtotal->fetch_assoc()) {
            $subtotal = $filaSubtotal["subtotal"] ?? 0;
        } else {
            $subtotal = 0;
        }
    
    
        $comision = 50;
        $this->total = $subtotal + $comision;
    
        $this->clave_transaccion = strtoupper(bin2hex(random_bytes(8))) . strtoupper(bin2hex(random_bytes(4))) . strtoupper(bin2hex(random_bytes(4)));
    
        $this->inicializar($this->total, 'paypal', $this->clave_transaccion);
    
        $insertQuery = "INSERT INTO pago (total, tipo_pago, clave_transaccion, id_com)
                        VALUES (?, ?, ?, ?)";
    
        $stmt = $con->prepare($insertQuery);
        $stmt->bind_param("sssi", $this->total, $this->tipo, $this->clave_transaccion, $id_com);
    
        if ($stmt->execute()) {
        } else {
            echo "Error al insertar datos: " . $stmt->error;
        }
    
        $this->cerrarBD($con);
    
        return json_encode([
            "subtotal" => $subtotal,
            "total" => $this->total
        ]);
    }
    



    public function listarPagos()
    {
        $con = $this->conexionBd();

        $registro = mysqli_query($con, "SELECT * FROM pago ")
            or die("Error en la consulta" . mysqli_error($con));


        echo '<table border="1" cellspacing="0" cellpadding="10">';
        echo '<tr><th>Numero de pago</th><th>Total</th><th>Tipo de pago</th><th>Clave de transferencia</th><th>Numero de compra</th><th>Eliminar</th></tr>';

        while ($reg = mysqli_fetch_array($registro)) {
            echo '<tr>';
            echo '<td>' . $reg[0] . '</td>';
            echo '<td>' . $reg[1] . '</td>';
            echo '<td>' . $reg[2] . '</td>';
            echo '<td>' . $reg[3] . '</td>';
            echo '<td>' . $reg[4] . '</td>';



            echo '<td>';
            echo '<form action="../controlador/ctrlPago.php" method="post" style="display:inline-block;">';
            echo '<input type="hidden" name="codigo" value="' . $reg[0] . '">';
            echo '<input type="hidden" name="id" value="3">';
            echo '<button type="submit" class="buttonprod">';
            echo '<img src="../vista/images/borrar.png" alt="Eliminar">';
            echo '</button>';
            echo '</form>';
            echo '</td>';

            echo '</tr>';
        }

        echo '</table>';
    }


    public function eliminarPago($id)
    {
        if (isset($_POST['confirmar'])) {
            if ($_POST['confirmar'] == 'si') {
                $conexion = $this->conexionBd();
                $query = "DELETE FROM pago WHERE id_pago='$id'";
                $resultado = mysqli_query($conexion, $query);
    
                if ($resultado) {
                    echo '<h1>Se ha borrado el pago correctamente</h1>';
                } else {
                    echo '<h1>Error al intentar borrar la compra</h1>';
                }
                echo '<form action="../controlador/ctrlPago.php" method="post">';
                echo '<input type="hidden" name="id" value="2">';
                echo '<input class="modificar" type="submit" value="Regresar">';
                echo '</form>';
            } else {
                echo '<h1>Se canceló la eliminación del pago</h1>';
    
                echo '<form action="../controlador/ctrlPago.php" method="post">';
                echo '<input type="hidden" name="id" value="2">';
                echo '<input class="modificar" type="submit" value="Regresar">';
                echo '</form>';
            }
        } else {
            $conexion = $this->conexionBd();
            $query = "SELECT id_pago, total,tipo_pago,clave_transaccion FROM pago WHERE id_pago = '$id'";
            $registro = mysqli_query($conexion, $query) or die(mysqli_error($conexion));
    
            if ($reg = mysqli_fetch_array($registro)) {
                echo "<b>Pago: </b><br><br>";
                echo "Total: " . $reg[1] . "<br>";
                echo "Tipo de pago: " . $reg[2] . "<br>";
                echo "Clave de transaccion: " . $reg[3] . "<br>";
               
                echo '<br><br>¿Estás seguro de que deseas eliminar este pago?';
                echo '<form action="../Controlador/ctrlPago.php" method="post">';
                echo '<input type="hidden" name="confirmar" value="si">';
                echo '<input type="hidden" name="codigo" value="' . $id . '">';
                echo '<input type="hidden" name="id" value="3">';
                echo '<input class="modificar" type="submit" value="Confirmar">';
                echo '</form>';
                echo '<form action="../Controlador/ctrlPago.php" method="post">';
                echo '<input type="hidden" name="id" value="2">';
                echo '<input class="modificar" type="submit" value="Cancelar">';
                echo '</form>';
            } else {
                echo 'No existe un pago con dicho código';
                echo '<form action="../Controlador/ctrlPago.php" method="post">';
                echo '<input type="hidden" name="id" value="2">';
                echo '<input class="modificar" type="submit" value="Regresar">';
                echo '</form>';
            }
        }
    }
}
