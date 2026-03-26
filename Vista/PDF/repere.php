<?php
require('./fpdf.php');

class PDF extends FPDF
{
    public $con;

    // Conexión a la base de datos
    function connectDB()
    {
        $this->con = mysqli_connect("localhost", "root", "", "tablenow") or die("Problemas con la conexión a la base de datos");
    }

    // Cabecera de página
    function Header()
    {
        $this->connectDB();

        // Configuración del logo
        $this->Image('DC.jpg', 10, 10, 20); // Logo de la empresa, moverDerecha, moverAbajo, tamañoIMG

        // Configuración del título del documento
        $this->SetFont('Arial', 'B', 19); // Tipo de fuente, negrita(B-I-U-BIU), tamañoTexto
        $this->SetTextColor(0, 0, 0); // Color del texto

        // Centrar el título
        $this->Cell(0, 15, mb_convert_encoding('DIMMA CODE', 'ISO-8859-1', 'UTF-8'), 0, 1, 'C'); // AnchoCelda, AltoCelda, título, borde(1-0), saltoLinea(1-0), posición(L-C-R), ColorFondo(1-0)
        $this->Ln(10); // Salto de línea

        // Configuración del título de la tabla
        $this->SetTextColor(228, 100, 0); // Color del texto
        $this->SetFont('Arial', 'B', 15); // Tipo de fuente, negrita(B-I-U-BIU), tamañoTexto
        $this->Cell(0, 10, mb_convert_encoding("REPORTE DE USUARIOS POR ROL", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C'); // Título de la tabla
        $this->Ln(10); // Salto de línea

        // Configuración de los campos de la tabla
        $this->Cell(60); // Movernos a la derecha
        $this->Cell(40, 10, mb_convert_encoding('ID Reserva', 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 1);
        $this->Cell(40, 10, mb_convert_encoding('Nombre Cliente', 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 1);
        $this->Cell(40, 10, mb_convert_encoding('Fecha Reserva', 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 1);
        $this->Cell(40, 10, mb_convert_encoding('Hora Reserva', 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 1);
        $this->Cell(40, 10, mb_convert_encoding('Mesa', 'ISO-8859-1', 'UTF-8'), 1, 1, 'C', 1);
    }

    // Pie de página
    function Footer()
    {
        $this->SetY(-15); // Posición: a 1,5 cm del final
        $this->SetFont('Arial', 'I', 8); // Tipo de fuente, cursiva, tamañoTexto
        $this->Cell(0, 10, mb_convert_encoding('Página ', 'ISO-8859-1', 'UTF-8') . $this->PageNo() . '/{nb}', 0, 0, 'C'); // Pie de página (número de página)

        $this->SetY(-30); // Posición: a 3 cm del final
        $this->SetFont('Arial', 'I', 8); // Tipo de fuente, cursiva, tamañoTexto
        $hoy = date('d/m/Y');
        $this->Cell(0, 10, mb_convert_encoding($hoy, 'ISO-8859-1', 'UTF-8'), 0, 0, 'C'); // Pie de página (fecha)
    }

    // Método para agregar contenido de la tabla
    function LoadData()
    {
        $sql = "SELECT r.id, r.nombre, r.dia, r.hora, m.numero_mesa
                FROM reservacion r
                INNER JOIN mesa m ON r.id_mesa = m.id_mesa";

        $result = mysqli_query($this->con, $sql);

        // Iterar sobre los resultados y agregarlos a la tabla
        $hayResultados = false;
        while ($row = mysqli_fetch_assoc($result)) {
            $hayResultados = true;
            $this->Cell(60); // Movernos a la derecha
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
}

// Crear el objeto PDF
$pdf = new PDF();
$pdf->AliasNbPages(); // Mostrar la página actual y el total de páginas
$pdf->AddPage(); // Añadir una página (orientación: portrait, tamaño: A4)

$pdf->SetFont('Arial', '', 12); // Tipo de fuente y tamaño
$pdf->SetDrawColor(163, 163, 163); // Color del borde

// Llamar al método para cargar los datos
$pdf->LoadData();

// Cerrar conexión a la base de datos
mysqli_close($pdf->con);

// Salida del PDF
$pdf->Output('Prueba.pdf', 'I'); // Nombre del archivo de salida, Visor (I->visualizar, D->descargar)
?>
