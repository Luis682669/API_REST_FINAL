<?php
// index.php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/src/config.php';

use App\AuthService;
use App\Router\ProductosController;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? null;

// --- ENDPOINT PÚBLICO: LOGIN Y REGISTRO ---
if (($action === 'login' || $action === 'register') && $method === 'POST') {
    $auth = new AuthService();

    $input = json_decode(file_get_contents("php://input"), true);
    $username = $input['username'] ?? '';
    $password = $input['password'] ?? '';

    if ($action === 'login') {
        $result = $auth->login($username, $password);
        http_response_code($result['status'] === 'error' ? 401 : 200);
    } else {
        $result = $auth->register($username, $password);
        http_response_code($result['status'] === 'error' ? 400 : 201);
    }

    echo json_encode($result);
    exit;
}

// ... AQUÍ CONTINÚA EL RESTO DE TU CÓDIGO ACTUAL (Validación JWT y Switch) ...