<?php
// Captura de datos del formulario de la calculadora
$num1 = isset($_POST['num1']) ? floatval($_POST['num1']) : 0;
$num2 = isset($_POST['num2']) ? floatval($_POST['num2']) : 0;
$operacion = $_POST['operacion'] ?? 'suma';
$resultado = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
            $resultado = ($num2 != 0) ? ($num1 / $num2) : 'Error: División por cero';
            break;
    }
}

// Detecta si se ejecuta en Docker según la variable del Dockerfile, o por defecto en nativo
$titulo = getenv('ENTORNO_DOCKER') ? 'Calculadora en entorno nativo' : 'Calculadora en entorno dockerizado';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1><?php echo $titulo; ?></h1>
        
        <div class="imagen-container">
            <img src="calculadora.png" alt="Imagen Calculadora" class="calc-img">
        </div>

        <form method="POST" action="">
            <div class="form-group">
                <label for="num1">Número 1:</label>
                <input type="number" step="any" id="num1" name="num1" value="<?php echo htmlspecialchars($num1); ?>" required>
            </div>

            <div class="form-group">
                <label for="operacion">Operación:</label>
                <select name="operacion" id="operacion">
                    <option value="suma" <?php if ($operacion === 'suma') echo 'selected'; ?>>Suma (+)</option>
                    <option value="resta" <?php if ($operacion === 'resta') echo 'selected'; ?>>Resta (-)</option>
                    <option value="multiplicacion" <?php if ($operacion === 'multiplicacion') echo 'selected'; ?>>Multiplicación (*)</option>
                    <option value="division" <?php if ($operacion === 'division') echo 'selected'; ?>>División (/)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="num2">Número 2:</label>
                <input type="number" step="any" id="num2" name="num2" value="<?php echo htmlspecialchars($num2); ?>" required>
            </div>

            <button type="submit">Calcular</button>
        </form>

        <?php if ($resultado !== ''): ?>
            <div class="resultado">
                <h2>Resultado: <?php echo htmlspecialchars($resultado); ?></h2>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>

