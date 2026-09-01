<?php
require __DIR__ . '/conexion.php';

// Permitir CORS básico para desarrollo local
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // Lista o detalles
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id > 0) {
        $stmt = $pdo->prepare('SELECT * FROM clientes WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        echo json_encode($row ?: null);
        exit;
    }
    $stmt = $pdo->query('SELECT * FROM clientes ORDER BY creado_at DESC');
    $clientes = $stmt->fetchAll();
    echo json_encode($clientes);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) $data = $_POST;

if ($method === 'POST') {
    $nombre = trim($data['nombre'] ?? '');
    $empresa = trim($data['empresa'] ?? null);
    $correo = trim($data['correo'] ?? '');
    $telefono = trim($data['telefono'] ?? null);
    $estado = in_array($data['estado'] ?? 'activo', ['activo','inactivo']) ? $data['estado'] : 'activo';

    if ($nombre === '' || $correo === '') {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Nombre y correo son obligatorios.']);
        exit;
    }

    $stmt = $pdo->prepare('INSERT INTO clientes (nombre, empresa, correo, telefono, estado) VALUES (:nombre, :empresa, :correo, :telefono, :estado)');
    $stmt->execute([':nombre'=>$nombre,':empresa'=>$empresa,':correo'=>$correo,':telefono'=>$telefono,':estado'=>$estado]);
    echo json_encode(['success'=>true,'id'=>$pdo->lastInsertId()]);
    exit;
}

if ($method === 'PUT') {
    $id = (int)($data['id'] ?? 0);
    if ($id <= 0) { http_response_code(400); echo json_encode(['success'=>false]); exit; }
    $stmt = $pdo->prepare('UPDATE clientes SET nombre=:nombre, empresa=:empresa, correo=:correo, telefono=:telefono, estado=:estado WHERE id=:id');
    $stmt->execute([':nombre'=>$data['nombre'],':empresa'=>$data['empresa'],':correo'=>$data['correo'],':telefono'=>$data['telefono'],':estado'=>$data['estado'],':id'=>$id]);
    echo json_encode(['success'=>true]);
    exit;
}

if ($method === 'DELETE') {
    parse_str(file_get_contents('php://input'), $del);
    $id = (int)($del['id'] ?? 0);
    if ($id <= 0) { http_response_code(400); echo json_encode(['success'=>false]); exit; }
    $stmt = $pdo->prepare('DELETE FROM clientes WHERE id = :id');
    $stmt->execute([':id'=>$id]);
    echo json_encode(['success'=>true]);
    exit;
}

http_response_code(405);
echo json_encode(['success'=>false,'message'=>'Método no permitido']);
