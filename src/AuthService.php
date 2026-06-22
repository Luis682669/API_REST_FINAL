<?php
namespace App;

use Firebase\JWT\JWT;
use PDO;
use PDOException;

class AuthService implements AuthInterface
{
    private $pdo;

    public function __construct()
    {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        try {
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Error de base de datos"]);
            exit;
        }
    }

    public function login($username, $password)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE Usuario = :username LIMIT 1");
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $payload = [
                'iss' => 'http://localhost',
                'aud' => 'http://localhost',
                'iat' => time(),
                'exp' => time() + 3600, 
                'data' => ['id' => $user['id'], 'username' => $user['Usuario']]
            ];

            return [
                'status' => 'success',
                'token' => JWT::encode($payload, JWT_SECRET_KEY, 'HS256')
            ];
        }

        return ['status' => 'error', 'message' => 'Usuario o contraseña incorrectos.'];
    }

    public function register($username, $password)
    {
        if (empty($username) || empty($password)) {
            return ['status' => 'error', 'message' => 'Todos los campos son obligatorios.'];
        }

        // Verificar si el usuario ya existe
        $stmt = $this->pdo->prepare("SELECT id FROM usuarios WHERE Usuario = :username LIMIT 1");
        $stmt->execute(['username' => $username]);
        if ($stmt->fetch()) {
            return ['status' => 'error', 'message' => 'El usuario ya está registrado.'];
        }

        // Insertar nuevo usuario con contraseña encriptada
        try {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $this->pdo->prepare("INSERT INTO usuarios (Usuario, password) VALUES (:username, :password)");
            $stmt->execute(['username' => $username, 'password' => $hash]);

            return ['status' => 'success', 'message' => 'Usuario creado exitosamente. Ya puedes iniciar sesión.'];
        } catch (PDOException $e) {
            return ['status' => 'error', 'message' => 'No se pudo crear el usuario.'];
        }
    }
}