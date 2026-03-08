var tabla;

//Función que se ejecuta al inicio
function init() {
    mostrarform(false); //Ocultamos el formulario
    listar(); 

    $("#formulario").on("submit", function (e) { 
        guardaryeditar(e);
    })
}

    function limpiar() { 
        $("#alumno_id").val("");
        $("#nombre").val("");
        $("#apellidos").val("");
        $("#documento_numero").val("");
        $("#telefono").val("");
        $("#codigo").val("");
    }

//función mostrar formulario
function mostrarform(flag) {
    limpiar();
    if (flag) {
        $("#listadoregistros").hide();
        $("#formularioregistros").show();
        $("#btnGuardar").prop("disabled", false);
        $("#btnAgregar").hide();
    } else {
        $("#listadoregistros").show();
        $("#formularioregistros").hide();
        $("#btnAgregar").show();
    }
}

//Función cancelarform
function cancelarform() {
    limpiar();
    mostrarform(false);
}

//Función Listar
function listar() {
    tabla = $('#tbllistado').dataTable({
        "aProcessing": true, //Activamos el procesamiento del datatables
        "aServerSide": true, //Paginación y filtrado realizados por el servidor
        dom: 'Bfrtip', //Definimos los elementos del control de tabla
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdf'
        ],
        "ajax": 
        {
            url: '../controlador/Alumno.php?op=listar',
            type: "get",
            dataType: "json",
            error: function(e) {
                console.log(e.responseText);
            }
        },
        "bDestroy": true,
        "iDisplayLength": 10, //Paginación
        "order": [[0, "desc"]] //Ordenar (columna,orden)
    }).DataTable();
}

//Función para guardar o editar
function guardaryeditar(e) {
    e.preventDefault(); //No se activará la acción predeterminada del evento
    $("#btnGuardar").prop("disabled", true);
    var formData = new FormData($("#formulario")[0]);

    $.ajax({
        url: "../controlador/Alumno.php?op=guardaryeditar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,

        success: function(datos) {
            bootbox.alert(datos);
            mostrarform(false);
            tabla.ajax.reload();
        }
    });

    limpiar();
}

function mostrar(alumno_id) {
    $.post("../controlador/Alumno.php?op=mostrar", { alumno_id: alumno_id }, 
        function(data, status) {
            data = JSON.parse(data);
            mostrarform(true);

            $("#nombre").val(data.nombre);
            $("#apellidos").val(data.apellidos);
            $("#documento_numero").val(data.documento_numero);
            $("#telefono").val(data.telefono);
            $("#codigo").val(data.codigo);
            $("#alumno_id").val(data.id);
        })
}

init();