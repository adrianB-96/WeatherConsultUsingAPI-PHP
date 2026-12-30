<?php
session_start();
$mensaje_error = "";
$mensaje = "";
$zonaHoraria = isset($_SESSION['zonaHoraria']) ? $_SESSION['zonaHoraria'] : "";
$temperatura = isset($_SESSION['temperatura']) ? $_SESSION['temperatura'] : "";
$hora = isset($_SESSION["hora"]) ? $_SESSION["hora"] : "";
$lat = isset($_SESSION['lat']) ? $_SESSION['lat'] : "";
$lon = isset($_SESSION['lon']) ? $_SESSION['lon'] : "";
$imagenGif = "";
$icono = "";

if (isset($_SESSION["error"])) {
    $mensaje_error = "<p class='error'>" . $_SESSION["error"] . "</p>";
    unset($_SESSION['error']);
} else {
    if (empty($temperatura)) {
        $imagenGif = "./img/default.png";
        $icono = "./img/default.png";
    } else {
        if ((int)$temperatura >= 20) {
            $imagenGif = "./img/Gif-soleado.gif";
            $icono = "./img/soleado.png";
        } elseif ((int)$temperatura >= 10) {
            $imagenGif = "./img/Gif-nublado.gif";
            $icono = "./img/nublado.png";
        } elseif ((int)$temperatura >= 0) {
            $imagenGif = "./img/Gif-lluvia.gif";
            $icono = "./img/frio.png";
        } elseif ((int)$temperatura < 0) {
            $imagenGif = "./img/Gif-nevar.gif";
            $icono = "./img/nevado.png";
        }
    }
    $mensaje = "<p class='result-label'>Última actualización: " . $hora . "</p>
    <p class='result-label'>Zona horaria: " . $zonaHoraria . "</p>
    <p class='result-temp'>" . $temperatura . "°C <img src='" . $icono . "' width='40' height='40'></p>
    <img src='" . $imagenGif . "' class='gif'>";
    unset($_SESSION['zonaHoraria']);
    unset($_SESSION['temperatura']);
    unset($_SESSION['hora']);
    unset($_SESSION['lat']);
    unset($_SESSION['lon']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Tiempo</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>

    <div class="title-block">
        <h1>El <span class="accent">Tiempo</span></h1>
        <p class="subtitle">Consulta en tiempo real</p>
    </div>

    <div class="container">

        <form action="coordCiudad.php" method="POST">
            <label for="ciudad">Ciudad</label>
            <input type="text" name="ciudad" id="ciudad" placeholder="Ej: Madrid, Ej: estados-unidos">
            <input type="submit" value="Obtener coordenadas" name="consultarCoord">
        </form>

        <form action="clima.php" method="POST">
            <div class="row">
                <div>
                    <label for="lat">Latitud</label>
                    <input type="text" name="lat" id="lat" readonly value="<?= $lat ?>">
                </div>
                <div>
                    <label for="lon">Longitud</label>
                    <input type="text" name="lon" id="lon" readonly value="<?= $lon ?>">
                </div>
            </div>
            <div class="btn-group">
                <button type="button" onclick="llenarCoords()">Mi localización</button>
                <input type="submit" value="Consultar">
            </div>
        </form>

        <div id="resultado">
            <?= $mensaje_error ?>
            <?= $mensaje ?>
        </div>

    </div>
    <script src="./js/script.js"></script>
</body>
</html>