<?php
require('./fpdf.php');

class PDF extends FPDF
{
    public $con;

    // Conexión a la base de datos
    function connectDB()
    {
        $this->con = mysqli_connect("localhost", "root", "", "tablenow");
        if (!$this->con) {
            die("Error al conectar a la base de datos: " . mysqli_connect_error());
        }
    }

    // Cabecera de página
    function Header()
    {
        // Configuración del logo
        $this->Image('DC.jpg', 10, 10, 20);
        
        // Configuración del título del documento
        $this->SetFont('Arial', 'B', 19);
        $this->SetTextColor(0, 0, 0);
        $this->Cell(0, 15, mb_convert_encoding('DIMMA CODE', 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');
        $this->Ln(10);

        // Configuración del título de la tabla
        $this->SetTextColor(228, 100, 0);
        $this->SetFont('Arial', 'B', 15);
        $this->Cell(0, 10, mb_convert_encoding("REPORTE DE COMPRA", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');
        $this->Ln(10);

        // Configuración de los campos de la tabla
        $this->SetFillColor(228, 100, 0);
        $this->SetTextColor(255, 255, 255);
        $this->SetDrawColor(163, 163, 163);
        $this->SetFont('Arial', '', 11);

        // Encabezados de la tabla detallepedido
        $this->Cell(40);
        $this->Cell(50, 10, mb_convert_encoding('Producto', 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 1);
        $this->Cell(50, 10, mb_convert_encoding('Precio', 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 1);
        $this->Cell(50, 10, mb_convert_encoding('Cantidad', 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 1);
        $this->Cell(50, 10, mb_convert_encoding('Precio Total', 'ISO-8859-1', 'UTF-8'), 1, 1, 'C', 1);
    }

    // Pie de página
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, mb_convert_encoding('Página ', 'ISO-8859-1', 'UTF-8') . $this->PageNo() . '/{nb}', 0, 0, 'C');
        
        $this->SetY(-30); // Ajustar la posición para evitar solapamientos
        $this->SetFont('Arial', 'I', 8);
        $hoy = date('d/m/Y');
        $this->Cell(0, 10, mb_convert_encoding($hoy, 'ISO-8859-1', 'UTF-8'), 0, 0, 'C');
    }

    // Método para agregar contenido de la tabla detallepedido
    function LoadDetallePedido($id)
    {
        if (empty($id)) {
            die('ID no proporcionado.');
        }

        $id = mysqli_real_escape_string($this->con, $id); // Escapar el ID para prevenir inyecciones SQL
        $sql = "SELECT p.nombrep, p.precio, d.cantidad, d.preciop
                FROM detallepedido d
                INNER JOIN productos p ON d.id_prod = p.id_prod
                WHERE d.id = $id";

        $result = mysqli_query($this->con, $sql);

        if (!$result) {
            die('Error en la consulta: ' . mysqli_error($this->con));
        }

        // Iterar sobre los resultados y agregarlos a la tabla
        $hayResultados = false;
        while ($row = mysqli_fetch_assoc($result)) {
            $hayResultados = true;
            $this->Cell(40);
            $this->Cell(50, 10, mb_convert_encoding($row['nombrep'], 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 0);
            $this->Cell(50, 10, mb_convert_encoding('$' . number_format($row['precio'], 2), 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 0);
            $this->Cell(50, 10, mb_convert_encoding($row['cantidad'], 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 0);
            $this->Cell(50, 10, mb_convert_encoding('$' . number_format($row['preciop'], 2), 'ISO-8859-1', 'UTF-8'), 1, 1, 'C', 0);
        }

        if (!$hayResultados) {
            $this->Cell(0, 10, 'No hay resultados para mostrar.', 1, 1, 'C', 0);
        }
    }

    // Método para agregar contenido de la tabla reserva
    function LoadData($id)
    {
        if (empty($id)) {
            die('ID no proporcionado.');
        }

        $id = mysqli_real_escape_string($this->con, $id); // Escapar el ID para prevenir inyecciones SQL
        $sql = "SELECT r.id, r.nombre, r.dia, r.hora, m.numero_mesa
                FROM reservacion r
                INNER JOIN mesa m ON r.id_mesa = m.id_mesa
                WHERE r.id = $id";

        $result = mysqli_query($this->con, $sql);

        $this->Ln(10); // Salto de línea antes de la nueva tabla

        // Configuración de los campos de la tabla
        $this->SetDrawColor(163, 163, 163); // Color del borde
        $this->SetFont('Arial', 'B', 11); // Tipo de fuente y tamaño

        // Encabezados de la tabla reserva
        $this->Cell(40); // Movernos un poco más a la derecha
        $this->Cell(40, 10, mb_convert_encoding('ID Reserva', 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 0);
        $this->Cell(40, 10, mb_convert_encoding('Nombre Cliente', 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 0);
        $this->Cell(40, 10, mb_convert_encoding('Fecha Reserva', 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 0);
        $this->Cell(40, 10, mb_convert_encoding('Hora Reserva', 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 0);
        $this->Cell(40, 10, mb_convert_encoding('Mesa', 'ISO-8859-1', 'UTF-8'), 1, 1, 'C', 0);
        $this->Ln(5);

        // Iterar sobre los resultados y agregarlos a la tabla
        $hayResultados = false;
        while ($row = mysqli_fetch_assoc($result)) {
            $hayResultados = true;
            $this->Cell(40); // Movernos un poco más a la derecha
            $this->Cell(40, 10, mb_convert_encoding($row['id'], 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 0);
            $this->Cell(40, 10, mb_convert_encoding($row['nombre'], 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 0);
            $this->Cell(40, 10, mb_convert_encoding($row['dia'], 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 0);
            $this->Cell(40, 10, mb_convert_encoding($row['hora'], 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 0);
            $this->Cell(40, 10, mb_convert_encoding($row['numero_mesa'], 'ISO-8859-1', 'UTF-8'), 1, 1, 'C', 0);
        }

        if (!$hayResultados) {
            $this->Cell(0, 10, 'No hay resultados para mostrar.', 1, 1, 'C', 0);
        }
    }

    // Método para agregar el subtotal

    // Método para agregar el total
    function LoadTotal($id)
    {
        if (empty($id)) {
            die('ID no proporcionado.');
        }

        $id = mysqli_real_escape_string($this->con, $id); // Escapar el ID para prevenir inyecciones SQL
        $consultaSubtotal = "SELECT SUM(d.preciop) AS subtotal
                             FROM detallepedido d
                             WHERE d.id = ?";
        $querySubtotal = $this->con->prepare($consultaSubtotal);
        $querySubtotal->bind_param("i", $id);
        $querySubtotal->execute();
        $resultadoSubtotal = $querySubtotal->get_result();

        if ($filaSubtotal = $resultadoSubtotal->fetch_assoc()) {
            $subtotal = $filaSubtotal["subtotal"] ?? 0;
        } else {
            $subtotal = 0;
        }

        $comision = 50;
        $total = $subtotal + $comision;

        $this->Ln(10); // Salto de línea antes de la nueva tabla

        // Configuración de los campos de la tabla total
        $this->SetDrawColor(163, 163, 163); // Color del borde
        $this->SetFont('Arial', 'B', 11); // Tipo de fuente y tamaño

        // Encabezados de la tabla total
        $this->Cell(100); // Movernos un poco más a la derecha
        $this->Cell(40, 10, mb_convert_encoding('Subtotal', 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 0);
        $this->Cell(40, 10, mb_convert_encoding('Total', 'ISO-8859-1', 'UTF-8'), 1, 1, 'C', 0);
        $this->Ln(5);

        // Agregar los valores calculados
        $this->Cell(100); // Movernos un poco más a la derecha
        $this->Cell(40, 10, mb_convert_encoding('$' . number_format($subtotal, 2), 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 0);
        $this->Cell(40, 10, mb_convert_encoding('$' . number_format($total, 2), 'ISO-8859-1', 'UTF-8'), 1, 1, 'C', 0);
    }
}

// Crear el objeto PDF
$pdf = new PDF('L'); // Orientación horizontal (landscape)
$pdf->connectDB(); // Conectar a la base de datos
$pdf->AddPage(); // Añadir una página (orientación: landscape, tamaño: A4)
$pdf->AliasNbPages(); // Mostrar la página actual y el total de páginas

$pdf->SetFont('Arial', '', 12); // Tipo de fuente y tamaño
$pdf->SetDrawColor(163, 163, 163); // Color del borde

// Recuperar el ID desde la URL
$id = isset($_GET['id']) ? $_GET['id'] : null;

// Llamar al método para cargar los datos de detallepedido
$pdf->LoadDetallePedido($id);

// Llamar al método para cargar los datos de reserva
$pdf->LoadData($id);

// Llamar al método para cargar el total
$pdf->LoadTotal($id);

$pdf->Output(); // Generar el PDF

// Cerrar conexión a la base de datos
mysqli_close($pdf->con);
?>
