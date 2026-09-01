<?php
require __DIR__ . '/conexion.php';
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $cliente_id = isset($_GET['cliente_id']) ? (int)$_GET['cliente_id'] : 0;
    if ($cliente_id <= 0) { echo json_encode([]); exit; }
    $stmt = $pdo->prepare('SELECT * FROM interacciones WHERE cliente_id = :cid ORDER BY creado_en DESC');
    $stmt->execute([':cid'=>$cliente_id]);
    $rows = $stmt->fetchAll();
    echo json_encode($rows);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) $data = $_POST;

if ($method === 'POST') {
    $cliente_id = (int)($data['cliente_id'] ?? 0);
    $tipo = trim($data['tipo'] ?? 'nota');
    $nota = trim($data['nota'] ?? '');
    $creado_por = trim($data['creado_por'] ?? '');
    if ($cliente_id <= 0 || $nota === '') { http_response_code(400); echo json_encode(['success'=>false]); exit; }
    $stmt = $pdo->prepare('INSERT INTO interacciones (cliente_id, tipo, nota, creado_por) VALUES (:cid, :tipo, :nota, :creado_por)');
    $stmt->execute([':cid'=>$cliente_id,':tipo'=>$tipo,':nota'=>$nota,':creado_por'=>$creado_por]);
    echo json_encode(['success'=>true,'id'=>$pdo->lastInsertId()]);
    exit;
}

http_response_code(405);
echo json_encode(['success'=>false]);
