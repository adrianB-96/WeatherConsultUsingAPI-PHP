<?php
session_start();
$zonaHoraria = "";
$temperatura = "";
$hora = "";
if (isset($_POST["lat"]) && isset($_POST["lon"])) {
    $baseURL = "https://api.open-meteo.com/v1/forecast?latitude=" . $_POST["lat"] . "&longitude=" . $_POST["lon"] . "&current=temperature_2m&timezone=auto";
    // Inicialización del recurso
    $ch = curl_init($baseURL);
    // Configuración de curl para que curl_exec retorne un string
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    // Ejecuto curl: Envío Request HTTP. La @ inhibe los warnings o notice de php
    $resultado = @curl_exec($ch);
    // Si curl se ejecutó sin error, retorna 0, sino un código de error.
    if (curl_errno($ch) === 0) {
        // Obtengo el status HTTP de la cabecera del response
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if ($http_code === 200) {
            $json = json_decode($resultado, true);
            if (empty($json)) {
                $mensaje = "Coordenadas no encontradas";
            } else {
                $zonaHoraria = $json["timezone"];
                $temperatura = $json["current"]["temperature_2m"];
                $hora = $json["current"]["time"];
                $_SESSION["zonaHoraria"] = $zonaHoraria;
                $_SESSION["temperatura"] = $temperatura;
                $_SESSION["hora"] = $hora;
            }
        } else { // Si no es 200, obtengo el status HTTP
            $_SESSION["error"] = "Error http en la solicitud de la API: " . $http_code . "<br><strong>REVISA POR FAVOR QUE LAS COORDENADAS ESTEN ESCRITAS</strong>";
        }
    } else { // Si algo falla, muestro el error curl
        $_SESSION["error"] = "Se produce el error curl en la solicitud de la API: " . curl_error($ch) . "<br><strong>REVISA POR FAVOR QUE LAS COORDENADAS ESTEN ESCRITAS</strong>";
    }
    header('Location: climaWeb.php');
    return;
} else {
    header('Location: climaWeb.php');
    return;
}
