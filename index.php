<?php
// Iniciar sesión
session_start();

// Inicializamos $resultado vacío para evitar warnings
$resultado = "";

// Si hay un resultado guardado en sesión, lo mostramos
if (isset($_SESSION['resultado'])) {
    $resultado = $_SESSION['resultado'];
    unset($_SESSION['resultado']); // limpiamos para que no se repita al refrescar
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Calculadora</title>
  <link rel="stylesheet" href="css/estilos.css">
  <script src="js/script.js" defer></script>
</head>
<body class="fondo">
  <div class="wrapper">
    <h1 class="titulo">Calculadora</h1>
    <div class="calculator">
      <!-- Pantalla -->
      <div id="display" class="output">
        <?php if ($resultado !== ""): ?>
          <!-- Resultado con pulso infinito -->
          <span class="result pulse-infinite"><?php echo $resultado; ?></span>
        <?php else: ?>
          <span class="result"></span>
        <?php endif; ?>
      </div>

      <!-- Formulario que envía a calculos.php -->
      <form action="calculos.php" method="post">
        <input type="hidden" id="hiddenDisplay" name="num1">
        <input type="hidden" name="num2" id="num2">
        <input type="hidden" name="operacion" id="operacion">

        <div class="buttons">
          <!-- Números y operaciones -->
          <button type="button" onclick="addChar('1')">1</button>
          <button type="button" onclick="addChar('2')">2</button>
          <button type="button" onclick="addChar('3')">3</button>
          <button type="button" onclick="setOperacion('suma')">+</button>

          <button type="button" onclick="addChar('4')">4</button>
          <button type="button" onclick="addChar('5')">5</button>
          <button type="button" onclick="addChar('6')">6</button>
          <button type="button" onclick="setOperacion('resta')">-</button>

          <button type="button" onclick="addChar('7')">7</button>
          <button type="button" onclick="addChar('8')">8</button>
          <button type="button" onclick="addChar('9')">9</button>
          <button type="button" onclick="setOperacion('multiplicacion')">×</button>

          <button type="button" onclick="clearDisplay()" class="bg-red">C</button>
          <button type="button" onclick="addChar('0')">0</button>
          <button type="submit" class="bg-green">=</button>
          <button type="button" onclick="setOperacion('division')">÷</button>

          <!-- Botón Volver, aparece solo si hay resultado -->
          <?php if ($resultado !== ""): ?>
            <button type="submit" formaction="index.php" class="bg-red volver-btn">Volver</button>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
