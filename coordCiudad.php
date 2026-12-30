<?php
session_start();
if (isset($_POST["ciudad"]) && isset($_POST["consultarCoord"])) {
    $baseURL = "https://geocoding-api.open-meteo.com/v1/search?name=" . $_POST["ciudad"] . "&count=1&language=es";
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
            if (empty($json) || empty($json["results"][0])) {
                $_SESSION["error"] = "Ciudad no encontrada.<br><strong>REVISA POR FAVOR EL NOMBRE INTRODUCIDO(Si el nombre de la ciudad contiene espacios sustituyelos por un guion y no utilices signos/simbolos/tildes, ej: Nueva-York ej:Gijon)</strong>";
            } else {
                $_SESSION["lat"] = $json["results"][0]["latitude"];
                $_SESSION["lon"] = $json["results"][0]["longitude"];
            }
        } else { // Si no es 200, obtengo el status HTTP
            $_SESSION["error"] = "Error http en la solicitud de la API: " . $http_code . "<br><strong>REVISA POR FAVOR EL NOMBRE INTRODUCIDO(Si el nombre de la ciudad contiene espacios sustituyelos por un guion y no utilices signos/simbolos/tildes, ej: Nueva-York ej:Gijon)</strong>";
        }
    } else { // Si algo falla, muestro el error curl
        $_SESSION["error"] = "Se produce el error curl en la solicitud de la API: " . curl_error($ch) . "<br><strong>REVISA POR FAVOR EL NOMBRE INTRODUCIDO(Si el nombre de la ciudad contiene espacios sustituyelos por un guion y no utilices signos/simbolos/tildes, ej: Nueva-York ej:Gijon)</strong>";
    }
    header('Location: climaWeb.php');
    return;
} else {
    header('Location: climaWeb.php');
    return;
}
