var tabla;

//Función que se ejecuta al inicio
function init(){
    listar();

    

    $.post("../controlador/Alumno.php?op=select_alumno", function(r){
        $("#alumno_id").html(r);
        $('#alumno_id').selectpicker('refresh');
    }); 
}

function listar(){
    var fecha_inicio = $('#fecha_inicio').val();
    var fecha_fin = $('#fecha_fin').val();
    var alumno_id = $('#alumno_id').val();

    tabla = $('#tbllistado').dataTable({
        "aProcessing": true, //Activamos el procesamiento del datatables
        "aServerSide": true, //Paginación y filtrado realizados por el servidor
        dom: 'Bfrtip', //Definimos los elementos del control de tabla
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdfHtml5'
        ],
        "ajax":
        {
            url: '../controlador/Asistencia.php?op=listar_asistencia',
            data: {fecha_inicio: fecha_inicio, fecha_fin: fecha_fin, alumno_id: alumno_id },
            type : "get",
            dataType : "json",
            error: function(e){
                console.log(e.responseText);
            }
        },
        "bDestroy": true,
        "iDisplayLength": 10, //Paginación
        "order": [[ 0, "desc" ]] //Ordenar (columna,orden)
    }).DataTable();
}

init();