<?php
require "../config/conexion.php";
class Alumno
{
    public function __construct()
    {
    }

    public function insertar($nombre, $apellidos, $documento_numero, $telefono, $codigo)
    {
        $sql = "INSERT INTO alumnos (nombre, apellidos, documento_numero, telefono, codigo) VALUES ('$nombre', '$apellidos', '$documento_numero', '$telefono', '$codigo')";
        return ejecutarConsulta($sql);
    }

    public function editar($alumno_id, $nombre, $apellidos, $documento_numero, $telefono, $codigo)
    {
        $sql = "UPDATE alumnos SET nombre='$nombre', apellidos='$apellidos', documento_numero='$documento_numero', telefono='$telefono', codigo='$codigo' WHERE alumno_id='$alumno_id'";
        return ejecutarConsulta($sql);
    }

    public function mostrar($alumno_id)
    {
        $sql = "SELECT * FROM alumnos WHERE alumno_id='$alumno_id'";
        return ejecutarConsultaSimpleFila($sql);
    }

    public function listar()
    {
        $sql = "SELECT * FROM alumnos";
        return ejecutarConsulta($sql);
    }

    public function select()
    {
        $sql = "SELECT * FROM alumnos";
        return ejecutarConsulta($sql);
    }
}