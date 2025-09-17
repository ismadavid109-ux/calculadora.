<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $operacion = $_POST['operacion'];
    $resultado = "";

    switch ($operacion) {
        case 'suma':
            $resultado = $num1 + $num2;
            break;
        case 'resta':
            $resultado = $num1 - $num2;
            break;
        case 'multiplicacion':
            $resultado = $num1 * $num2;
            break;
        case 'division':
            $resultado = ($num2 != 0) ? $num1 / $num2 : "Error: División entre cero";
            break;
        default:
            $resultado = "Operación no válida";
    }

    // Guardamos en sesión y redirigimos
    session_start();
    $_SESSION['resultado'] = $resultado;
    header("Location: index.php");
    exit();
}
?>
