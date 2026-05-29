<?php
require_once 'config.php';
require_once __DIR__ . '/../includes/auth_class.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['email'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Acesso negado.']);
    exit;
}

header('Content-Type: application/json');

if (!isset($_FILES['csvFile']) || $_FILES['csvFile']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false]);
    exit;
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mimeType = $finfo->file($_FILES['csvFile']['tmp_name']);
if (!in_array($mimeType, ['text/plain', 'text/csv', 'application/csv', 'application/vnd.ms-excel'], true)) {
    echo json_encode(['success' => false, 'error' => 'Tipo de arquivo inválido.']);
    exit;
}

$maxSize = 5 * 1024 * 1024;
if ($_FILES['csvFile']['size'] > $maxSize) {
    echo json_encode(['success' => false, 'error' => 'Arquivo muito grande (máximo 5MB).']);
    exit;
}

$fileTmp = $_FILES['csvFile']['tmp_name'];
$handle = fopen($fileTmp, 'r');

if ($handle !== false) {
    $csvColumns = fgetcsv($handle, 1000, ',');
    fclose($handle);

    $dbColumns = ['ID produto', 'EAN', 'Descrição'];

    echo json_encode([
        'success' => true,
        'csvColumns' => $csvColumns,
        'dbColumns' => $dbColumns
    ]);
} else {
    echo json_encode(['success' => false]);
}
exit;
?>