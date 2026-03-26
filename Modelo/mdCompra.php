<?php
class Compra
{
    private $cantidad;
    private $nombrepro;
    private $subtotal;
    private $id_orden;
    private $id_usuario;

    public function inicializar($cantidad, $nombrepro, $subtotal, $id_orden, $id_usuario)
    {
        $this->cantidad = $cantidad;
        $this->nombrepro = $nombrepro;
        $this->subtotal = $subtotal;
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

    
    
    public function listarCompras() {
        $con = $this->conexionBd();
    
        $registro = mysqli_query($con, "SELECT * FROM compra ORDER BY id_com ASC")
            or die("Error en la consulta" . mysqli_error($con));
    
        echo '<table border="1" cellspacing="0" cellpadding="10">';
        echo '<tr><th>Numero de compra</th><th>Cantidad</th><th>Nombre de productos</th><th>Subtotal</th><th>Numero de pedido</th><th>Eliminar</th></tr>';
    
        while ($reg = mysqli_fetch_array($registro)) {
            echo '<tr>';
            echo '<td>' . $reg[0] . '</td>';
            echo '<td>' . $reg[1] . '</td>';
            echo '<td>' . $reg[2] . '</td>';
            echo '<td>' . $reg[3] . '</td>';
            echo '<td>' . $reg[4] . '</td>';
    
            $checkQuery = "SELECT COUNT(*) AS count FROM pedido WHERE id_orden = '" . $reg['id_orden'] . "'";
            $checkResult = mysqli_query($con, $checkQuery);
            $row = mysqli_fetch_assoc($checkResult);
    
            if ($row['count'] == 0) {
                $insertPedidoQuery = "INSERT INTO pedido (id_orden) VALUES ('" . $reg['id_orden'] . "')";
                $insertPedidoResult = mysqli_query($con, $insertPedidoQuery);
                if (!$insertPedidoResult) {
                    echo "Error en la inserción del pedido: " . mysqli_error($con);
                }
            }
    
            echo '<td>';
            echo '<form action="../controlador/ctrlCompra.php" method="post" style="display:inline-block;">';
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



    public function eliminarCompra($id)
    {
        if (isset($_POST['confirmar'])) {
            if ($_POST['confirmar'] == 'si') {
                $conexion = $this->conexionBd();
                $query = "DELETE FROM compra WHERE id_com='$id'";
                $resultado = mysqli_query($conexion, $query);
    
                if ($resultado) {
                    echo '<h1>Se ha borrado la compra correctamente</h1>';
                } else {
                    echo '<h1>Error al intentar borrar la compra</h1>';
                }
                echo '<form action="../controlador/ctrlCompra.php" method="post">';
                echo '<input type="hidden" name="id" value="2">';
                echo '<input class="modificar" type="submit" value="Regresar">';
                echo '</form>';
            } else {
                echo '<h1>Se canceló la eliminación de la compra</h1>';
    
                echo '<form action="../controlador/ctrlCompra.php" method="post">';
                echo '<input type="hidden" name="id" value="2">';
                echo '<input class="modificar" type="submit" value="Regresar">';
                echo '</form>';
            }
        } else {
            $conexion = $this->conexionBd();
            $query = "SELECT id_com, cantidad,nombrepro,subtotal FROM compra WHERE id_com = '$id'";
            $registro = mysqli_query($conexion, $query) or die(mysqli_error($conexion));
    
            if ($reg = mysqli_fetch_array($registro)) {
                echo "<b>Compra: </b><br><br>";
                echo "Cantidad: " . $reg['cantidad'] . "<br>";
                echo "productos: " . $reg['nombrepro'] . "<br>";
                echo "Subtotal: " . $reg['subtotal'] . "<br>";
               
                echo '<br><br>¿Estás seguro de que deseas eliminar esta compra?';
                echo '<form action="../Controlador/ctrlCompra.php" method="post">';
                echo '<input type="hidden" name="confirmar" value="si">';
                echo '<input type="hidden" name="codigo" value="' . $id . '">';
                echo '<input type="hidden" name="id" value="3">';
                echo '<input class="modificar" type="submit" value="Confirmar">';
                echo '</form>';
                echo '<form action="../Controlador/ctrlCompra.php" method="post">';
                echo '<input type="hidden" name="id" value="2">';
                echo '<input class="modificar" type="submit" value="Cancelar">';
                echo '</form>';
            } else {
                echo 'No existe un usuario con dicho código';
                echo '<form action="../Controlador/ctrlCompra.php" method="post">';
                echo '<input type="hidden" name="id" value="2">';
                echo '<input class="modificar" type="submit" value="Regresar">';
                echo '</form>';
            }
        }
    }
    


   
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    

    
}
