<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST['user'] ?? '');
    $password = trim($_POST['pass'] ?? '');

    if (empty($usuario) || empty($password)) {
        header("Location: index.php?error=campos_vacios");
        exit();
    }

    try {
        // Cada persona se conecta a la base en Railway con su propio usuario
        $host = "shortline.proxy.rlwy.net";
        $puerto = "25335";
        $base_de_datos = "railway";

        $conexion = new PDO(
            "mysql:host=$host;port=$puerto;dbname=$base_de_datos;charset=utf8mb4",
            $usuario,
            $password,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        session_regenerate_id(true);
        $_SESSION['usuario'] = $usuario;
        $_SESSION['password'] = $password;

        header("Location: panel.php");
        exit();

    } catch (PDOException $e) {
        // 1045 = usuario o contraseña incorrectos
        if ($e->getCode() == 1045) {
            header("Location: index.php?error=credenciales_incorrectas");
            exit();
        }
        // Cualquier otro problema (driver, puerto, base inexistente, permisos): mostrar el motivo real
        http_response_code(500);
        echo "<!DOCTYPE html><meta charset='utf-8'><body style='font-family:sans-serif;max-width:640px;margin:60px auto;padding:0 20px'>";
        echo "<h2>No se pudo conectar a MariaDB</h2>";
        echo "<p><strong>Motivo:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
        echo "<p><a href='index.php'>Volver al inicio</a></p></body>";
        exit();
    }
}
?>
