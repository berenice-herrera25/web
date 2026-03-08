<?php
require_once '../modelos/Alumno.php';
$alumno = new Alumno();


$alumno_id = isset($_POST["alumno_id"]) ? limpiarCadena($_POST["alumno_id"]) : "";
$nombre = isset($_POST["nombre"]) ? limpiarCadena($_POST["nombre"]) : "";
$apellidos = isset($_POST["apellidos"]) ? limpiarCadena($_POST["apellidos"]) : "";
$documento_numero = isset($_POST["documento_numero"]) ? limpiarCadena($_POST["documento_numero"]) : "";
$telefono = isset($_POST["telefono"]) ? limpiarCadena($_POST["telefono"]) : "";
$codigo = isset($_POST["codigo"]) ? limpiarCadena($_POST["codigo"]) : "";

switch ($_GET["op"]) {
    case 'guardaryeditar':
        if (empty($alumno_id)) {
            $rspta = $alumno->insertar($nombre, $apellidos, $documento_numero, $telefono, $codigo);
            echo $rspta ? "Alumno registrado" : "No se pudieron registrar todos los datos del alumno";
        } else {
            $rspta = $alumno->editar($alumno_id, $nombre, $apellidos, $documento_numero, $telefono, $codigo);
            echo $rspta ? "Alumno actualizado" : "Alumno no se pudo actualizar";
        }
        break;

    case 'mostrar':
        $rspta = $alumno->mostrar($alumno_id);
        //Codificar el resultado utilizando json
        echo json_encode($rspta);
        break;
    
    case 'listar':
        $rspta = $alumno->listar();
        //Vamos a declarar un array
        $data = array();
    
        while ($reg = $rspta->fetch_object()) {
            $data[] = array(
                "0" => '<button class="btn btn-warning" onclick="mostrar(' . $reg->id . ')"><i class="fa fa-pencil"></i></button>',
                "1" => $reg->nombre,
                "2" => $reg->apellidos,
                "3" => $reg->documento_numero,
                "4" => $reg->telefono,
                "5" => $reg->codigo
            );
        }
        
        $results = array(
            "sEcho" => 1, //Información para el datatables
            "iTotalRecords" => count($data), //enviamos el total registros al datatable
            "iTotalDisplayRecords" => count($data), //enviamos el total registros a visualizar
            "aaData" => $data
        );
        echo json_encode($results);
        break;
    
    case 'select_alumno':
        $rspta = $alumno->select();

        while ($reg = $rspta->fetch_object()) {
            echo '<option value=' . $reg->alumno_id . '>' . $reg->nombre . ' ' . $reg->apellidos . '</option>';
        }
        break;

}
