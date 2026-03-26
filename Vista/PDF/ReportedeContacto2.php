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
        $this->Cell(0, 10, mb_convert_encoding("REPORTE DE DETALLE CONTACTOS", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C'); // Título de la tabla
        $this->Ln(10); // Salto de línea

        // Configuración de los campos de la tabla
        $this->SetFillColor(228, 100, 0); // Color de fondo
        $this->SetTextColor(255, 255, 255); // Color del texto
        $this->SetDrawColor(163, 163, 163); // Color del borde
        $this->SetFont('Arial', 'B', 11); // Tipo de fuente, negrita(B-I-U-BIU), tamañoTexto
        $this->Cell(10, 10, mb_convert_encoding('ID', 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 1); // Campo "ID"
        $this->Cell(30, 10, mb_convert_encoding('NOMBRE', 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 1); // Campo "NOMBRE"
        $this->Cell(30, 10, mb_convert_encoding('TELÉFONO', 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 1); // Campo "TELÉFONO"
        $this->Cell(50, 10, mb_convert_encoding('CORREO', 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 1); // Campo "CORREO"
        $this->Cell(30, 10, mb_convert_encoding('TIPO DE CONTACTO', 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 1); // Campo "TIPO DE CONTACTO"
        $this->Cell(50, 10, mb_convert_encoding('COMENTARIO', 'ISO-8859-1', 'UTF-8'), 1, 1, 'C', 1); // Campo "COMENTARIO"
        $this->Ln(5); // Salto de línea para empezar a llenar la tabla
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
        $sql = "SELECT id_conta, nombre, telefono, correo, tipo_contacto, comentario FROM contacto ORDER BY tipo_contacto";
        $result = mysqli_query($this->con, $sql);

        if (!$result) {
            die("Error en la consulta SQL: " . mysqli_error($this->con));
        }

        // Iterar sobre los resultados y agregarlos a la tabla
        while ($row = mysqli_fetch_assoc($result)) {
            $this->Cell(10, 10, mb_convert_encoding($row['id_conta'], 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 0); // Campo "ID"
            $this->Cell(30, 10, mb_convert_encoding($row['nombre'], 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 0); // Campo "NOMBRE"
            $this->Cell(30, 10, mb_convert_encoding($row['telefono'], 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 0); // Campo "TELÉFONO"
            $this->Cell(50, 10, mb_convert_encoding($row['correo'], 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 0); // Campo "CORREO"
            $this->Cell(30, 10, mb_convert_encoding($row['tipo_contacto'], 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 0); // Campo "TIPO DE CONTACTO"
            $this->Cell(50, 10, mb_convert_encoding($row['comentario'], 'ISO-8859-1', 'UTF-8'), 1, 1, 'C', 0); // Campo "COMENTARIO"
        }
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
