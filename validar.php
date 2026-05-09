<?php
session_start();
header('Content-Type: application/json');

if (isset($_POST['tablero'])) {
    // 1. Recibir tablero y pasarlo a Base64
    $tablero_raw = stripslashes($_POST['tablero']);
    $tablero_b64 = base64_encode($tablero_raw);

    // 2. Ejecutar Python (Asegúrate de que 'python' funcione en tu terminal)
    $comando = "python tictactoe.py " . $tablero_b64 . " 2>&1";
    $salida = shell_exec($comando);

    if ($salida) {
        // Extraer solo el JSON (por si hay basura en el output)
        preg_match('/\{.*\}/', $salida, $matches);
        if (isset($matches[0])) {
            echo $matches[0];
        } else {
            echo json_encode(["error" => "Python no envió JSON", "debug" => $salida]);
        }
    } else {
        echo json_encode(["error" => "No hubo respuesta del servidor Python"]);
    }
    exit;
}