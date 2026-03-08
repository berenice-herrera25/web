var scanner = new Instascan.Scanner({
    continuous: true,
    video: document.getElementById('preview'),
    mirror: false,
    captureImage: false,
    backgroundScan: false,
    refractoryPeriod: 5000,
    scanPeriod: 5
});

scanner.addlistener('scan', function(content){

    $.post("../controlador/Asistencia.php?op=registrar", {codigo: content}, function(data) {
        Swal.fire({
            title: "Asistencia",
            text: data,
            icon: "success"
        });

    });
});

function iniciarCamara(){
    Instascan.Camera.getCameras().then(function(cameras){
        if (cameras.length > 0) {
            scanner.start(cameras[cameras.length - 1]);
        } else {
            alert('No se encontró una cámara disponible');
            console.error('No se encontró una cámara disponible');
        }
    }).catch(function(e){
    console.error(e);
    });
}

function apagaCamara() {
    scanner.stop();
}


 