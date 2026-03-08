<?php
require_once '../modelos/Asistencia.php';

$asistencia = new Asistencia();
$alumno_id = isset($_POST["alumno_id"]) ? limpiarCadena($_POST["alumno_id"]) : "";

switch ($_GET["op"]) {
    case 'listar':
        $rspta = $asistencia->listar();
        //Vamos a declarar un array
        $data = array();
    
        $item = 0;
        while ($reg = $rspta->fetch_object()) {
            $data[] = array(
                "0" => $item, 
                "1" => $reg->codigo,
                "2" => $reg->alumno,
                "3" => $reg->fecha,
                "4" => $reg->hora,
                "5" => ($reg->tipo == 'Entrada') ? '<span class="label bg-green">' . $reg->tipo . '</span>' : '<span class="label bg-red">' . $reg->tipo . '</span>'
            );
            $item++;
        }
        
        $results = array(
            "sEcho" => 1, //Información para el datatables
            "iTotalRecords" => count($data), //enviamos el total registros al datatable
            "iTotalDisplayRecords" => count($data), //enviamos el total registros a visualizar
            "aaData" => $data
        );
        echo json_encode($results);
        break;
    
    case 'listar_asistencia':
        $fecha_inicio = $_REQUEST['fecha_inicio'];
        $fecha_fin = $_REQUEST['fecha_fin'];
        $alumno_id = $_REQUEST['alumno_id'];
        $rspta = $asistencia->listar_reportes($fecha_inicio, $fecha_fin, $alumno_id);
        $data = array();

        $item = 0;
        while ($reg = $rspta->fetch_object()) {
            $data[] = array(
                "0" => $item, 
                "1" => $reg->codigo,
                "2" => $reg->alumno,
                "3" => $reg->fecha,
                "4" => $reg->hora,
                "5" => ($reg->tipo == 'Entrada') ? '<span class="label bg-green">' . $reg->tipo . '</span>' : '<span class="label bg-red">' . $reg->tipo . '</span>'
            );
            $item++;
        }
        $results = array(
            "sEcho" => 1, //Información para el datatables
            "iTotalRecords" => count($data), //enviamos el total registros al datatable
            "iTotalDisplayRecords" => count($data), //enviamos el total registros a visualizar
            "aaData" => $data
        );
        echo json_encode($results);
        break;

}