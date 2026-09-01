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

$nombre = trim((string)($data['nombre'] ?? ''));
$apellido = trim((string)($data['apellido'] ?? ''));
$email = strtolower(trim((string)($data['email'] ?? '')));
$password = (string)($data['password'] ?? '');
$telefono = trim((string)($data['telefono'] ?? ''));
$rol = isset($data['rol']) ? strtolower((string)$data['rol']) : 'cliente';

if ($nombre === '' || $apellido === '' || $email === '' || $password === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Nombre, apellido, email y contraseña son obligatorios.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'El correo electrónico no es válido.']);
    exit;
}

if (strlen($password) < 8) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'La contraseña debe tener al menos 8 caracteres.']);
    exit;
}

if (!in_array($rol, ['admin', 'cliente'], true)) {
    $rol = 'cliente';
}

$stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = :email LIMIT 1');
$stmt->execute([':email' => $email]);

if ($stmt->fetch()) {
    http_response_code(409);
    echo json_encode(['success' => false, 'message' => 'El correo ya está registrado.']);
    exit;
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    'INSERT INTO usuarios (nombre, apellido, email, password_hash, telefono, rol) VALUES (:nombre, :apellido, :email, :password_hash, :telefono, :rol)'
);

$stmt->execute([
    ':nombre' => $nombre,
    ':apellido' => $apellido,
    ':email' => $email,
    ':password_hash' => $passwordHash,
    ':telefono' => $telefono,
    ':rol' => $rol,
]);

echo json_encode([
    'success' => true,
    'message' => 'Usuario registrado correctamente.',
    'usuario_id' => $pdo->lastInsertId(),
    'rol' => $rol,
]);
