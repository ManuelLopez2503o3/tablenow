<?php
class DetallePedido
{
    private $cantidad;
    private $subtotal;
    private $id_prod;
    private $id_orden;
    private $id_usuario;

    public function inicializar($cantidad, $subtotal, $id_prod, $id_orden, $id_usuario)
    {
        $this->cantidad = $cantidad;
        $this->subtotal = $subtotal;
        $this->id_prod = $id_prod;
        $this->id_orden = $id_orden;
        $this->id_usuario = $id_usuario;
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

    public function agregarProducto()
    {
        $con = $this->conexionBd();
    
    
        $query = "SELECT cantidad FROM detallepedido WHERE id_prod = ? AND id_orden = ? AND id = ?";
        $stmt = mysqli_prepare($con, $query);
    
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "iis", $this->id_prod, $this->id_orden, $this->id_usuario);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $cantidadExistente);
            mysqli_stmt_fetch($stmt);
            mysqli_stmt_close($stmt);
    
            if ($cantidadExistente) {
                
                $nuevaCantidad = $cantidadExistente + $this->cantidad;
                $nuevoSubtotal = $nuevaCantidad * ($this->subtotal / $this->cantidad); 
    
                $updateQuery = "UPDATE detallepedido SET cantidad = ?, preciop = ? WHERE id_prod = ? AND id_orden = ? AND id = ?";
                $updateStmt = mysqli_prepare($con, $updateQuery);
    
                if ($updateStmt) {
                    mysqli_stmt_bind_param($updateStmt, "idiis", $nuevaCantidad, $nuevoSubtotal, $this->id_prod, $this->id_orden, $this->id_usuario);
                    mysqli_stmt_execute($updateStmt);
                    mysqli_stmt_close($updateStmt);
    
                    echo "El producto ah sido agregado.";
                } else {
                    echo "Error en agregar el producto: " . mysqli_error($con);
                }
            } else {
            
                $insertQuery = "INSERT INTO detallepedido (cantidad, preciop, id_prod, id_orden, id) VALUES (?, ?, ?, ?, ?)";
                $insertStmt = mysqli_prepare($con, $insertQuery);
    
                if ($insertStmt) {
                    mysqli_stmt_bind_param($insertStmt, "idiis", $this->cantidad, $this->subtotal, $this->id_prod, $this->id_orden, $this->id_usuario);
                    mysqli_stmt_execute($insertStmt);
                    mysqli_stmt_close($insertStmt);
    
                    echo "El nuevo producto ha sido agregado al pedido.";
                } else {
                    echo "Error en la preparación del insert: " . mysqli_error($con);
                }
            }
    
            
            $correo = $_GET['correo'];
            $id = $_GET['id'];
    
            echo '<form action="../Vista/Menu.php?correo=' . $correo . '&id=' . $id . '" method="post">';
            echo '<input class="modificar" type="submit" value="Regresar">';
            echo '</form>';
        } else {
            echo "Error en la preparación de la consulta: " . mysqli_error($con);
        }
    
        $this->cerrarBD($con);
    }
    



    public function mostrarCarro($id)
    {
        
        $consulta = "SELECT p.nombrep, p.precio, d.cantidad, d.preciop, d.id_dped
            FROM detallepedido d
            INNER JOIN productos p ON d.id_prod = p.id_prod
            WHERE d.id = $id";
    
        $registros = mysqli_query($this->conexionBd(), $consulta)
            or die("Error en la consulta: " . mysqli_error($this->conexionBd()));
    
        echo '
            <table border="1" cellspacing="0" cellpadding="10" style="margin: auto; width: 80%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color:  #fb5849; color: #000;">
                        <th style="text-align: center; padding: 8px;">Producto</th>
                        <th style="text-align: center; padding: 8px;">Precio</th>
                        <th style="text-align: center; padding: 8px;">Cantidad</th>
                        <th style="text-align: center; padding: 8px;">subtotal</th>
                        <th style="text-align: center; padding: 8px;">Eliminar</th>
                    </tr>
                </thead>
                <tbody>';
    
        $total = 0;
        $correo = $_REQUEST['correo']  ;
        $id_usuario=  $_REQUEST['id'] ;
    
        while ($reg = mysqli_fetch_array($registros)) {
            echo '<tr>';
            echo '<td style="text-align: center; padding: 8px;">' . htmlspecialchars($reg['nombrep']) . '</td>';
            echo '<td style="text-align: center; padding: 8px;">' . htmlspecialchars($reg['precio']) . '</td>';
            echo '<td style="text-align: center; padding: 8px;">' . htmlspecialchars($reg['cantidad']) . '</td>';
            echo '<td style="text-align: center; padding: 8px;">' . htmlspecialchars($reg['preciop']) . '</td>';
    
            $total += $reg['preciop'];
    
            $imagenStyle = 'width: 30px; height: 30px; object-fit: cover; border: 2px solid #fb5849; border-radius: 5px;';
    
            echo '<td style="text-align: center; padding: 8px;">';
            echo '<form action="../controlador/ctrlCarrito.php?correo='.$correo.'&id_usuario='.$id_usuario.'" method="post" style="display:inline-block;">';
            echo '<input type="hidden" name="id_dped" value="' . $reg['id_dped'] . '">';
            echo '<input type="hidden" name="id" value="3">';
            echo '<button type="submit" style="border: none; background: transparent; padding: 0;">';
            echo '<img src="../vista/images/borrar.png" alt="Eliminar" style="' . $imagenStyle . '">';
            echo '</button>';
            echo '</form>';
            echo '</td>';
    
            echo '</tr>';
        }
        echo '<tr>
                <td colspan="3" style="text-align: right; padding: 8px;"><strong>Total:</strong></td>
                <td style="text-align: center; padding: 8px;"><strong>' . htmlspecialchars($total) . '</strong></td>
                <td></td>
              </tr>';
    
        echo '</tbody></table>';
    }
    




    public function eliminardelCarrito($id)
    {
        $conexion = $this->conexionBd();
        // $correo = isset($_REQUEST['correo']) ? $_REQUEST['correo'] : '';
        // $id_usuario = isset($_REQUEST['id']) ? intval($_REQUEST['id']) : 0;
        $correo = $_REQUEST['correo']  ;
        $id_usuario =  $_REQUEST['id_usuario'] ;
    
        
    
        $query = "DELETE FROM detallepedido WHERE id_dped = $id";
        $resultado = mysqli_query($conexion, $query);
    
        if ($resultado) {
            if (mysqli_affected_rows($conexion) > 0) {
                echo "Producto eliminado";
            } else {
                echo '<h1>Producto no encontrado o ya eliminado</h1>';
            }
        } else {
            echo '<h1>Error al intentar borrar el producto: ' . mysqli_error($conexion) . '</h1>';
        }
    
        // Redirige al usuario de vuelta a la vista de pedido
        echo '<form action="../vista/Pedido.php?correo='.$correo.'&id='.$id_usuario.'" method="post">';
        echo '<input class="modificar" type="submit" value="Regresar">';
        echo '</form>';
    }
    
    

  
    public function mostrarCarroP($id)
    {
        $consulta = "SELECT p.nombrep, p.precio, d.cantidad, d.preciop
            FROM detallepedido d
            INNER JOIN productos p ON d.id_prod = p.id_prod
            WHERE d.id = $id";
    
        $registros = mysqli_query($this->conexionBd(), $consulta)
            or die("Error en la consulta: " . mysqli_error($this->conexionBd()));
    
        echo '
            <table border="1" cellspacing="0" cellpadding="10" style="margin: auto; width: 80%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color:  #fb5849; color: #000;">
                        <th style="text-align: center; padding: 8px;">Producto</th>
                        <th style="text-align: center; padding: 8px;">Precio</th>
                        <th style="text-align: center; padding: 8px;">Cantidad</th>
                        <th style="text-align: center; padding: 8px;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>';
    
        $total = 0;
    
        while ($reg = mysqli_fetch_array($registros)) {
            echo '<tr>';
            echo '<td style="text-align: center; padding: 8px;">' . htmlspecialchars($reg['nombrep']) . '</td>';
            echo '<td style="text-align: center; padding: 8px;">' . htmlspecialchars($reg['precio']) . '</td>';
            echo '<td style="text-align: center; padding: 8px;">' . htmlspecialchars($reg['cantidad']) . '</td>';
            echo '<td style="text-align: center; padding: 8px;">' . htmlspecialchars($reg['preciop']) . '</td>';
            
            $total += $reg['preciop'];
    
            echo '</tr>';
        }
        $comision = 50;
        $totalFinal = $total + $comision;
        echo '<tr>
                <td colspan="3" style="text-align: right; padding: 8px;"><strong>Subtotal:</strong></td>
                <td style="text-align: center; padding: 8px;"><strong>' . htmlspecialchars($total) . '</strong></td>
              </tr>';
        
        echo '<tr>
                <td colspan="3" style="text-align: right; padding: 8px;"><strong>Comisión por reservación:</strong></td>
                <td style="text-align: center; padding: 8px;"><strong>50</strong></td>
              </tr>';
    
        echo '<tr>
                <td colspan="3" style="text-align: right; padding: 8px;"><strong>Total Final:</strong></td>
                <td style="text-align: center; padding: 8px;"><strong>' . htmlspecialchars($totalFinal) . '</strong></td>
              </tr>';
    
        echo '</tbody></table>';
    }
    public function obtenerPedidosU() {
        $idUsuarioConectado = $_GET['id'];
        $correo = $_GET['correo'];
    
        $con = $this->conexionBd();
    
        $query = "SELECT dp.id AS id_usuario, SUM(dp.cantidad) AS total_cantidad, 
                         GROUP_CONCAT(CONCAT(p.nombrep, ' x', dp.cantidad) SEPARATOR ', ') AS nombres_productos, 
                         SUM(dp.preciop) AS total_subtotal
                  FROM detallepedido dp
                  INNER JOIN productos p ON dp.id_prod = p.id_prod
                  WHERE dp.id = ?
                  GROUP BY dp.id
                  ORDER BY dp.id ASC";
    
        if ($stmt = mysqli_prepare($con, $query)) {
            mysqli_stmt_bind_param($stmt, 'i', $idUsuarioConectado);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
    
            if (!$result) {
                echo "Error en la consulta: " . mysqli_error($con);
                return;
            }
    
            while ($row = mysqli_fetch_assoc($result)) {
                // Verificar si ya existe una compra para este usuario
                $checkQuery = "SELECT id FROM compra WHERE id = ?";
                if ($checkStmt = mysqli_prepare($con, $checkQuery)) {
                    mysqli_stmt_bind_param($checkStmt, 'i', $row['id_usuario']);
                    mysqli_stmt_execute($checkStmt);
                    $checkResult = mysqli_stmt_get_result($checkStmt);
    
                    if (mysqli_num_rows($checkResult) == 0) { // No hay compras existentes, inserta nueva compra
                        $insertQuery = "INSERT INTO compra (cantidad, nombrepro, subtotal, id_orden, id)
                                        VALUES (?, ?, ?, ?, ?)";
                        if ($insertStmt = mysqli_prepare($con, $insertQuery)) {
                            mysqli_stmt_bind_param($insertStmt, 'isdii', 
                                $row['total_cantidad'], 
                                $row['nombres_productos'], 
                                $row['total_subtotal'], 
                                $row['id_usuario'], 
                                $row['id_usuario']
                            );
                            $insertResult = mysqli_stmt_execute($insertStmt);
    
                            if (!$insertResult) {
                                echo "Error en el insert: " . mysqli_error($con);
                            }
                        }
                    }
    
                    mysqli_stmt_close($checkStmt);
                } else {
                    echo "Error al preparar la consulta de verificación: " . mysqli_error($con);
                }
            }
    
            mysqli_stmt_close($stmt);
        } else {
            echo "Error al preparar la consulta: " . mysqli_error($con);
        }
    
        $this->cerrarBD();
    }
    
    
    
    
}
