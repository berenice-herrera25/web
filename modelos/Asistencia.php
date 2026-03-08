<?php

require "../admin/config/conexion.php";
class Asistencia
{
  public function __construct()
  {

  }

  public function verificarcodigo_persona($codigo_persona)
  {
    $sql = "SELECT * FROM alumno WHERE codigo= '$codigo_persona'";
    return ejecutarConsultaSimpleFila($sql);
  }

  //Implementamos un método para eliminar categorías
  public function buscar_asistencia($codigo_persona, $fecha)
  {
    $sql = "SELECT a.*,e.codigo FROM asistencias a INNER JOIN alumnos e ON a.alumno_id=e.id
    WHERE e.codigo = '$codigo_persona'
    AND a.fecha = '$fecha'
    ORDER BY a.id DESC
    LIMIT 1";
    return ejecutarConsultaSimpleFila($sql);
  }

public function registrar_asistencia($alumno_id, $hora,$fecha,$tipo)
{
    $sql = "INSERT INTO asistencia (idalumno, hora, fecha, tipo) VALUES ('$alumno_id', '$hora', '$fecha', '$tipo')";
    return ejecutarConsulta($sql);
  }

}