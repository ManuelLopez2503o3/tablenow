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
        $this->Cell(0, 10, mb_convert_encoding("REPORTE DE PAGOS", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C'); // Título de la tabla
        $this->Ln(10); // Salto de línea

        // Configuración de los campos de la tabla
        $this->SetFillColor(228, 100, 0); // Color de fondo
        $this->SetTextColor(255, 255, 255); // Color del texto
        $this->SetDrawColor(163, 163, 163); // Color del borde
        $this->SetFont('Arial', 'B', 11); // Tipo de fuente, negrita(B-I-U-BIU), tamañoTexto
        
        // Centrar los campos de la tabla
        $this->Cell(40); // Movernos a la derecha
        $this->Cell(50, 10, mb_convert_encoding('Método de pago', 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 1); // Campo "Método de pago"
        $this->Cell(50, 10, mb_convert_encoding('Total Pagado', 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 1); // Campo "Total Pagado"
        $this->Cell(50, 10, mb_convert_encoding('Total Transacciones', 'ISO-8859-1', 'UTF-8'), 1, 1, 'C', 1); // Campo "Total Transacciones"

        $this->Ln(5); // Salto de línea para empezar a llenar la tabla
    }

    // Pie de página
    function Footer()
    {
        $this->SetY(-15); // Posición: a 1,5 cm del final
        $this->SetFont('Arial', 'I', 8); // Tipo de fuente, cursiva, tamañoTexto
        $this->Cell(0, 10, mb_convert_encoding('Página ', 'ISO-8859-1', 'UTF-8') . $this->PageNo() . '/{nb}', 0, 0, 'C'); // Pie de página (número de página)

        $this->SetY(-15); // Posición: a 1,5 cm del final
        $this->SetFont('Arial', 'I', 8); // Tipo de fuente, cursiva, tamañoTexto
        $hoy = date('d/m/Y');
        $this->Cell(0, 10, mb_convert_encoding($hoy, 'ISO-8859-1', 'UTF-8'), 0, 0, 'C'); // Pie de página (fecha)
    }

    // Método para agregar contenido de la tabla
    function LoadData()
    {
        $this->connectDB();

        $sql = "SELECT tipo_pago, SUM(total) AS total_pagado, COUNT(*) AS total_transacciones 
                FROM pago
                GROUP BY tipo_pago";

        $result = mysqli_query($this->con, $sql);

        $total_general_pagado = 0;
        $total_general_transacciones = 0;

        // Iterar sobre los resultados y agregarlos a la tabla
        while ($row = mysqli_fetch_assoc($result)) {
            $total_pagado = $row['total_pagado'] ?? 0;
            $total_transacciones = $row['total_transacciones'] ?? 0;

            $this->Cell(40); // Movernos a la derecha
            $this->Cell(50, 10, mb_convert_encoding($row['tipo_pago'], 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 0); // Campo "Método de pago"
            $this->Cell(50, 10, mb_convert_encoding('$' . number_format($total_pagado, 2), 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 0); // Campo "Total Pagado"
            $this->Cell(50, 10, mb_convert_encoding($total_transacciones, 'ISO-8859-1', 'UTF-8'), 1, 1, 'C', 0); // Campo "Total Transacciones"

            $total_general_pagado += $total_pagado;
            $total_general_transacciones += $total_transacciones;
        }

        // Agregar fila de total general
        $this->Cell(40); // Movernos a la derecha
        $this->SetFillColor(228, 100, 0); // Color de fondo
        $this->SetTextColor(255, 255, 255); // Color del texto
        $this->Cell(50, 10, mb_convert_encoding('Total General', 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 1); // Campo "Total General"
        $this->Cell(50, 10, mb_convert_encoding('$' . number_format($total_general_pagado, 2), 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 1); // Total Pagado General
        $this->Cell(50, 10, mb_convert_encoding($total_general_transacciones, 'ISO-8859-1', 'UTF-8'), 1, 1, 'C', 1); // Total Transacciones General
    }
}

// Crear el objeto PDF
$pdf = new PDF();
$pdf->AddPage(); // Añadir una página (orientación: portrait, tamaño: A4)
$pdf->AliasNbPages(); // Mostrar la página actual y el total de páginas

$pdf->SetFont('Arial', '', 12); // Tipo de fuente y tamaño
$pdf->SetDrawColor(163, 163, 163); // Color del borde

// Llamar al método para cargar los datos
$pdf->LoadData();

// Cerrar conexión a la base de datos
mysqli_close($pdf->con);

// Salida del PDF
$pdf->Output('Prueba.pdf', 'I'); // Nombre del archivo de salida, Visor (I->visualizar, D->descargar)
?>
