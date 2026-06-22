<?php
// reset.php
require_once __DIR__ . '/src/config.php';

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // 1. Generamos el hash en vivo para que sea 100% compatible con tu entorno WAMP
    $hashPerfecto = password_hash('admin1234', PASSWORD_BCRYPT);
    
    // 2. Borramos sin piedad cualquier rastro del admin viejo o corrupto
    $pdo->exec("DELETE FROM usuarios WHERE Usuario = 'admin'");
    
    // 3. Insertamos el nuevo usuario con el hash perfecto
    $pdo->exec("INSERT INTO usuarios (Usuario, password) VALUES ('admin', '$hashPerfecto')");
    
    echo "<h2 style='color:green;'>✅ Credenciales reseteadas con éxito.</h2>";
    echo "<p>El usuario <b>admin</b> ahora tiene la contraseña garantizada: <b>admin1234</b></p>";
    
} catch(Exception $e) {
    echo "<h2 style='color:red;'>Error de conexión:</h2> " . $e->getMessage();
}