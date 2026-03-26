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
        $this->Cell(0, 10, mb_convert_encoding("REPORTE DE PRODUCTOS POR PRECIO", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C'); // Título de la tabla
        $this->Ln(10); // Salto de línea

        // Configuración de los campos de la tabla
        $this->SetFillColor(228, 100, 0); // Color de fondo
        $this->SetTextColor(255, 255, 255); // Color del texto
        $this->SetDrawColor(163, 163, 163); // Color del borde
        $this->SetFont('Arial', 'B', 11); // Tipo de fuente, negrita(B-I-U-BIU), tamañoTexto
        $this->Cell(40, 10, mb_convert_encoding('CATEGORÍA', 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 1); // Campo "CATEGORÍA"
        $this->Cell(40, 10, mb_convert_encoding('PRODUCTO MÁS CARO', 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 1); // Campo "PRODUCTO MÁS CARO"
        $this->Cell(25, 10, mb_convert_encoding('PRECIO CARO', 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 1); // Campo "PRECIO CARO"
        $this->Cell(40, 10, mb_convert_encoding('PRODUCTO MÁS BARATO', 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 1); // Campo "PRODUCTO MÁS BARATO"
        $this->Cell(25, 10, mb_convert_encoding('PRECIO BARATO', 'ISO-8859-1', 'UTF-8'), 1, 1, 'C', 1); // Campo "PRECIO BARATO"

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

        $result = mysqli_query($this->con, $sql);

        if (!$result) {
            die("Error en la consulta SQL: " . mysqli_error($this->con));
        }

        // Iterar sobre los resultados y agregarlos a la tabla
        while ($row = mysqli_fetch_assoc($result)) {
            $this->Cell(40, 10, mb_convert_encoding($row['categoria'], 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 0); // Campo "CATEGORÍA"
            $this->Cell(40, 10, mb_convert_encoding($row['nombre_caro'], 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 0); // Campo "PRODUCTO MÁS CARO"
            $this->Cell(25, 10, mb_convert_encoding($row['precio_caro'], 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 0); // Campo "PRECIO CARO"
            $this->Cell(40, 10, mb_convert_encoding($row['nombre_barato'], 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 0); // Campo "PRODUCTO MÁS BARATO"
            $this->Cell(25, 10, mb_convert_encoding($row['precio_barato'], 'ISO-8859-1', 'UTF-8'), 1, 1, 'C', 0); // Campo "PRECIO BARATO"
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
