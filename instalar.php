<?php
// instalar.php
require_once __DIR__ . '/src/config.php';

try {
    // 1. Conectarnos al motor de MySQL (SIN especificar la base de datos aún)
    $pdo = new PDO("mysql:host=" . DB_HOST . ";charset=" . DB_CHARSET, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 2. Crear la base de datos si no existe
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
    echo "✔️ Base de datos '" . DB_NAME . "' creada o verificada.<br>";

    // 3. Entrar a la base de datos
    $pdo->exec("USE `" . DB_NAME . "`;");

    // 4. Crear la tabla de Usuarios
    $pdo->exec("CREATE TABLE IF NOT EXISTS `usuarios` (
      `id` INT AUTO_INCREMENT PRIMARY KEY,
      `Usuario` VARCHAR(50) NOT NULL UNIQUE,
      `password` VARCHAR(255) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    echo "✔️ Tabla 'usuarios' creada.<br>";

    // 5. Crear la tabla de Productos
    $pdo->exec("CREATE TABLE IF NOT EXISTS `productos` (
      `id` INT AUTO_INCREMENT PRIMARY KEY,
      `codigo` VARCHAR(50) NOT NULL UNIQUE,
      `producto` VARCHAR(100) NOT NULL,
      `precio` DECIMAL(10,2) NOT NULL,
      `cantidad` INT NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    echo "✔️ Tabla 'productos' creada.<br>";

    // 6. Insertar el usuario administrador (admin / admin1234)
    $hash = '$2y$10$7R8B29yWb6wZgVp7K8X1e.GZ4YF5Fv2rUu3hVw5iXm6yZ7q8K9oOa';
    $pdo->exec("INSERT IGNORE INTO `usuarios` (`Usuario`, `password`) VALUES ('admin', '$hash');");
    echo "✔️ Usuario 'admin' sembrado con éxito.<br><br>";

    echo "<h2 style='color: green;'>✅ ¡INSTALACIÓN COMPLETA!</h2>";
    echo "<p>Ya puedes cerrar esta página, ir a tu <a href='login.html'>login.html</a> y generar tu token.</p>";

} catch (PDOException $e) {
    echo "<h2 style='color: red;'>❌ Falla de Conexión a WAMP/MySQL</h2>";
    echo "<p>Revisa tu archivo <b>src/config.php</b>. MySQL rechazó la entrada.</p>";
    echo "<p><b>Error técnico:</b> " . $e->getMessage() . "</p>";
}