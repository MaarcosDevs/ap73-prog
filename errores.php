<?php
$usuario = "Marcos";
$password = "12345"; // Cambia esto para probar
try {

    echo "<h2>Procesando registro...</h2>";

    if (strlen($password) < 8) {
        throw new Exception("La contraseña debe tener al menos 8 caracteres.");
    }

    echo "Contraseña válida.<br>";
} catch (Exception $e) {

    echo "<h3 style='color:orange;'>Error en el registro:</h3>";
    echo $e->getMessage();
} finally {

    echo "<br><br>Fin del proceso.";
}
try {

    $fecha = new DateTime("Formato invalido");

} catch (Exception $e) {

    echo "<h3 style='color:red;'>Error en la fecha:</h3>";
    echo "Fecha válida - Y/M/D <br>";

} finally {

    echo "<br>Fin del proceso de validación de fecha.";
    
}
