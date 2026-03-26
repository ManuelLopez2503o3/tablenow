<?php
class Grafica {
    private $con;

    public function conexionBd() {
        $this->con = mysqli_connect("localhost", "root", "", "tablenow") or die("Problemas con la conexión a la base de datos");
    }

    public function cerrarBD() {
        mysqli_close($this->con);
    }

    public function obtenerDatosUsuarios() {
        $this->conexionBd();
        $sql = "SELECT u.id, r.id_rol 
                FROM usuarios u
                INNER JOIN roles r ON u.id_rol = r.id_rol";
        $resul = mysqli_query($this->con, $sql);
        
        $data = array();
        while($row = mysqli_fetch_assoc($resul)) {
            $data[] = $row;
        }

        $this->cerrarBD();
        return $data;
    }

    public function obtenerDatosReservacionesPorDia() {
        $this->conexionBd();
        $sql = "SELECT DATE(dia) as dia, COUNT(id_reser) as total_reservaciones 
                FROM reservacion 
                GROUP BY DATE(dia)";
        $resul = mysqli_query($this->con, $sql);
        
        $data = array();
        while($row = mysqli_fetch_assoc($resul)) {
            $data[] = $row;
        }
    
        $this->cerrarBD();
        return $data;
    }

    public function obtenerDatosReservacionesPorHora() {
        $this->conexionBd();
        $sql = "SELECT HOUR(hora) as hora, COUNT(id_reser) as total_reservaciones 
                FROM reservacion 
                GROUP BY HOUR(hora)";
        $resul = mysqli_query($this->con, $sql);
        
        $data = array();
        while($row = mysqli_fetch_assoc($resul)) {
            $data[] = $row;
        }
    
        $this->cerrarBD();
        return $data;
    }
    public function obtenerDatosContactosPorTipo() {
        $this->conexionBd();
        $sql = "SELECT tipo_contacto, COUNT(*) AS total_contactos 
                FROM contacto 
                GROUP BY tipo_contacto";
        $resul = mysqli_query($this->con, $sql);
        
        $data = array();
        while($row = mysqli_fetch_assoc($resul)) {
            $data[] = $row;
        }
    
        $this->cerrarBD();
        return $data;
    }
    public function obtenerDatosComprasPorRangoDePrecios() {
        $this->conexionBd();
        $sql = "SELECT 
                    CASE 
                        WHEN subtotal BETWEEN 1 AND 100 THEN '1-100'
                        WHEN subtotal BETWEEN 101 AND 500 THEN '101-500'
                        WHEN subtotal BETWEEN 501 AND 1000 THEN '501-1000'
                        WHEN subtotal BETWEEN 1001 AND 2000 THEN '1001-2000'
                        ELSE 'Más de 2000'
                    END AS rango_precio,
                    COUNT(*) AS total_compras
                FROM compra
                GROUP BY rango_precio";
        $resul = mysqli_query($this->con, $sql);
        
        $data = array();
        while($row = mysqli_fetch_assoc($resul)) {
            $data[] = $row;
        }
    
        $this->cerrarBD();
        return $data;
    }
    public function obtenerDatosPagosPorTipo() {
        $this->conexionBd();
        $sql = "SELECT tipo_pago, SUM(cantidad) AS total_pagado 
                FROM pago
                GROUP BY tipo_pago";
        $resul = mysqli_query($this->con, $sql);
        
        $data = array();
        while ($row = mysqli_fetch_assoc($resul)) {
            $data[] = $row;
        }
    
        $this->cerrarBD();
        return $data;
    } 


    

    
    
    
}
?>
