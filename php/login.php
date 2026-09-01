<?php
require __DIR__ . '/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    $data = $_POST;
}

$email = strtolower(trim((string)($data['email'] ?? '')));
$password = (string)($data['password'] ?? '');

if ($email === '' || $password === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Email y contraseña son obligatorios.']);
    exit;
}

$stmt = $pdo->prepare('SELECT id, nombre, apellido, email, password_hash, rol, activo FROM usuarios WHERE email = :email LIMIT 1');
$stmt->execute([':email' => $email]);
$usuario = $stmt->fetch();

if (!$usuario || !password_verify($password, $usuario['password_hash'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Credenciales incorrectas.']);
    exit;
}

if ((int)$usuario['activo'] !== 1) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Este usuario está inactivo.']);
    exit;
}

unset($usuario['password_hash']);

echo json_encode([
    'success' => true,
    'message' => 'Inicio de sesión exitoso.',
    'usuario' => $usuario,
]);
