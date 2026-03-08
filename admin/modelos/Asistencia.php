<?php
require "../config/conexion.php";

class Asistencia
{
    public function __construct(){
    }

    public function listar()
    {
        $sql = "SELECT a.*, CONCAT(e.nombre, ' ', e.apellidos) AS alumno, e.codigo 
        FROM asistencias a 
        INNER JOIN alumnos e ON a.alumno_id = e.id 
        ORDER BY a.id DESC";
        return ejecutarConsulta($sql);
    }

    public function listar_reportes($fecha_inicio, $fecha_fin, $alumno_id)
    {
        $sql = "SELECT a.*, CONCAT(e.nombre, ' ', e.apellidos) AS alumno, e.codigo 
                FROM asistencias a 
                INNER JOIN alumnos e ON a.alumno_id = e.id 
                WHERE DATE(a.fecha) BETWEEN '$fecha_inicio' AND '$fecha_fin' AND a.alumno_id='$alumno_id'";
        return ejecutarConsulta($sql);
    }
}