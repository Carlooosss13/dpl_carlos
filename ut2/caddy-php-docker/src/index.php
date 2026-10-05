<?php
echo "<h1>Despliegue con Caddy y PHP-FPM en Docker</h1>";
echo "<p>Host que ejecuta PHP: <strong>" . gethostname() . "</strong></p>";
echo "<p>Versión de PHP: <strong>" . phpversion() . "</strong></p>";
echo "<hr>";
phpinfo();
?>
