<?php
class Reporte
{
    private $con;

    public function conexionBd()
    {
        $this->con = mysqli_connect("localhost", "root", "", "tablenow") or die("Problemas con la conexión a la base de datos");
    }

    public function cerrarBD()
    {
        mysqli_close($this->con);
    }

    public function listarBotones()
    {


        echo '<form action="../controlador/ctrlReporte.php" method="post">';
        echo '<input type="hidden" name="id" value="2">';
        echo '<input class="modificar" type="submit" value="Reporte de usuarios">';
        echo '</form>';

        echo '<form action="../controlador/ctrlReporte.php" method="post">';
        echo '<input type="hidden" name="id" value="3">';
        echo '<input class="modificar" type="submit" value="Reporte de contacto">';
        echo '</form>';

        echo '<form action="../controlador/ctrlReporte.php" method="post">';
        echo '<input type="hidden" name="id" value="4">';
        echo '<input class="modificar" type="submit" value="Reporte de reservaciones">';
        echo '</form>';

        echo '<form action="../controlador/ctrlReporte.php" method="post">';
        echo '<input type="hidden" name="id" value="5">';
        echo '<input class="modificar" type="submit" value="Reporte de productos">';
        echo '</form>';

        echo '<form action="../controlador/ctrlReporte.php" method="post">';
        echo '<input type="hidden" name="id" value="6">';
        echo '<input class="modificar" type="submit" value="Reportes de pedidos">';
        echo '</form>';

        echo '<form action="../controlador/ctrlReporte.php" method="post">';
        echo '<input type="hidden" name="id" value="7">';
        echo '<input class="modificar" type="submit" value="reporte de pagos">';
        echo '</form>';
    }
    public function generarReporteUsuariosPorRol()
    {
        echo '<form action="../controlador/ctrlReporte.php" method="post">';
        echo '<input type="hidden" name="id" value="1">';
        echo '<input class="modificar" type="submit" value="Regresar">';
        echo '</form>';
        echo '<form action="../Vista/PDF/ReporteUsuariosporRol.php/" method="post">';
        echo '<input type="hidden" name="id" value="8">';
        echo '<input class="modificar" type="submit" value="Obtener PDF">';
        echo '</form>';

        $this->conexionBd();

        $sql = "SELECT roles.descripcion, COUNT(usuarios.id_rol) AS total_usuarios 
                FROM usuarios 
                INNER JOIN roles ON usuarios.id_rol = roles.id_rol
                GROUP BY roles.descripcion 
                ORDER BY total_usuarios DESC";

        $resultado = mysqli_query($this->con, $sql);

        if (mysqli_num_rows($resultado) > 0) {
            echo "<h2>Reporte de Usuarios por Rol</h2>";
            echo "<table>
                    <tr>
                        <th>Rol</th>
                        <th>Total Usuarios</th>
                    </tr>";

            while ($fila = mysqli_fetch_assoc($resultado)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($fila['descripcion'], ENT_QUOTES, 'UTF-8') . "</td>";
                echo "<td>" . htmlspecialchars($fila['total_usuarios'], ENT_QUOTES, 'UTF-8') . "</td>";
                echo "</tr>";
            }

            echo "</table>";
        } else {
            echo "<p>No se encontraron datos para mostrar.</p>";
        }

        $this->cerrarBD(); // Cerrar la conexión a la base de datos
    }

    public function generarReporteDeContactosPorTipo()
    {
        echo '<form action="../controlador/ctrlReporte.php" method="post">';
        echo '<input type="hidden" name="id" value="1">';
        echo '<input class="modificar" type="submit" value="Regresar">';
        echo '</form>';
        echo '<form action="../Vista/PDF/ReportedeContacto.php/" method="post">';
        echo '<input type="hidden" name="id" value="8">';
        echo '<input class="modificar" type="submit" value="Obtener PDF">';
        echo '</form>';
        echo '<form action="../Vista/PDF/ReportedeContacto2.php/" method="post">';
        echo '<input type="hidden" name="id" value="8">';
        echo '<input class="modificar" type="submit" value="Obtener PDF">';
        echo '</form>';

        $this->conexionBd(); 

        $sql = "SELECT tipo_contacto, COUNT(id_conta) AS total_contactos FROM contacto GROUP BY tipo_contacto";
        $resultado = mysqli_query($this->con, $sql);

        if (mysqli_num_rows($resultado) > 0) {
            echo "<h2>Reporte de Contactos por Tipo</h2>";
            echo "<table border='1'>
                <tr>
                    <th>Tipo de Contacto</th>
                    <th>Total Contactos</th>
                </tr>";

            while ($fila = mysqli_fetch_assoc($resultado)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($fila['tipo_contacto'], ENT_QUOTES, 'UTF-8') . "</td>";
                echo "<td>" . htmlspecialchars($fila['total_contactos'], ENT_QUOTES, 'UTF-8') . "</td>";
                echo "</tr>";
            }

            echo "</table>";

            echo "<h2>Detalles de Contactos</h2>";
            $sqlDetalles = "SELECT id_conta, nombre, telefono, correo, tipo_contacto, comentario FROM contacto ORDER BY tipo_contacto";
            $resultadoDetalles = mysqli_query($this->con, $sqlDetalles);

            if (mysqli_num_rows($resultadoDetalles) > 0) {
                echo "<table border='1'>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Tipo de Contacto</th>
                        <th>Comentario</th>
                    </tr>";

                while ($filaDetalle = mysqli_fetch_assoc($resultadoDetalles)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($filaDetalle['id_conta'], ENT_QUOTES, 'UTF-8') . "</td>";
                    echo "<td>" . htmlspecialchars($filaDetalle['nombre'], ENT_QUOTES, 'UTF-8') . "</td>";
                    echo "<td>" . htmlspecialchars($filaDetalle['telefono'], ENT_QUOTES, 'UTF-8') . "</td>";
                    echo "<td>" . htmlspecialchars($filaDetalle['correo'], ENT_QUOTES, 'UTF-8') . "</td>";
                    echo "<td>" . htmlspecialchars($filaDetalle['tipo_contacto'], ENT_QUOTES, 'UTF-8') . "</td>";
                    echo "<td>" . htmlspecialchars($filaDetalle['comentario'], ENT_QUOTES, 'UTF-8') . "</td>";
                    echo "</tr>";
                }

                echo "</table>";
            } else {
                echo "<p>No se encontraron detalles de contactos para mostrar.</p>";
            }
        } else {
            echo "<p>No se encontraron contactos para mostrar.</p>";
        }

    }



    public function obtenerReservacionesPorDia()
    {
        $this->conexionBd();

        $sql = "SELECT DATE(dia) as dia, COUNT(*) as total_reservaciones
                FROM reservacion
                GROUP BY DATE(dia)
                ORDER BY DATE(dia)";

        $result = mysqli_query($this->con, $sql);

        $data = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        echo '<form action="../controlador/ctrlReporte.php" method="post">';
        echo '<input type="hidden" name="id" value="1">';
        echo '<input class="modificar" type="submit" value="Regresar">';
        echo '</form>';
        echo '<form action="../Vista/PDF/ReporteReservaciones.php" method="post">';
        echo '<input type="hidden" name="id" value="8">';
        echo '<input class="modificar" type="submit" value="Obtener PDF">';
        echo '</form>';

        $this->cerrarBD();

        return $data;
    }
    public function ReporteProductosPorPrecio()
    {
        echo '<form action="../controlador/ctrlReporte.php" method="post">';
        echo '<input type="hidden" name="id" value="1">';
        echo '<input class="modificar" type="submit" value="Regresar">';
        echo '</form>';
        echo '<form action="../Vista/PDF/ReporteProductoprecio.php" method="post">';
        echo '<input type="hidden" name="id" value="8">';
        echo '<input class="modificar" type="submit" value="Obtener PDF">';
        echo '</form>';
    
        $this->conexionBd(); 
    
        $sql = "
            SELECT c.nombre AS categoria,
                   (SELECT p1.nombrep FROM productos p1 WHERE p1.id_cate = c.id_cate ORDER BY p1.precio DESC LIMIT 1) AS nombre_caro,
                   (SELECT p1.precio FROM productos p1 WHERE p1.id_cate = c.id_cate ORDER BY p1.precio DESC LIMIT 1) AS precio_caro,
                   (SELECT p2.nombrep FROM productos p2 WHERE p2.id_cate = c.id_cate ORDER BY p2.precio ASC LIMIT 1) AS nombre_barato,
                   (SELECT p2.precio FROM productos p2 WHERE p2.id_cate = c.id_cate ORDER BY p2.precio ASC LIMIT 1) AS precio_barato
            FROM categorias c
            INNER JOIN productos p ON c.id_cate = p.id_cate
            GROUP BY c.nombre
            ORDER BY c.nombre;
        ";
    
        $resultado = mysqli_query($this->con, $sql);
    
        if (mysqli_num_rows($resultado) > 0) {
            echo "<h2>Reporte de Productos por Precio</h2>";
            echo "<table border='1'>
                    <tr>
                        <th>Categoría</th>
                        <th>Producto Más Caro</th>
                        <th>Precio</th>
                        <th>Producto Más Barato</th>
                        <th>Precio</th>
                    </tr>";
    
            while ($fila = mysqli_fetch_assoc($resultado)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($fila['categoria'], ENT_QUOTES, 'UTF-8') . "</td>";
                echo "<td>" . htmlspecialchars($fila['nombre_caro'], ENT_QUOTES, 'UTF-8') . "</td>";
                echo "<td>" . htmlspecialchars(number_format($fila['precio_caro'], 2), ENT_QUOTES, 'UTF-8') . "</td>";
                echo "<td>" . htmlspecialchars($fila['nombre_barato'], ENT_QUOTES, 'UTF-8') . "</td>";
                echo "<td>" . htmlspecialchars(number_format($fila['precio_barato'], 2), ENT_QUOTES, 'UTF-8') . "</td>";
                echo "</tr>";
            }
    
            echo "</table>";
        } else {
            echo "<p>No se encontraron datos para mostrar.</p>";
        }
    
    }
    public function ComprasPorRangoDePrecios()
    {
        echo '<form action="../controlador/ctrlReporte.php" method="post">';
        echo '<input type="hidden" name="id" value="1">';
        echo '<input class="modificar" type="submit" value="Regresar">';
        echo '</form>';
        echo '<form action="../Vista/PDF/ReporteDeComprasRangoPrecio.php" method="post">';
        echo '<input type="hidden" name="id" value="1">';
        echo '<input class="modificar" type="submit" value="PDF">';
        echo '</form>';
        $this->conexionBd();
    

    
        $sql = "
            SELECT 
                CASE 
                    WHEN subtotal BETWEEN 0 AND 100 THEN '0 - 100'
                    WHEN subtotal BETWEEN 101 AND 500 THEN '101 - 500'
                    WHEN subtotal BETWEEN 501 AND 1000 THEN '501 - 1000'
                    WHEN subtotal BETWEEN 1001 AND 2000 THEN '1001 - 2000'
                    ELSE '2001+' 
                END AS rango_precio,
                COUNT(*) AS cantidad_compras
            FROM compra
            GROUP BY rango_precio
            ORDER BY MIN(subtotal)
        ";
    
        $resultado = mysqli_query($this->con, $sql);
    
        if (mysqli_num_rows($resultado) > 0) {
            echo "<h2>Reporte de Compras de productos por Rango de Precios</h2>";
            echo "<table border='1'>
                    <tr>
                        <th>Rango de Precios</th>
                        <th>Cantidad de Compras</th>
                    </tr>";
    
            while ($fila = mysqli_fetch_assoc($resultado)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($fila['rango_precio'], ENT_QUOTES, 'UTF-8') . "</td>";
                echo "<td>" . htmlspecialchars($fila['cantidad_compras'], ENT_QUOTES, 'UTF-8') . "</td>";
                echo "</tr>";
            }
    
            echo "</table>";
        } else {
            echo "<p>No se encontraron datos para mostrar.</p>";
        }
    
        
    }
    public function mostrarReportePagos() {
        echo '<form action="../controlador/ctrlReporte.php" method="post">';
        echo '<input type="hidden" name="id" value="1">';
        echo '<input class="modificar" type="submit" value="Regresar">';
        echo '</form>';
        echo '<form action="../Vista/PDF/ReportedePagos.php" method="post">';
        echo '<input type="hidden" name="id" value="1">';
        echo '<input class="modificar" type="submit" value="PDF">';
        echo '</form>';
        $this->conexionBd();
    
        $sql = "SELECT tipo_pago, SUM(total) AS total_pagado, COUNT(*) AS total_transacciones 
                FROM pago
                GROUP BY tipo_pago";
    
        $result = mysqli_query($this->con, $sql);
    
        if ($result && mysqli_num_rows($result) > 0) {
            echo "<h2>Reporte de Pagos Recibidos</h2>";
            echo "<table border='1'><thead><tr><th>Método de Pago</th><th>Cantidad Total</th><th>Número de Transacciones</th></tr></thead><tbody>";
    
            $total_general_pagado = 0;
            $total_general_transacciones = 0;
    
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr><td>" . htmlspecialchars($row["tipo_pago"]) . "</td><td>$" . number_format($row["total_pagado"], 2) . "</td><td>" . $row["total_transacciones"] . "</td></tr>";
                $total_general_pagado += $row["total_pagado"];
                $total_general_transacciones += $row["total_transacciones"];
            }
    
            echo "<tr><th>Total General</th><th>$" . number_format($total_general_pagado, 2) . "</th><th>" . $total_general_transacciones . "</th></tr>";
            echo "</tbody></table>";
        } else {
            echo "No se encontraron pagos.";
        }
    
        // Cierra la conexión a la base de datos
        $this->cerrarBD();
    }
    
    
    
    

    
    

}
