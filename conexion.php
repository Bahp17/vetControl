<?php
// Datos de configuración de tu servidor MariaDB
$host = "shortline.proxy.rlwy.net";
$puerto = "25335";
$usuario = "root";       // Cambia esto si configuraste un usuario diferente en tu MariaDB
$password = "IwTAXlwzOkdYrcomCHxTotBhynXjfOwA";          // Pon tu contraseña de MariaDB si la configuraste (por defecto suele ir vacía en local)
$base_de_datos = "railway"; // El nombre de la base de datos que ya tienes en tu sistema

try {
    // Creamos la conexión utilizando PDO (la forma moderna y segura en PHP)
    $conexion = new PDO("mysql:host=$host;port=$puerto;dbname=$base_de_datos;charset=utf8mb4", $usuario, $password);
    
    // Configuramos los errores para que nos avise si algo falla
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Comentario opcional para verificar éxito (puedes borrarlo después)
    // echo "¡Conexión exitosa a la base de datos!";

} catch (PDOException $e) {
    // Si hay un error en la conexión, se detiene el sistema y muestra el mensaje
    die("El error de conexión fue: " . $e->getMessage());
}
?>