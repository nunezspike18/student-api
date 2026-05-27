<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/api/students.php';

// ── Headers ──────────────────────────────────────────────────────────────────
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// ── Router ───────────────────────────────────────────────────────────────────
$method = $_SERVER['REQUEST_METHOD'];
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri    = rtrim($uri, '/');

// Extract optional ID from  /api/students/{id}
preg_match('#/students(?:/(\d+))?$#', $uri, $matches);
$id = isset($matches[1]) ? (int) $matches[1] : null;

if (!preg_match('#/students#', $uri)) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Endpoint not found']);
    exit;
}

$db         = Database::getInstance()->getConnection();
$controller = new StudentsController($db);

switch ($method) {
    case 'GET':
        $id ? $controller->getOne($id) : $controller->getAll();
        break;
    case 'POST':
        $controller->create();
        break;
    case 'PUT':
        $id ? $controller->update($id) : respond(400, 'Student ID is required for update');
        break;
    case 'DELETE':
        $id ? $controller->delete($id) : respond(400, 'Student ID is required for delete');
        break;
    default:
        respond(405, 'Method not allowed');
}

// ── Helper ───────────────────────────────────────────────────────────────────
function respond(int $code, string $message, array $data = []): void {
    http_response_code($code);
    $body = ['success' => $code < 400, 'message' => $message];
    if ($data) $body['data'] = $data;
    echo json_encode($body, JSON_PRETTY_PRINT);
    exit;
}
